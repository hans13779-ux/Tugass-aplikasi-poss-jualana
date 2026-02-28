<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product;
use App\Models\Customer;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $transactions = Transaction::with(['user', 'customer', 'details'])
            ->latest()
            ->paginate(10);

        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $products = Product::where('is_active', true)->get();
        $customers = Customer::all();

        return view('transactions.create', compact('products', 'customers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        // Create transaction
        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'customer_id' => $validated['customer_id'] ?? null,
            'payment_method' => $validated['payment_method'],
            'subtotal' => $validated['subtotal'],
            'tax' => $validated['tax'] ?? 0,
            'discount' => $validated['discount'] ?? 0,
            'total' => $validated['total'],
            'amount_paid' => $validated['amount_paid'],
            'change' => $validated['change'],
            'status' => 'completed',
            'notes' => $validated['notes'] ?? null,
        ]);

        // Create transaction details
        foreach ($validated['items'] as $item) {
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'discount_per_item' => $item['discount_per_item'] ?? 0,
                'line_total' => $item['line_total'],
            ]);

            // Update product stock
            $product = Product::find($item['product_id']);
            $product->decrement('stock', $item['quantity']);
        }

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaction created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction): View
    {
        $transaction->load(['user', 'customer', 'details.product']);

        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction): View|RedirectResponse
    {
        // Only draft transactions can be edited
        if ($transaction->status !== 'draft') {
            return redirect()->route('transactions.show', $transaction)
                ->with('warning', 'Only draft transactions can be edited.');
        }

        $transaction->load('details');
        $products = Product::where('is_active', true)->get();
        $customers = Customer::all();

        return view('transactions.edit', compact('transaction', 'products', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransactionRequest $request, Transaction $transaction): RedirectResponse
    {
        if ($transaction->status !== 'draft') {
            return redirect()->route('transactions.show', $transaction)
                ->with('warning', 'Only draft transactions can be updated.');
        }

        $validated = $request->validated();

        // Restore product stock from old details
        foreach ($transaction->details as $detail) {
            $detail->product->increment('stock', $detail->quantity);
        }

        // Update transaction
        $transaction->update([
            'customer_id' => $validated['customer_id'] ?? null,
            'payment_method' => $validated['payment_method'],
            'subtotal' => $validated['subtotal'],
            'tax' => $validated['tax'] ?? 0,
            'discount' => $validated['discount'] ?? 0,
            'total' => $validated['total'],
            'amount_paid' => $validated['amount_paid'],
            'change' => $validated['change'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Delete old details
        $transaction->details()->delete();

        // Create new transaction details
        foreach ($validated['items'] as $item) {
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'discount_per_item' => $item['discount_per_item'] ?? 0,
                'line_total' => $item['line_total'],
            ]);

            // Deduct product stock
            $product = Product::find($item['product_id']);
            $product->decrement('stock', $item['quantity']);
        }

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaction updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction): RedirectResponse
    {
        if (!$transaction->canBeDeleted()) {
            return redirect()->route('transactions.index')
                ->with('warning', 'Only draft transactions can be deleted.');
        }

        // Restore product stock
        foreach ($transaction->details as $detail) {
            $detail->product->increment('stock', $detail->quantity);
        }

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction deleted successfully!');
    }

    /**
     * Change transaction status to refunded
     */
    public function refund(Transaction $transaction): RedirectResponse
    {
        if ($transaction->status !== 'completed') {
            return redirect()->route('transactions.show', $transaction)
                ->with('warning', 'Only completed transactions can be refunded.');
        }

        // Restore product stock
        foreach ($transaction->details as $detail) {
            $detail->product->increment('stock', $detail->quantity);
        }

        $transaction->update(['status' => 'refunded']);

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaction refunded successfully!');
    }
}

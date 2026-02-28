<x-layouts.app-layout>
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Transaction Details</h1>

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-2 gap-6 mb-6">
                <!-- Transaction Info -->
                <div>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Transaction Information</h2>
                    <div class="space-y-3">
                        <div>
                            <label class="block text-gray-700 font-bold">Transaction #:</label>
                            <p class="text-lg">{{ $transaction->transaction_number }}</p>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold">Date:</label>
                            <p>{{ $transaction->created_at->format('d/m/Y H:i:s') }}</p>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold">Cashier:</label>
                            <p>{{ $transaction->user->name ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold">Customer:</label>
                            <p>{{ $transaction->customer->name ?? 'Walk-in' }}</p>
                        </div>
                        <div>
                            <label class="block text-gray-700 font-bold">Status:</label>
                            <span class="px-3 py-1 rounded-full text-sm font-semibold
                                @if($transaction->status === 'completed') bg-green-100 text-green-800
                                @elseif($transaction->status === 'draft') bg-yellow-100 text-yellow-800
                                @elseif($transaction->status === 'refunded') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                {{ ucfirst($transaction->status) }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Summary -->
                <div>
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Summary</h2>
                    <div class="space-y-3 border-l-4 border-blue-600 pl-4">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <strong>Rp {{ number_format($transaction->subtotal, 2, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between">
                            <span>Tax:</span>
                            <strong>Rp {{ number_format($transaction->tax, 2, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between">
                            <span>Discount:</span>
                            <strong>Rp {{ number_format($transaction->discount, 2, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between text-lg font-bold border-t-2 pt-3">
                            <span>Total:</span>
                            <strong>Rp {{ number_format($transaction->total, 2, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between">
                            <span>Amount Paid:</span>
                            <strong>Rp {{ number_format($transaction->amount_paid, 2, ',', '.') }}</strong>
                        </div>
                        <div class="flex justify-between text-green-600 font-bold">
                            <span>Change:</span>
                            <strong>Rp {{ number_format($transaction->change, 2, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Items</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="px-4 py-2">Product</th>
                                <th class="px-4 py-2">Quantity</th>
                                <th class="px-4 py-2">Unit Price</th>
                                <th class="px-4 py-2">Discount</th>
                                <th class="px-4 py-2">Line Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaction->details as $detail)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $detail->product->name }}</td>
                                    <td class="px-4 py-2">{{ $detail->quantity }}</td>
                                    <td class="px-4 py-2">Rp {{ number_format($detail->unit_price, 2, ',', '.') }}</td>
                                    <td class="px-4 py-2">Rp {{ number_format($detail->discount_per_item, 2, ',', '.') }}</td>
                                    <td class="px-4 py-2 font-semibold">Rp {{ number_format($detail->line_total, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Notes -->
            @if($transaction->notes)
                <div class="mb-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-2">Notes</h2>
                    <p class="text-gray-700">{{ $transaction->notes }}</p>
                </div>
            @endif

            <!-- Actions -->
            <div class="flex gap-4">
                <a href="{{ route('transactions.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Back
                </a>

                @if($transaction->status === 'draft')
                    <a href="{{ route('transactions.edit', $transaction) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        Edit
                    </a>
                    <form action="{{ route('transactions.destroy', $transaction) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                @elseif($transaction->status === 'completed')
                    <form action="{{ route('transactions.refund', $transaction) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Are you sure you want to refund this transaction?')">
                            Refund
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
</x-layouts.app-layout>

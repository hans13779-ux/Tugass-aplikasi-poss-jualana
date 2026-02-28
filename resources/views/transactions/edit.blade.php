<x-layouts.app-layout>
<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-gray-50 dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
            <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Transaction</h1>

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
                    <h3 class="font-bold mb-2">There were some errors:</h3>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('transactions.update', $transaction) }}" method="POST" id="transactionForm">
                @csrf
                @method('PUT')

                <!-- Transaction Header -->
                <section class="bg-gray-50 shadow-md rounded-lg p-6 mb-8">
                    <h2 class="text-2xl font-semibold mb-4 text-gray-800">Header Transaksi</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Pelanggan</label>
                            <select name="customer_id" class="w-full border border-gray-300 rounded px-3 py-2">
                                <option value="">-- Walk-in Customer --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected($transaction->customer_id == $customer->id)>{{ $customer->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Metode Pembayaran</label>
                            <select name="payment_method" class="w-full border border-gray-300 rounded px-3 py-2" required>
                                <option value="">-- Pilih --</option>
                                <option value="cash" @selected($transaction->payment_method == 'cash')>Cash</option>
                                <option value="credit_card" @selected($transaction->payment_method == 'credit_card')>Credit Card</option>
                                <option value="debit_card" @selected($transaction->payment_method == 'debit_card')>Debit Card</option>
                                <option value="check" @selected($transaction->payment_method == 'check')>Check</option>
                                <option value="transfer" @selected($transaction->payment_method == 'transfer')>Bank Transfer</option>
                            </select>
                        </div>
                    </div>
                </section>

                <!-- Products Section -->
                <section class="bg-gray-50 shadow-md rounded-lg p-6 mb-8">
                    <h2 class="text-2xl font-semibold mb-4 text-gray-800">Produk</h2>
                    <table class="table-auto w-full mb-4">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="px-2 py-1 text-left text-sm uppercase text-gray-600">Produk</th>
                                <th class="px-2 py-1 text-left text-sm uppercase text-gray-600">Qty</th>
                                <th class="px-2 py-1 text-left text-sm uppercase text-gray-600">Harga</th>
                                <th class="px-2 py-1 text-left text-sm uppercase text-gray-600">Diskon</th>
                                <th class="px-2 py-1 text-left text-sm uppercase text-gray-600">Total</th>
                                <th class="px-2 py-1 text-center text-sm uppercase text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="itemsContainer"></tbody>
                    </table>
                    <button type="button" onclick="addItem()" class="mt-2 bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        + Tambah Produk
                    </button>
                </section>

                <!-- Summary Section -->
                <section class="bg-gray-50 shadow-md rounded-lg p-6 mb-8">
                    <h2 class="text-2xl font-semibold mb-4 text-gray-800">Ringkasan</h2>
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <label class="font-medium">Subtotal:</label>
                            <input type="text" id="subtotal" readonly class="border border-gray-300 rounded px-2 py-1 bg-gray-100" value="Rp 0">
                            <input type="hidden" name="subtotal" id="subtotalInput" value="0">
                        </div>

                        <div class="flex justify-between">
                            <label class="font-medium">Pajak (%):</label>
                            <input type="number" name="tax" step="0.01" value="{{ $transaction->tax }}" class="w-24 border border-gray-300 rounded px-2 py-1" onchange="calculateTotal()">
                        </div>

                        <div class="flex justify-between">
                            <label class="font-medium">Diskon:</label>
                            <input type="number" name="discount" step="0.01" value="{{ $transaction->discount }}" class="w-24 border border-gray-300 rounded px-2 py-1" onchange="calculateTotal()">
                        </div>

                        <div class="flex justify-between border-t-2 pt-3">
                            <label class="text-lg font-semibold">Total:</label>
                            <input type="text" id="total" readonly class="border border-gray-300 rounded px-2 py-1 bg-gray-100 font-bold" value="Rp 0">
                            <input type="hidden" name="total" id="totalInput" value="0">
                        </div>

                        <div class="flex justify-between">
                            <label class="font-medium">Jumlah Dibayar:</label>
                            <input type="number" name="amount_paid" step="0.01" value="{{ $transaction->amount_paid }}" class="w-24 border border-gray-300 rounded px-2 py-1" onchange="calculateChange()" required>
                        </div>

                        <div class="flex justify-between">
                            <label class="font-medium">Kembali:</label>
                            <input type="text" id="change" readonly class="border border-gray-300 rounded px-2 py-1 bg-gray-100" value="Rp 0">
                            <input type="hidden" name="change" id="changeInput" value="0">
                        </div>
                    </div>
                </section>

                <!-- Notes -->
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Notes</label>
                    <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded px-3 py-2">{{ $transaction->notes }}</textarea>
                </div>

                <!-- Buttons -->
                <div class="flex gap-4">
                    <a href="{{ route('transactions.show', $transaction) }}" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        Update Transaction
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const products = @json($products);
const transactionDetails = @json($transaction->details);
let itemCount = 0;

function addItem(detail = null) {
    const container = document.getElementById('itemsContainer');
    const itemIndex = itemCount++;
    
    const selectedProductId = detail ? detail.product_id : '';
    const selectedPrice = detail ? detail.unit_price : '';
    const selectedQty = detail ? detail.quantity : 1;
    const selectedDiscount = detail ? detail.discount_per_item : 0;
    const selectedLineTotal = detail ? detail.line_total : 0;
    
    const html = `
        <tr data-item="${itemIndex}" class="border-b hover:bg-gray-50">
            <td class="px-2 py-1">
                <select name="items[${itemIndex}][product_id]" class="w-full border border-gray-300 rounded px-2 py-1 product-select" onchange="updatePrice(${itemIndex})" required>
                    <option value="">-- Pilih Produk --</option>
                    ${products.map(p => `<option value="${p.id}" data-price="${p.price}" ${p.id == selectedProductId ? 'selected' : ''}>${p.name}</option>`).join('')}
                </select>
            </td>
            <td class="px-2 py-1">
                <input type="number" name="items[${itemIndex}][quantity]" class="w-full border border-gray-300 rounded px-2 py-1 qty-input" value="${selectedQty}" min="1" onchange="calculateItemTotal(${itemIndex})" required>
            </td>
            <td class="px-2 py-1">
                <input type="number" name="items[${itemIndex}][unit_price]" class="w-full border border-gray-300 rounded px-2 py-1 price-input" step="0.01" value="${selectedPrice}" readonly>
            </td>
            <td class="px-2 py-1">
                <input type="number" name="items[${itemIndex}][discount_per_item]" class="w-full border border-gray-300 rounded px-2 py-1 discount-input" step="0.01" value="${selectedDiscount}" onchange="calculateItemTotal(${itemIndex})">
            </td>
            <td class="px-2 py-1">
                <input type="text" class="w-full border border-gray-300 rounded px-2 py-1 bg-gray-100 line-total-display" readonly>
                <input type="hidden" name="items[${itemIndex}][line_total]" class="line-total-input" value="${selectedLineTotal}">
            </td>
            <td class="px-2 py-1 text-center">
                <button type="button" onclick="removeItem(${itemIndex})" class="bg-red-600 hover:bg-red-700 text-white py-1 px-2 rounded text-sm">
                    Hapus
                </button>
            </td>
        </tr>
    `;
    
    container.insertAdjacentHTML('beforeend', html);
    
    if (detail) {
        calculateItemTotal(itemIndex);
    }
}

function updatePrice(itemIndex) {
    const select = document.querySelector(`[data-item="${itemIndex}"] .product-select`);
    const price = select.options[select.selectedIndex].dataset.price;
    const priceInput = document.querySelector(`[data-item="${itemIndex}"] .price-input`);
    priceInput.value = price;
    calculateItemTotal(itemIndex);
}

function calculateItemTotal(itemIndex) {
    const qty = parseFloat(document.querySelector(`[data-item="${itemIndex}"] .qty-input`).value) || 0;
    const price = parseFloat(document.querySelector(`[data-item="${itemIndex}"] .price-input`).value) || 0;
    const discount = parseFloat(document.querySelector(`[data-item="${itemIndex}"] .discount-input`).value) || 0;
    
    const lineTotal = (qty * price) - discount;
    
    document.querySelector(`[data-item="${itemIndex}"] .line-total-display`).value = 'Rp ' + lineTotal.toLocaleString('id-ID', { minimumFractionDigits: 2 });
    document.querySelector(`[data-item="${itemIndex}"] .line-total-input`).value = lineTotal;
    
    calculateTotal();
}

function removeItem(itemIndex) {
    document.querySelector(`[data-item="${itemIndex}"]`).remove();
    calculateTotal();
}

function calculateTotal() {
    let subtotal = 0;
    document.querySelectorAll('.line-total-input').forEach(input => {
        subtotal += parseFloat(input.value) || 0;
    });
    
    const tax = (parseFloat(document.querySelector('input[name="tax"]').value) || 0) / 100 * subtotal;
    const discount = parseFloat(document.querySelector('input[name="discount"]').value) || 0;
    const total = subtotal + tax - discount;
    
    document.getElementById('subtotal').value = 'Rp ' + subtotal.toLocaleString('id-ID', { minimumFractionDigits: 2 });
    document.getElementById('subtotalInput').value = subtotal;
    document.getElementById('total').value = 'Rp ' + total.toLocaleString('id-ID', { minimumFractionDigits: 2 });
    document.getElementById('totalInput').value = total;
    
    calculateChange();
}

function calculateChange() {
    const total = parseFloat(document.getElementById('totalInput').value) || 0;
    const amountPaid = parseFloat(document.querySelector('input[name="amount_paid"]').value) || 0;
    const change = amountPaid - total;
    
    document.getElementById('change').value = 'Rp ' + change.toLocaleString('id-ID', { minimumFractionDigits: 2 });
    document.getElementById('changeInput').value = Math.max(0, change);
}

// Load existing items
transactionDetails.forEach(detail => {
    addItem(detail);
});

// If no items, add one empty
if (transactionDetails.length === 0) {
    addItem();
}

// Calculate initial totals
calculateTotal();

            </div>
        </div>
    </div>
</div>
</x-layouts.app-layout>

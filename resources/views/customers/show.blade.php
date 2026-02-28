<x-layouts.app-layout>
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <h2 class="text-2xl font-bold mb-6">Detail Pelanggan</h2>

                @if (session('success'))
                    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Nama</label>
                            <p class="text-lg font-semibold">{{ $customer->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email</label>
                            <p class="text-lg">{{ $customer->email ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">No. Telepon</label>
                            <p class="text-lg">{{ $customer->phone ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tipe Pelanggan</label>
                            <p class="text-lg">{{ ucfirst($customer->customer_type) }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alamat</label>
                        <p class="text-lg">{{ $customer->address ?? '-' }}</p>
                    </div>

                    <div class="grid grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kota</label>
                            <p class="text-lg">{{ $customer->city ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Provinsi</label>
                            <p class="text-lg">{{ $customer->province ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kode Pos</label>
                            <p class="text-lg">{{ $customer->postal_code ?? '-' }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Credit Limit</label>
                            <p class="text-lg font-semibold">Rp {{ number_format($customer->credit_limit, 0, ',', '.') }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Saldo Belum Bayar</label>
                            <p class="text-lg font-semibold">Rp {{ number_format($customer->outstanding_balance, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
                        @if ($customer->is_active)
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">Aktif</span>
                        @else
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">Tidak Aktif</span>
                        @endif
                    </div>

                    <div class="border-t pt-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Daftar Transaksi</label>
                        @if ($customer->transactions->count())
                            <div class="space-y-2">
                                @foreach ($customer->transactions as $transaction)
                                    <div class="flex justify-between items-center p-3 bg-gray-50 dark:bg-gray-700 rounded">
                                        <div>
                                            <p class="font-semibold">{{ $transaction->transaction_number }}</p>
                                            <p class="text-sm text-gray-600 dark:text-gray-400">{{ $transaction->created_at->format('d/m/Y H:i') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="font-semibold">Rp {{ number_format($transaction->total, 0, ',', '.') }}</p>
                                            <span class="text-xs px-2 py-1 rounded
                                                @if($transaction->status === 'completed') bg-green-100 text-green-800
                                                @elseif($transaction->status === 'draft') bg-yellow-100 text-yellow-800
                                                @elseif($transaction->status === 'refunded') bg-red-100 text-red-800
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ ucfirst($transaction->status) }}
                                            </span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">Belum ada transaksi</p>
                        @endif
                    </div>
                </div>

                <div class="flex gap-4 mt-8">
                    <a href="{{ route('customers.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                        Kembali
                    </a>
                    <a href="{{ route('customers.edit', $customer) }}" class="bg-amber-500 hover:bg-amber-600 text-white font-bold py-2 px-4 rounded">
                        Edit
                    </a>
                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded" onclick="return confirm('Yakin ingin hapus pelanggan ini?')">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</x-layouts.app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pembayaran Pesanan #' . $order->id) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4">Informasi Pesanan</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <strong>ID Pesanan:</strong> #{{ $order->id }}
                            </div>
                            <div>
                                <strong>Status:</strong>
                                <span class="px-2 py-1 rounded text-sm font-medium bg-blue-100 text-blue-800">
                                    Diproses
                                </span>
                            </div>
                            <div>
                                <strong>Total Harga:</strong> Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                            </div>
                            <div>
                                <strong>Tanggal Pesan:</strong> {{ $order->created_at->format('d M Y H:i') }}
                            </div>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h4 class="font-semibold mb-2">Alamat Pengiriman:</h4>
                        <p class="text-gray-700">{{ $order->alamat_pengiriman }}</p>
                    </div>

                    @if($order->catatan)
                        <div class="mb-6">
                            <h4 class="font-semibold mb-2">Catatan:</h4>
                            <p class="text-gray-700">{{ $order->catatan }}</p>
                        </div>
                    @endif

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4">Detail Obat</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-300">
                                <thead>
                                    <tr class="bg-gray-50">
                                        <th class="px-4 py-2 border-b text-left">Nama Obat</th>
                                        <th class="px-4 py-2 border-b text-left">Jumlah</th>
                                        <th class="px-4 py-2 border-b text-left">Harga Satuan</th>
                                        <th class="px-4 py-2 border-b text-left">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->orderDetails as $detail)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-2 border-b">{{ $detail->obat->nama_obat }}</td>
                                            <td class="px-4 py-2 border-b">{{ $detail->quantity }}</td>
                                            <td class="px-4 py-2 border-b">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                                            <td class="px-4 py-2 border-b">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-gray-100 font-semibold">
                                        <td colspan="3" class="px-4 py-2 text-right">Total:</td>
                                        <td class="px-4 py-2">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-4">Pilih Metode Pembayaran</h3>
                        <form action="{{ route('orders.processPayment', $order) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="metode_pembayaran" class="block text-sm font-medium text-gray-700">Metode Pembayaran</label>
                                <select name="metode_pembayaran" id="metode_pembayaran" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" required>
                                    <option value="transfer_bank">Transfer Bank</option>
                                    <option value="e_wallet">E-Wallet</option>
                                    <option value="cod">Cash on Delivery (COD)</option>
                                </select>
                            </div>
                            <div class="flex justify-between">
                                <a href="{{ route('orders.show', $order) }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                    Kembali
                                </a>
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    Bayar Sekarang
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

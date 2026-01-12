<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Pesanan #{{ $order->id }}
            </h2>

            <a href="{{ route('admin.orders.index') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h3 class="text-lg font-semibold mb-4">Informasi Pesanan</h3>
                            <div class="space-y-2">
                                <p><strong>ID Pesanan:</strong> #{{ $order->id }}</p>
                                <p><strong>Pelanggan:</strong> {{ $order->user->name }}</p>
                                <p><strong>Email:</strong> {{ $order->user->email }}</p>
                                <p><strong>Total Harga:</strong> Rp {{ number_format($order->total_harga, 0, ',', '.') }}</p>
                                <p><strong>Status:</strong>
                                    @if($order->status == 'pending')
                                        <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">Pending</span>
                                    @elseif($order->status == 'confirmed')
                                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">Dikonfirmasi</span>
                                    @elseif($order->status == 'shipped')
                                        <span class="px-2 py-1 text-xs bg-purple-100 text-purple-700 rounded-full">Dikirim</span>
                                    @elseif($order->status == 'delivered')
                                        <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Diterima</span>
                                    @elseif($order->status == 'cancelled')
                                        <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Dibatalkan</span>
                                    @endif
                                </p>
                                <p><strong>Tanggal Pesan:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                                <p><strong>Terakhir Update:</strong> {{ $order->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-lg font-semibold mb-4">Informasi Pengiriman</h3>
                            <div class="space-y-2">
                                <p><strong>Alamat Pengiriman:</strong></p>
                                <p class="text-gray-700">{{ $order->alamat_pengiriman }}</p>
                                @if($order->catatan)
                                    <p><strong>Catatan:</strong></p>
                                    <p class="text-gray-700">{{ $order->catatan }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <h3 class="text-lg font-semibold mb-4">Detail Produk</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">Nama Obat</th>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">Harga Satuan</th>
                                    <th class="px-4 py-3 border text-center text-sm font-semibold">Jumlah</th>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->orderDetails as $detail)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 border font-medium">
                                            {{ $detail->obat->nama_obat }}
                                        </td>
                                        <td class="px-4 py-3 border">
                                            Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 border text-center">
                                            {{ $detail->quantity }}
                                        </td>
                                        <td class="px-4 py-3 border">
                                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6 flex justify-end space-x-2">
                        <a href="{{ route('admin.orders.edit', $order->id) }}"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                            Ubah Status
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

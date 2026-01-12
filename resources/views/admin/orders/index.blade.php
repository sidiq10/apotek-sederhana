<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Kelola Pesanan') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Daftar Pesanan</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">No</th>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">ID Pesanan</th>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">Pelanggan</th>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">Total Harga</th>
                                    <th class="px-4 py-3 border text-center text-sm font-semibold">Status</th>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">Alamat Pengiriman</th>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">Tanggal Pesan</th>
                                    <th class="px-4 py-3 border text-center text-sm font-semibold">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($orders as $index => $order)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 border">{{ $loop->iteration }}</td>
                                        <td class="px-4 py-3 border font-medium">#{{ $order->id }}</td>
                                        <td class="px-4 py-3 border">
                                            {{ $order->user->name ?? 'N/A' }}
                                        </td>
                                        <td class="px-4 py-3 border">
                                            Rp {{ number_format($order->total_harga, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 border text-center">
                                            @if($order->status == 'pending')
                                                <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">
                                                    Pending
                                                </span>
                                            @elseif($order->status == 'confirmed')
                                                <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                                                    Dikonfirmasi
                                                </span>
                                            @elseif($order->status == 'shipped')
                                                <span class="px-2 py-1 text-xs bg-purple-100 text-purple-700 rounded-full">
                                                    Dikirim
                                                </span>
                                            @elseif($order->status == 'delivered')
                                                <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                                                    Diterima
                                                </span>
                                            @elseif($order->status == 'cancelled')
                                                <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">
                                                    Dibatalkan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 border">
                                            {{ Str::limit($order->alamat_pengiriman, 30) }}
                                        </td>
                                        <td class="px-4 py-3 border">
                                            {{ $order->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-4 py-3 border text-center space-x-1">
                                            <a href="{{ route('admin.orders.show', $order->id) }}"
                                               class="text-blue-600 hover:underline text-sm">
                                                Detail
                                            </a>

                                            <a href="{{ route('admin.orders.edit', $order->id) }}"
                                               class="text-yellow-600 hover:underline text-sm">
                                                Ubah Status
                                            </a>

                                            <form action="{{ route('admin.orders.destroy', $order->id) }}"
                                                  method="POST"
                                                  class="inline"
                                                  onsubmit="return confirm('Yakin hapus pesanan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="text-red-600 hover:underline text-sm">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8"
                                            class="px-4 py-6 text-center text-gray-500">
                                            Belum ada pesanan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="mt-4">
                        {{ $orders->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Pesanan Obat Saya') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-1">Riwayat Pesanan Obat</h3>
                    <p class="text-sm text-gray-600 mb-4">
                        Daftar seluruh pesanan obat yang pernah Anda lakukan di apotek online.
                    </p>

                    @if ($orders->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full border border-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-3 border text-left text-sm font-semibold">
                                            Kode Pesanan
                                        </th>
                                        <th class="px-4 py-3 border text-left text-sm font-semibold">
                                            Tanggal
                                        </th>
                                        <th class="px-4 py-3 border text-center text-sm font-semibold">
                                            Status
                                        </th>
                                        <th class="px-4 py-3 border text-right text-sm font-semibold">
                                            Total Bayar
                                        </th>
                                        <th class="px-4 py-3 border text-center text-sm font-semibold">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($orders as $order)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-3 border font-medium">
                                                {{ $order->kode_pesanan ?? 'ORD-' . $order->id }}
                                            </td>

                                            <td class="px-4 py-3 border text-sm">
                                                {{ $order->created_at->format('d M Y') }}
                                            </td>

                                            <td class="px-4 py-3 border text-center">
                                                @php
                                                    $status = $order->status ?? 'pending';
                                                @endphp

                                                @if ($status == 'pending')
                                                    <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                                        Menunggu
                                                    </span>
                                                @elseif ($status == 'diproses')
                                                    <span class="px-3 py-1 text-xs rounded-full bg-blue-100 text-blue-700">
                                                        Diproses
                                                    </span>
                                                @elseif ($status == 'menunggu_resep')
                                                    <span class="px-3 py-1 text-xs rounded-full bg-purple-100 text-purple-700">
                                                        Verifikasi Resep
                                                    </span>
                                                @elseif ($status == 'selesai')
                                                    <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                                        Selesai
                                                    </span>
                                                @elseif ($status == 'dibatalkan')
                                                    <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-700">
                                                        Dibatalkan
                                                    </span>
                                                @else
                                                    <span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                                        Tidak diketahui
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="px-4 py-3 border text-right text-sm">
                                                Rp {{ number_format($order->total ?? 0, 0, ',', '.') }}
                                            </td>

                                            <td class="px-4 py-3 border text-center text-sm">
                                                <a href="{{ route('orders.show', $order->id) }}"
                                                   class="text-blue-600 hover:underline">
                                                    Detail
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-4">
                            {{ $orders->links() }}
                        </div>
                    @else
                        <div class="mt-6 text-center text-gray-600">
                            <p>Anda belum memiliki pesanan obat.</p>
                            <a href="{{ route('obats.index') }}"
                               class="inline-block mt-3 text-blue-600 hover:underline">
                                Lihat katalog obat
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

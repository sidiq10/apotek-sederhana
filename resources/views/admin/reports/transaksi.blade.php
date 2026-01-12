<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Transaksi Penjualan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filter Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Filter Laporan</h3>
                    <form method="GET" action="{{ route('admin.reports.transaksi') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label for="tanggal_dari" class="block text-sm font-medium text-gray-700 mb-2">
                                Dari Tanggal
                            </label>
                            <input type="date" id="tanggal_dari" name="tanggal_dari" 
                                value="{{ request('tanggal_dari') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label for="tanggal_sampai" class="block text-sm font-medium text-gray-700 mb-2">
                                Sampai Tanggal
                            </label>
                            <input type="date" id="tanggal_sampai" name="tanggal_sampai" 
                                value="{{ request('tanggal_sampai') }}"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        </div>

                        <div>
                            <label for="metode_pembayaran" class="block text-sm font-medium text-gray-700 mb-2">
                                Metode Pembayaran
                            </label>
                            <select id="metode_pembayaran" name="metode_pembayaran" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Semua Metode --</option>
                                <option value="transfer" {{ request('metode_pembayaran') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                                <option value="kartu_kredit" {{ request('metode_pembayaran') == 'kartu_kredit' ? 'selected' : '' }}>Kartu Kredit</option>
                                <option value="e_wallet" {{ request('metode_pembayaran') == 'e_wallet' ? 'selected' : '' }}>E-Wallet</option>
                                <option value="cod" {{ request('metode_pembayaran') == 'cod' ? 'selected' : '' }}>COD</option>
                            </select>
                        </div>

                        <div class="flex items-end gap-2">
                            <button type="submit" class="w-full px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition">
                                Cari
                            </button>
                            <a href="{{ route('admin.reports.transaksi') }}" class="w-full px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition text-center">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-gray-600 text-sm font-medium">Total Transaksi</h4>
                        <p class="text-2xl font-bold text-blue-600 mt-2">{{ $totalTransaksi }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-gray-600 text-sm font-medium">Total Penjualan</h4>
                        <p class="text-2xl font-bold text-green-600 mt-2">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-gray-600 text-sm font-medium">Rata-rata Penjualan</h4>
                        <p class="text-2xl font-bold text-orange-600 mt-2">Rp {{ number_format($rataRataPenjualan, 0, ',', '.') }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <a href="{{ route('admin.reports.transaksi.export', request()->all()) }}" 
                            class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 transition inline-block">
                            📥 Export CSV
                        </a>
                    </div>
                </div>
            </div>

            <!-- Penjualan by Metode -->
            @if($penjualanByMetode->isNotEmpty())
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Penjualan Berdasarkan Metode Pembayaran</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Metode Pembayaran</th>
                                    <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">Jumlah Transaksi</th>
                                    <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">Total Penjualan</th>
                                    <th class="px-4 py-2 text-right text-sm font-medium text-gray-700">Persentase</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($penjualanByMetode as $metode => $data)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 text-sm text-gray-900">{{ ucwords(str_replace('_', ' ', $metode)) }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900 text-right">{{ $data['count'] }}</td>
                                    <td class="px-4 py-2 text-sm font-medium text-gray-900 text-right">Rp {{ number_format($data['total'], 0, ',', '.') }}</td>
                                    <td class="px-4 py-2 text-sm text-gray-900 text-right">
                                        {{ $totalPenjualan > 0 ? round(($data['total'] / $totalPenjualan) * 100, 2) : 0 }}%
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Detailed Transaction Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Detail Transaksi</h3>
                    @if($transaksis->isEmpty())
                    <p class="text-gray-500 text-center py-8">Tidak ada data transaksi.</p>
                    @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">ID</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Pengguna</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Total Bayar</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Metode Pembayaran</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Tanggal Transaksi</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaksis as $transaksi)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 text-gray-900">#{{ $transaksi->id }}</td>
                                    <td class="px-4 py-2 text-gray-900">{{ $transaksi->order->user->name ?? 'Unknown' }}</td>
                                    <td class="px-4 py-2 font-medium text-gray-900">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                                    <td class="px-4 py-2">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full
                                            {{ $transaksi->metode_pembayaran == 'transfer' ? 'bg-blue-100 text-blue-800' : '' }}
                                            {{ $transaksi->metode_pembayaran == 'kartu_kredit' ? 'bg-purple-100 text-purple-800' : '' }}
                                            {{ $transaksi->metode_pembayaran == 'e_wallet' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $transaksi->metode_pembayaran == 'cod' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                        ">
                                            {{ ucwords(str_replace('_', ' ', $transaksi->metode_pembayaran)) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 text-gray-900">{{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d M Y H:i') }}</td>
                                    <td class="px-4 py-2">
                                        <a href="{{ route('admin.orders.show', $transaksi->order_id) }}" 
                                            class="text-blue-500 hover:text-blue-700">
                                            Lihat Order
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

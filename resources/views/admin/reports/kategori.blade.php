<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Kategori Obat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Statistics Overview -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-gray-600 text-sm font-medium">Total Kategori</h4>
                        <p class="text-2xl font-bold text-blue-600 mt-2">{{ $kategoriObats->count() }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-gray-600 text-sm font-medium">Total Obat</h4>
                        <p class="text-2xl font-bold text-green-600 mt-2">{{ $kategoriObats->sum('obats_count') }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-gray-600 text-sm font-medium">Total Penjualan</h4>
                        <p class="text-2xl font-bold text-orange-600 mt-2">Rp {{ number_format(array_sum($kategoriSales), 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Category Details Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Rincian Kategori Obat</h3>
                    @if($kategoriObats->isEmpty())
                    <p class="text-gray-500 text-center py-8">Tidak ada data kategori obat.</p>
                    @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">No</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Nama Kategori</th>
                                    <th class="px-4 py-2 text-center font-medium text-gray-700">Jumlah Obat</th>
                                    <th class="px-4 py-2 text-right font-medium text-gray-700">Total Penjualan</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kategoriObats as $index => $kategori)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-900">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 text-gray-900">{{ $kategori->nama_kategori }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded text-xs font-semibold">
                                            {{ $kategori->obats_count }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 font-medium text-gray-900 text-right">
                                        Rp {{ number_format($kategoriSales[$kategori->id] ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.kategori-obats.show', $kategori->id) }}" 
                                            class="text-blue-500 hover:text-blue-700 mr-3">
                                            Lihat
                                        </a>
                                        <a href="{{ route('admin.kategori-obats.edit', $kategori->id) }}" 
                                            class="text-yellow-500 hover:text-yellow-700">
                                            Edit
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

            <!-- Category Sales Chart (If has data) -->
            @if(array_sum($kategoriSales) > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mt-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Distribusi Penjualan per Kategori</h3>
                    
                    @php
                        $maxSales = max($kategoriSales) > 0 ? max($kategoriSales) : 1;
                    @endphp

                    <div class="space-y-4">
                        @foreach($kategoriObats as $kategori)
                        @php
                            $sales = $kategoriSales[$kategori->id] ?? 0;
                            $percentage = $maxSales > 0 ? ($sales / $maxSales) * 100 : 0;
                        @endphp
                        <div>
                            <div class="flex justify-between mb-2">
                                <span class="text-sm font-medium text-gray-700">{{ $kategori->nama_kategori }}</span>
                                <span class="text-sm font-bold text-gray-900">Rp {{ number_format($sales, 0, ',', '.') }}</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laporan Resep') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Filter Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Filter Laporan</h3>
                    <form method="GET" action="{{ route('admin.reports.resep') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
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
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                Status
                            </label>
                            <select id="status" name="status" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                <option value="">-- Semua Status --</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <div class="flex items-end gap-2">
                            <button type="submit" class="w-full px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition">
                                Cari
                            </button>
                            <a href="{{ route('admin.reports.resep') }}" class="w-full px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition text-center">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-gray-600 text-sm font-medium">Total Resep</h4>
                        <p class="text-2xl font-bold text-blue-600 mt-2">{{ $totalResep }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-gray-600 text-sm font-medium">Menunggu</h4>
                        <p class="text-2xl font-bold text-yellow-600 mt-2">{{ $resepPending }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-gray-600 text-sm font-medium">Diterima</h4>
                        <p class="text-2xl font-bold text-green-600 mt-2">{{ $resepDiterima }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-gray-600 text-sm font-medium">Ditolak</h4>
                        <p class="text-2xl font-bold text-red-600 mt-2">{{ $resepDitolak }}</p>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-gray-600 text-sm font-medium">Tingkat Penerimaan</h4>
                        <p class="text-2xl font-bold text-purple-600 mt-2">
                            {{ $totalResep > 0 ? round(($resepDiterima / $totalResep) * 100, 1) : 0 }}%
                        </p>
                    </div>
                </div>
            </div>

            <!-- Resep Status Breakdown -->
            @if($totalResep > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Distribusi Status Resep</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Pending -->
                        <div class="text-center">
                            <div class="text-4xl font-bold text-yellow-600">{{ $resepPending }}</div>
                            <p class="text-gray-600 mt-2">Menunggu Persetujuan</p>
                            <p class="text-sm text-gray-500 mt-1">{{ $totalResep > 0 ? round(($resepPending / $totalResep) * 100, 1) : 0 }}%</p>
                        </div>

                        <!-- Diterima -->
                        <div class="text-center">
                            <div class="text-4xl font-bold text-green-600">{{ $resepDiterima }}</div>
                            <p class="text-gray-600 mt-2">Diterima</p>
                            <p class="text-sm text-gray-500 mt-1">{{ $totalResep > 0 ? round(($resepDiterima / $totalResep) * 100, 1) : 0 }}%</p>
                        </div>

                        <!-- Ditolak -->
                        <div class="text-center">
                            <div class="text-4xl font-bold text-red-600">{{ $resepDitolak }}</div>
                            <p class="text-gray-600 mt-2">Ditolak</p>
                            <p class="text-sm text-gray-500 mt-1">{{ $totalResep > 0 ? round(($resepDitolak / $totalResep) * 100, 1) : 0 }}%</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Detailed Resep Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Detail Resep</h3>
                    @if($reseps->isEmpty())
                    <p class="text-gray-500 text-center py-8">Tidak ada data resep.</p>
                    @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">ID</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Pengguna</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Gambar Resep</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Status</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Tanggal Pengajuan</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Catatan</th>
                                    <th class="px-4 py-2 text-left font-medium text-gray-700">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reseps as $resep)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 text-gray-900">#{{ $resep->id }}</td>
                                    <td class="px-4 py-3 text-gray-900">{{ $resep->user->name ?? 'Unknown' }}</td>
                                    <td class="px-4 py-3">
                                        @if($resep->gambar_resep)
                                        <a href="{{ asset('storage/' . $resep->gambar_resep) }}" 
                                            target="_blank" class="text-blue-500 hover:text-blue-700">
                                            Lihat Gambar
                                        </a>
                                        @else
                                        <span class="text-gray-500">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full
                                            {{ $resep->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $resep->status == 'diterima' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $resep->status == 'ditolak' ? 'bg-red-100 text-red-800' : '' }}
                                        ">
                                            {{ ucfirst($resep->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-gray-900">{{ \Carbon\Carbon::parse($resep->created_at)->format('d M Y H:i') }}</td>
                                    <td class="px-4 py-3 text-gray-900">
                                        {{ Str::limit($resep->catatan ?? '-', 30) }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <a href="{{ route('admin.reseps.show', $resep->id) }}" 
                                            class="text-blue-500 hover:text-blue-700">
                                            Lihat Detail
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

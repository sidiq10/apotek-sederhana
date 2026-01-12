<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Data Obat') }}
            </h2>

            <a href="{{ route('obat.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                + Tambah Obat
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-md rounded-lg overflow-hidden">
                <div class="p-6">
                    <h3 class="text-lg font-semibold mb-4">Daftar Obat Apotek</h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">No</th>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">Nama Obat</th>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">Kategori</th>
                                    <th class="px-4 py-3 border text-left text-sm font-semibold">Harga</th>
                                    <th class="px-4 py-3 border text-center text-sm font-semibold">Stok</th>
                                    <th class="px-4 py-3 border text-center text-sm font-semibold">Status</th>
                                    <th class="px-4 py-3 border text-center text-sm font-semibold">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($obats as $index => $obat)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 border">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3 border font-medium">
                                            {{ $obat->nama_obat }}
                                        </td>
                                        <td class="px-4 py-3 border">
                                            {{ $obat->kategori->nama ?? '-' }}
                                        </td>
                                        <td class="px-4 py-3 border">
                                            Rp {{ number_format($obat->harga, 0, ',', '.') }}
                                        </td>
                                        <td class="px-4 py-3 border text-center">
                                            {{ $obat->stok }}
                                        </td>
                                        <td class="px-4 py-3 border text-center">
                                            @if ($obat->stok > 0)
                                                <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                                                    Tersedia
                                                </span>
                                            @else
                                                <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">
                                                    Habis
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 border text-center space-x-1">
                                            <a href="{{ route('obat.show', $obat->id) }}"
                                               class="text-blue-600 hover:underline text-sm">
                                                Detail
                                            </a>

                                            <a href="{{ route('obat.edit', $obat->id) }}"
                                               class="text-yellow-600 hover:underline text-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('obat.destroy', $obat->id) }}"
                                                  method="POST"
                                                  class="inline"
                                                  onsubmit="return confirm('Yakin hapus obat ini?')">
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
                                        <td colspan="7"
                                            class="px-4 py-6 text-center text-gray-500">
                                            Data obat belum tersedia.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination (jika ada) --}}
                    <div class="mt-4">
                        {{ $obats->links() ?? '' }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>

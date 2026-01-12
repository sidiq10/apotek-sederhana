<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Katalog Obat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3>Katalog Obat</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($obats as $obat)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 shadow-sm">
                                <h4 class="text-lg font-semibold text-gray-800">{{ $obat->nama_obat }}</h4>
                                <p class="text-sm text-gray-600 mt-1"><strong>Kategori:</strong> {{ $obat->kategoriObat->nama_kategori ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-600 mt-1"><strong>Harga:</strong> Rp {{ number_format($obat->harga, 0, ',', '.') }}</p>
                                <p class="text-sm text-gray-600 mt-1"><strong>Stok:</strong> {{ $obat->stok }}</p>
                                <p class="text-sm text-gray-600 mt-1"><strong>Jenis:</strong> {{ $obat->jenis }}</p>
                                <div class="mt-4 d-flex gap-2">
                                    <a href="{{ route('obats.show', $obat) }}" class="btn btn-primary">
                                        Detail
                                    </a>
                                    <a href="{{ route('orders.create', ['obat_id' => $obat->id]) }}" class="btn btn-primary">
                                        Pesan
                                    </a>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500">No obat found.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

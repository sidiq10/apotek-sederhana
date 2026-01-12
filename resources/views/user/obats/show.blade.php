<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Obat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3>{{ $obat->nama_obat }}</h3>
                    <div class="mt-4">
                        <p class="text-sm text-gray-600"><strong>Kategori:</strong> {{ $obat->kategoriObat->nama_kategori ?? 'N/A' }}</p>
                        <p class="text-sm text-gray-600"><strong>Harga:</strong> Rp {{ number_format($obat->harga, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-600"><strong>Stok:</strong> {{ $obat->stok }}</p>
                        <p class="text-sm text-gray-600"><strong>Jenis:</strong> {{ $obat->jenis }}</p>
                        <p class="text-sm text-gray-600"><strong>Deskripsi:</strong> {{ $obat->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                    </div>
                    <div class="mt-6">
                        <a href="{{ route('orders.create', ['obat_id' => $obat->id]) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Pesan
                        </a>
                        <a href="{{ route('obats.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded ml-2">
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

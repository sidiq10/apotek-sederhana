<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Katalog Obat') }}
            </h2>
            <a href="{{ route('cart.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                🛒 Keranjang Saya
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-4">
                        <h3>Katalog Obat</h3>
                        <a href="{{ route('cart.index') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                            <span class="mr-2">🛒</span>
                            Keranjang Saya
                        </a>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($obats as $obat)
                            <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 shadow-sm">
                                <h4 class="text-lg font-semibold text-gray-800">{{ $obat->nama_obat }}</h4>
                                <p class="text-sm text-gray-600 mt-1"><strong>Kategori:</strong> {{ $obat->kategoriObat->nama_kategori ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-600 mt-1"><strong>Harga:</strong> Rp {{ number_format($obat->harga, 0, ',', '.') }}</p>
                                <p class="text-sm text-gray-600 mt-1"><strong>Stok:</strong> {{ $obat->stok }}</p>
                                <p class="text-sm text-gray-600 mt-1"><strong>Jenis:</strong> {{ $obat->jenis }}</p>
                                <div class="mt-4 flex flex-col gap-3">
                                    <a href="{{ route('obats.show', $obat) }}" class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200 text-center">
                                        Lihat Detail
                                    </a>
                                    <form action="{{ route('cart.store') }}" method="POST" class="flex gap-2">
                                        @csrf
                                        <input type="hidden" name="obat_id" value="{{ $obat->id }}">
                                        <input type="number" name="quantity" value="1" min="1" max="{{ $obat->stok }}" class="w-20 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent" required>
                                        <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-medium py-2 px-4 rounded-lg transition duration-200 flex-1">
                                            🛒 Tambah ke Keranjang
                                        </button>
                                    </form>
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

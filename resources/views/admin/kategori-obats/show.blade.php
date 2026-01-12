<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Kategori Obat') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <h3 class="text-lg font-semibold">Informasi Kategori Obat</h3>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <strong>ID:</strong> {{ $kategoriObat->id }}
                        </div>
                        <div>
                            <strong>Nama Kategori:</strong> {{ $kategoriObat->nama_kategori }}
                        </div>
                        <div>
                            <strong>Tanggal Dibuat:</strong> {{ \Carbon\Carbon::parse($kategoriObat->created_at)->format('d M Y H:i') }}
                        </div>
                        <div>
                            <strong>Terakhir Diperbarui:</strong> {{ \Carbon\Carbon::parse($kategoriObat->updated_at)->format('d M Y H:i') }}
                        </div>
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('admin.kategori-obats.index') }}" class="text-indigo-600 hover:text-indigo-900 mr-4">Kembali ke Daftar</a>
                        <a href="{{ route('admin.kategori-obats.edit', $kategoriObat->id) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

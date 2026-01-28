<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Keranjang Saya') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3>Keranjang Belanja</h3>
                    @if($carts->count() > 0)
                        <div class="mt-4">
                            @foreach($carts as $cart)
                                <div class="flex justify-between items-center border-b py-4">
                                    <div>
                                        <h4 class="text-lg font-semibold">{{ $cart->obat->nama_obat }}</h4>
                                        <p class="text-sm text-gray-600">Jumlah: {{ $cart->quantity }}</p>
                                        <p class="text-sm text-gray-600">Harga: Rp {{ number_format($cart->obat->harga * $cart->quantity, 0, ',', '.') }}</p>
                                    </div>
                                    <div>
                                        <form action="{{ route('orders.store') }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="cart_id" value="{{ $cart->id }}">
                                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                                Pesan Sekarang
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500 mt-4">Keranjang Anda kosong.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

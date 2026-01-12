<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-green-50">
        <!-- Hero Section -->
        <section class="dashboard-hero text-white py-20 animate-fade-in">
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Apotek Online Terpercaya
                </h1>
                <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
                    Kesehatan Anda adalah prioritas kami. Temukan obat-obatan berkualitas dengan mudah dan cepat dari rumah Anda.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('obats.index') }}" class="btn-custom bg-white text-blue-600 px-8 py-3">
                        Jelajahi Katalog
                    </a>
                    <a href="#tentang" class="btn-custom border-2 border-white text-white px-8 py-3 hover:bg-white hover:text-blue-600">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="py-16 bg-white animate-slide-up">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                    <div class="stat-card">
                        <div class="text-4xl font-bold mb-2">500+</div>
                        <div class="text-white/90">Jenis Obat</div>
                    </div>
                    <div class="stat-card">
                        <div class="text-4xl font-bold mb-2">10K+</div>
                        <div class="text-white/90">Pelanggan Puas</div>
                    </div>
                    <div class="stat-card">
                        <div class="text-4xl font-bold mb-2">24/7</div>
                        <div class="text-white/90">Layanan</div>
                    </div>
                    <div class="stat-card">
                        <div class="text-4xl font-bold mb-2">100%</div>
                        <div class="text-white/90">Terpercaya</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Features Section -->
        <section id="tentang" class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                        Mengapa Memilih Apotek Kami?
                    </h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Kami berkomitmen untuk memberikan pelayanan kesehatan terbaik dengan produk berkualitas dan layanan prima.
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white p-8 rounded-lg shadow-md text-center">
                        <div class="text-5xl mb-4">💊</div>
                        <h3 class="text-xl font-semibold mb-4">Obat Berkualitas</h3>
                        <p class="text-gray-600">Semua obat kami bersertifikat BPOM dan terjamin keasliannya dengan harga terjangkau.</p>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-md text-center">
                        <div class="text-5xl mb-4">🚚</div>
                        <h3 class="text-xl font-semibold mb-4">Pengiriman Cepat</h3>
                        <p class="text-gray-600">Pesanan Anda akan dikirim dalam 1-2 hari kerja ke seluruh Indonesia dengan aman.</p>
                    </div>
                    <div class="bg-white p-8 rounded-lg shadow-md text-center">
                        <div class="text-5xl mb-4">👨‍⚕️</div>
                        <h3 class="text-xl font-semibold mb-4">Konsultasi Ahli</h3>
                        <p class="text-gray-600">Dapatkan saran kesehatan gratis dari tim apoteker profesional kami.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section class="py-16 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12 animate-fade-in">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                        Layanan Kami
                    </h2>
                    <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                        Berbagai layanan kesehatan yang kami tawarkan untuk memenuhi kebutuhan Anda.
                    </p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="service-card bg-gradient-to-br from-blue-500 to-blue-600 text-white animate-slide-up">
                        <div class="text-4xl mb-4">🛒</div>
                        <h3 class="text-lg font-semibold mb-2">Belanja Online</h3>
                        <p class="text-sm">Pesan obat kapan saja dari rumah Anda.</p>
                    </div>
                    <div class="service-card bg-gradient-to-br from-green-500 to-green-600 text-white animate-slide-up" style="animation-delay: 0.1s;">
                        <div class="text-4xl mb-4">📄</div>
                        <h3 class="text-lg font-semibold mb-2">Upload Resep</h3>
                        <p class="text-sm">Upload resep dokter dengan mudah dan aman.</p>
                    </div>
                    <div class="service-card bg-gradient-to-br from-purple-500 to-purple-600 text-white animate-slide-up" style="animation-delay: 0.2s;">
                        <div class="text-4xl mb-4">🏥</div>
                        <h3 class="text-lg font-semibold mb-2">Layanan Darurat</h3>
                        <p class="text-sm">Bantuan 24 jam untuk kebutuhan mendadak.</p>
                    </div>
                    <div class="service-card bg-gradient-to-br from-red-500 to-red-600 text-white animate-slide-up" style="animation-delay: 0.3s;">
                        <div class="text-4xl mb-4">📞</div>
                        <h3 class="text-lg font-semibold mb-2">Konsultasi</h3>
                        <p class="text-sm">Tanya apoteker kami kapan saja.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-16 bg-gradient-to-r from-blue-600 to-green-600 text-white">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-6">
                    Siap Memulai Perjalanan Kesehatan Anda?
                </h2>
                <p class="text-xl mb-8">
                    Bergabunglah dengan ribuan pelanggan yang telah mempercayai layanan kami.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('register') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                        Daftar Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition-colors">
                        Masuk
                    </a>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer-custom text-white py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <div class="animate-fade-in">
                        <h3 class="text-xl font-bold mb-4">Apotek Online</h3>
                        <p class="text-gray-300">Menyediakan layanan kesehatan terbaik untuk Anda dan keluarga.</p>
                    </div>
                    <div class="animate-slide-up">
                        <h4 class="font-semibold mb-4">Layanan</h4>
                        <ul class="space-y-2 text-gray-300">
                            <li><a href="#" class="hover:text-white transition-colors">Belanja Online</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Konsultasi</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Upload Resep</a></li>
                            <li><a href="#" class="hover:text-white transition-colors">Layanan Darurat</a></li>
                        </ul>
                    </div>
                    <div class="animate-slide-up" style="animation-delay: 0.1s;">
                        <h4 class="font-semibold mb-4">Kontak</h4>
                        <ul class="space-y-2 text-gray-300">
                            <li>📞 +62 123 4567 890</li>
                            <li>📧 info@apotekonline.com</li>
                            <li>📍 Jakarta, Indonesia</li>
                        </ul>
                    </div>
                    <div class="animate-slide-up" style="animation-delay: 0.2s;">
                        <h4 class="font-semibold mb-4">Ikuti Kami</h4>
                        <div class="flex space-x-4">
                            <a href="#" class="text-gray-300 hover:text-white transition-colors">📘 Facebook</a>
                            <a href="#" class="text-gray-300 hover:text-white transition-colors">📷 Instagram</a>
                            <a href="#" class="text-gray-300 hover:text-white transition-colors">🐦 Twitter</a>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                    <p>&copy; 2024 Apotek Online. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>
</x-app-layout>

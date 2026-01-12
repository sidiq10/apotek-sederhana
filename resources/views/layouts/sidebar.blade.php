<nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-light sidebar">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.orders.index') }}">
                    Kelola Pesanan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.transaksis.index') }}">
                    Kelola Transaksi
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.kategori-obats.index') }}">
                    Kategori Obat
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('admin.reseps.index') }}">
                    Kelola Resep
                </a>
            </li>

            <!-- Reports Section -->
            <hr class="my-2">
            <li class="nav-item">
                <a class="nav-link font-weight-bold" href="#">
                    📊 LAPORAN
                </a>
            </li>
            <li class="nav-item ps-3">
                <a class="nav-link" href="{{ route('admin.reports.transaksi') }}">
                    Laporan Transaksi Penjualan
                </a>
            </li>
            <li class="nav-item ps-3">
                <a class="nav-link" href="{{ route('admin.reports.kategori') }}">
                    Laporan Kategori Obat
                </a>
            </li>
            <li class="nav-item ps-3">
                <a class="nav-link" href="{{ route('admin.reports.resep') }}">
                    Laporan Resep
                </a>
            </li>
        </ul>
    </div>
</nav>

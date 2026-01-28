<header>
    <nav class="navbar navbar-expand-lg header-custom">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a class="navbar-brand text-white fw-bold" href="{{ route('dashboard') }}">
                🏥 Sistem Apotek Online
            </a>
            @if(Auth::user()->role == 'user')
            <ul class="navbar-nav mx-auto d-flex flex-row">
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('obats.index') }}">Katalog Obat</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('reseps.create') }}">Upload Resep</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('orders.index') }}">Pesanan Saya</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('chatbot.index') }}">AI Chatbot</a>
                </li>
                @endif
                @auth
                    @if(Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('admin.dashboard') }}">Admin Panel</a>
                        </li>
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="{{ route('register') }}">Register</a>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>
</header>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon"
        href="https://play-lh.googleusercontent.com/FcRZx_UEXN2uc7uKM5EKGn7Jmb65c8VVELlmligxdfUcjKKIpzFX0SHXFePllD2g4ik"
        type="image/x-icon">
    <title>Scholdent</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- CDN JQuery --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

    {{-- CDN css datatables --}}
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">

    {{-- chartJS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="d-flex flex-column min-vh-100">

    <main class="flex-fill"> {{-- otomatis memenuhi sisa ruang --}}
    @if(Auth::check() && Auth::user()->role == 'admin')
        {{-- sidenav admin --}}
        <div class="d-flex" style="color: #10316B; min-height: 100vh;">
            <div class="d-flex flex-column flex p-3 text-white"
                style="width: 250px; background-color: #F0F5FD;">
                <div class="d-flex align-items-center mb-4">
                    <img src="{{ asset('image/logo.png') }}" alt="logo" style="height: 100px; width: auto;" class="me-2">
                </div>

                <ul class="nav nav-flush flex-column mb-auto" style="font-family: 'Montserrat', sans-serif;">
                    <li class="nav-item mb-1">
                        <a href="{{ route('admin.dashboard') }}"
                            class="nav-link ps-2 {{ request()->routeIs('admin.dashboard') ? 'fw-bold' : '' }}"
                            style="color: #10316B;">Dashboard</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a data-mdb-dropdown-init class="nav-link dropdown-toggle" href="#" style="color: #10316B;">
                            Data Master
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <li class="nav-item mb-1"> <a href="{{ route('admin.users.index') }}"
                                    class="nav-link ps-2 {{ request()->routeIs('admin.users.index') ? 'fw-bold' : '' }}"
                                    style="color: #10316B;"> Pengguna </a> </li>
                            <li class="nav-item mb-1"> <a href="{{ route('admin.scholarships.index') }}"
                                    class="nav-link ps-2 {{ request()->routeIs('admin.scholarships.index') ? 'fw-bold' : '' }}"
                                    style="color: #10316B;"> Beasiswa </a> </li>
                            <li class="nav-item mb-1"> <a href="{{ route('admin.registrants.index') }}"
                                    class="nav-link ps-2 {{ request()->routeIs('admin.registrants.index.*') ? 'fw-bold' : '' }}"
                                    style="color: #10316B;"> Pendaftaran Beasiswa </a> </li>
                            <li class="nav-item mb-1"> <a href="{{ route('admin.contacts.index') }}"
                                    class="nav-link ps-2 {{ request()->routeIs('admin.contacts.index') ? 'fw-bold' : '' }}"
                                    style="color: #10316B;"> Pesan </a> </li>
                        </ul>
                    </li>
                </ul>

                <div class="border-top pt-3">
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                            id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" alt="profile" width="32"
                                height="32" class="rounded-circle me-2">
                            <strong style="color:#10316B;">{{ Auth::user()->name }}</strong>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                            <li><a class="dropdown-item" href="{{ route('logout') }}">Logout</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-4 w-100">
                @yield('content')
            </div>
        </div>

    @elseif(!Auth::check())
        {{-- navbar kalau belum login/daftar --}}
        <section style="background-color: #F0F5FD; z-index:1000; position:relative;">
            <nav class="navbar" style="height: 100px;">
                <div class="d-flex align-items-center ms-5">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('image/logo.png') }}" style="height: 100px; width: auto;" alt="Logo" />
                    </a>
                </div>
                <div class="ms-auto me-5">
                    <a href="{{ route('login') }}" class="btn text-primary fw-bold me-2" style="background-color: #FFEB3B;">
                        Login
                    </a>
                    <a href="{{ route('signup') }}" class="btn fw-bold text-white" style="background-color: #10316B;">
                        Sign Up
                    </a>
                </div>
            </nav>
        </section>
        <div class="container mt-5">
            @yield('content')
        </div>

    @else
        {{-- tampilan nav di user --}}
        <section style="background-color: #F0F5FD; z-index:1000; position:relative;">
            <nav class="navbar d-flex align-items-center justify-content-between"
                style="height: 100px; font-family: 'Montserrat', sans-serif;">
                {{-- Logo --}}
                <div class="ms-5">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('image/logo.png') }}" style="height: 100px; width: auto;" alt="Logo" />
                    </a>
                </div>

                <div class="d-flex align-items-center me-5 gap-4">
                    <a class="nav-link" href="{{ route('home') }}">Beranda</a>
                    <a class="nav-link" href="{{ route('user.category.index') }}">Kategori</a>
                    <a class="nav-link" href="{{ route('user.announcements') }}">Pengumuman</a>
                    <a class="nav-link" href="{{ route('user.history.history') }}">Riwayat Pesan</a>
                    <a href="{{ route('logout') }}" class="btn btn-danger">Logout</a>
                </div>
            </nav>
        </section>

        <div class="container mt-5">
            @yield('content')
        </div>
    @endif
    </main>

    {{-- Footer --}}
    <section>
        <footer>
            <div class="text-center p-3" style="background-color: #10316B; color:#ffffff;">
                © 2025 Copyright:
                <a style="color:#ffffff;" href=""> Scholdent | Beasiswa Untuk Masa Depan Cerah</a>
            </div>
        </footer>
    </section>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
    @stack('script')
</body>

</html>

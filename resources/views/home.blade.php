<section style="background-color: #F0F5FD;">
    @extends('templates.app')

    @section('content')
            <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&display=swap" rel="stylesheet">

            @if (Session::get('success'))
                <div class="alert alert-success w-100">{{ Session::get('success') }}
                    <b>Selamat Datang, {{ Auth::user()->name }}</b>
                </div>
            @endif
            @if (Session::get('logout'))
                <div class="alert alert-warning">{{ Session::get('logout') }}</div>
            @endif

            <div class="text-center mt-5 pt-5" style="font-family: 'Montserrat', sans-serif;">
                <h1 class="text-black"><b>Free <span style="color: 10316B;">Scholarships</span> For Every <span
                            style="color: 10316B;">Bright Student</span></b></h1>
                <h4 class="text-black mt-4">Get free scholarship for every level of education that <bt>
                        </br>every student who actives for a bright future can get
                </h4>

                <div class="container py-5 mt-4">
                    <div class="row g-4 text-center">

                        <div class="col-md-4">
                            <div class="card shadow-sm border-primary-subtle rounded-4 py-4 text-center">
                                <img src="image/academic.png" class="w-25 mx-auto d-block mb-3" alt="academic">
                                <h5 class="fw-bold">Academic</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card shadow-sm border-primary-subtle rounded-4 py-4 text-center">
                                <img src="image/non.png" class="w-25 mx-auto d-block mb-3" alt="academic">
                                <h5 class="fw-bold">Non-Academic</h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card shadow-sm border-primary-subtle rounded-4 py-4 text-center">
                                <img src="image/economical.png" class="w-25 mx-auto d-block mb-3" alt="academic">
                                <h5 class="fw-bold">Economical</h5>
                            </div>
                        </div>
                    </div>

                    <div>
                        <a href="#">
                            <img src="image/panah.png" class="md-5 my-5" width="70" height="60">
                        </a>
                    </div>
        </section>

        <section class="py-5" style="font-family: 'Montserrat', sans-serif;">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Kolom teks -->
                    <div class="col-md-6">
                        <h2 class="fw-bold" style="color: #10316B;">
                            Program Beasiswa Indonesia 2025<br>
                            <span style="color: #0B409C;">Akan Segera Dibuka!</span>
                        </h2>
                        <p class="mt-3" style="color: #333; text-align: justify;">
                            Untuk mendukung generasi muda Indonesia dalam meraih pendidikan yang lebih tinggi,
                            program beasiswa ini hadir sebagai bentuk komitmen kami dalam menciptakan sumber
                            daya manusia unggul, berdaya saing, dan berintegritas. <br><br>
                            Beasiswa ini terbuka bagi seluruh pelajar dan mahasiswa yang memiliki semangat belajar
                            tinggi serta tekad untuk berkontribusi bagi kemajuan bangsa.
                        </p>
                    </div>

                    <div class="col-md-6 text-center">
                        <img src="image/beasiswa.jpg" alt="Scholarship" class="img-fluid rounded-3 shadow-sm">
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5" style="font-family: 'Montserrat', sans-serif;">
            <div class="container">
                <div class="row align-items-center">
                    <!-- Kolom gambar di kiri -->
                    <div class="col-md-6 text-center">
                        <img src="image/keuntungan.jpg" class="img-fluid rounded-3 shadow-sm" alt="Keuntungan Beasiswa">
                    </div>

                    <!-- Kolom teks di kanan -->
                    <div class="col-md-6">
                        <h2 class="fw-bold" style="color: #10316B;">
                            Apa Sih
                            <span style="color: #0B409C;">Keuntungannya?</span>
                        </h2>
                        <p class="mt-3" style="text-align: justify;">
                            Program Beasiswa Umum 2025 memberikan dukungan biaya pendidikan bagi pelajar dan mahasiswa
                            berprestasi di
                            seluruh Indonesia. <br>Penerima beasiswa akan mendapatkan bantuan biaya kuliah, pelatihan
                            pengembangan diri,
                            serta kesempatan berjejaring dengan penerima beasiswa lainnya.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-5" style="font-family: 'Montserrat', sans-serif; background-color: #F0F5FD;">
            <div class="text-center py-4">
                <h3 class="fw-bold" style="color: #10316B;">Wujudkan Mimpimu Bersama Beasiswa</h3>
                <img src="image/logo.png" class="ms-5" style="height: 120px; width: auto;" alt="Logo">
                <p style="ont-family: 'Montserrat', sans-serif;">Dapatkan kesempatan untuk melanjutkan pendidikan tanpa batas.
                    Kami percaya setiap impian pantas untuk diperjuangkan. Daftar Sekarang!</p>
            </div>
        </section>

        <section class="py-5" style="font-family: 'Montserrat', sans-serif; background-color: #10316B;">
            <div class="container col-md-10">
                <div class="row align-items-center justify-content-between">

                    <!-- KIRI: Teks promosi -->
                    <div class="col-md-6 text-white mb-4 mb-md-0">
                        <h2 class="fw-bold mb-3">Hubungi Kami Sekarang</h2>
                        <p class="lead">
                            Ingin tahu lebih banyak tentang beasiswa yang tersedia?<br>
                            Kirim pesan kepada kami dan tim Scholdent akan segera menghubungi Anda.
                        </p>
                        <ul class="list-unstyled mt-4">
                            <li class="mb-2"><i class="fas fa-envelope me-2"></i> scholdent@gmail.com</li>
                            <li class="mb-2"><i class="fas fa-phone me-2"></i> +62 812 3456 7890</li>
                            <li><i class="fas fa-map-marker-alt me-2"></i> Bogor, Indonesia</li>
                        </ul>
                    </div>

                    <!-- KANAN: Form -->
                    <div class="col-md-5">
                        <div class="card shadow-lg border-0 rounded-4">
                            <div class="card-body p-4">
                                <h4 class="text-center mb-4 fw-bold" style="color: #10316B;">Kirim Pesan</h4>

                                <form action="{{ route('user.contact.store') }}" method="POST">
                                    @csrf

                                    <!-- Name -->
                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <input type="text" name="name" class="form-control" required />
                                        <label class="form-label">Nama</label>
                                    </div>

                                    <!-- Email -->
                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <input type="email" name="email" class="form-control" required />
                                        <label class="form-label">Email</label>
                                    </div>

                                    <!-- Nomor HP -->
                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <input type="text" name="number" class="form-control" required />
                                        <label class="form-label">No Handphone</label>
                                    </div>

                                    <!-- Pesan -->
                                    <div data-mdb-input-init class="form-outline mb-4">
                                        <textarea class="form-control" name="message" rows="4" required></textarea>
                                        <label class="form-label">Pesan</label>
                                    </div>

                                    <button class="btn btn-primary w-100" type="submit">
                                        Kirim Pesan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

    @endsection

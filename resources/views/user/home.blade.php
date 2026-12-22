<x-layout title="Home">
    <section class="bg-primary text-white rounded-4 p-5 text-center shadow-sm">
        <h1 class="display-5 fw-bold">Selamat Datang di Website Sekolah Kami</h1>
        <p class="lead mx-auto" style="max-width: 700px;">
            Sekolah yang berkomitmen menciptakan lingkungan belajar yang aman, inovatif,
            dan menyenangkan untuk membentuk siswa yang berprestasi serta berkarakter.
        </p>

        <div class="d-flex gap-2 justify-content-center flex-wrap mt-4">
            <a href="{{ route('user.about') }}" class="btn btn-light btn-lg">Tentang Sekolah</a>
            <a href="{{ route('user.contact') }}" class="btn btn-outline-light btn-lg">Hubungi Kami</a>
        </div>
    </section>

    <section class="mt-5">
        <h2 class="h3 fw-bold text-center mb-4">Informasi Utama</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <article class="card h-100 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="card-title h5">Pendidikan Berkualitas</h2>
                        <p class="card-text text-secondary">
                            Pembelajaran berbasis karakter dan teknologi untuk mendukung
                            perkembangan akademik serta potensi setiap siswa.
                        </p>
                    </div>
                </article>
            </div>

            <div class="col-md-4">
                <article class="card h-100 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="card-title h5">Kegiatan Ekstrakurikuler</h2>
                        <p class="card-text text-secondary">
                            Beragam kegiatan olahraga, seni, kepemimpinan, dan keilmuan
                            untuk mengembangkan bakat dan keterampilan siswa.
                        </p>
                    </div>
                </article>
            </div>

            <div class="col-md-4">
                <article class="card h-100 shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="card-title h5">Lingkungan Sekolah</h2>
                        <p class="card-text text-secondary">
                            Fasilitas pembelajaran yang nyaman dan suasana sekolah yang
                            aman untuk menumbuhkan semangat belajar.
                        </p>
                    </div>
                </article>
            </div>
        </div>
    </section>
</x-layout>

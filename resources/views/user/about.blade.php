<x-layout title="About">
    <section class="bg-white border rounded-4 shadow-sm p-5 text-center">
        <h1 class="display-5 fw-bold">Tentang Sekolah Kami</h1>
        <p class="lead text-secondary mx-auto" style="max-width: 680px;">
            Sekolah Kami adalah lembaga pendidikan yang berupaya memberikan pembelajaran
            berkualitas, membangun karakter, dan menyiapkan siswa menghadapi masa depan.
        </p>

        <div class="d-flex gap-2 justify-content-center flex-wrap mt-4">
            <a href="{{ route('user.contact') }}" class="btn btn-primary btn-lg">Informasi Pendaftaran</a>
            <a href="{{ route('user.home') }}" class="btn btn-outline-primary btn-lg">Kembali ke Beranda</a>
        </div>
    </section>

    <section class="row g-4 mt-2">
        <div class="col-md-6">
            <article class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="card-title h4">Visi</h2>
                    <p class="card-text text-secondary">
                        Menjadi sekolah unggul dalam pembentukan siswa yang cerdas,
                        berkarakter, kreatif, dan berwawasan global.
                    </p>
                </div>
            </article>
        </div>

        <div class="col-md-6">
            <article class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="card-title h4">Misi</h2>
                    <ul class="card-text text-secondary mb-0">
                        <li>Menyelenggarakan pembelajaran yang aktif dan bermakna.</li>
                        <li>Menumbuhkan nilai disiplin, jujur, dan tanggung jawab.</li>
                        <li>Mengembangkan bakat serta minat siswa secara berkelanjutan.</li>
                    </ul>
                </div>
            </article>
        </div>
    </section>

    <section class="bg-white border rounded-4 shadow-sm p-4 p-md-5 mt-4">
        <h2 class="h3 fw-bold">Profil Singkat</h2>
        <p class="text-secondary mb-3">
            Dengan tenaga pendidik yang berdedikasi, sekolah menyediakan proses belajar
            yang berpusat pada siswa dan mengembangkan kemampuan akademik maupun non-akademik.
        </p>
        <p class="text-secondary mb-0">
            Sekolah Kami bekerja sama dengan orang tua dan masyarakat untuk menciptakan
            lingkungan pendidikan yang mendukung tumbuh kembang siswa secara optimal.
        </p>
    </section>
</x-layout>

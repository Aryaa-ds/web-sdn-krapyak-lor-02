<x-layout title="Contact">
    <section class="text-center mb-5">
        <h1 class="display-5 fw-bold">Hubungi Sekolah Kami</h1>
        <p class="lead text-secondary mx-auto" style="max-width: 680px;">
            Untuk informasi pendaftaran, kegiatan sekolah, atau pertanyaan lainnya,
            silakan hubungi kami melalui informasi berikut.
        </p>
    </section>

    <section class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 fw-bold mb-4">Informasi Kontak</h2>
                    <p><strong>Alamat:</strong><br>Jl. Pendidikan No. 10, Kota Contoh</p>
                    <p><strong>Telepon:</strong><br>(021) 555-1234</p>
                    <p><strong>Email:</strong><br>info@sekolahkami.sch.id</p>
                    <p class="mb-0"><strong>Jam Layanan:</strong><br>Senin-Jumat, 07.30-15.30 WIB</p>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 fw-bold mb-4">Kirim Pesan</h2>
                    <form>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" placeholder="Masukkan nama Anda">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" class="form-control" id="email" placeholder="nama@email.com">
                        </div>
                        <div class="mb-3">
                            <label for="pesan" class="form-label">Pesan</label>
                            <textarea class="form-control" id="pesan" rows="5" placeholder="Tuliskan pesan Anda"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                        <a href="{{ route('user.home') }}" class="btn btn-outline-secondary ms-2">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layout>

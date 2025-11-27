@extends('layout.app')

@section('title', 'Kontak Sekolah')

@section('content')
<div class="container my-5">

    <!-- Judul -->
    <h3 class="fw-bold text-center mb-4">📞 Kontak</h3>
    <h5 class="text-center text-success mb-5">SMKN 4 Bogor</h5>

    <div class="row g-4">
        <!-- Form Kontak -->
        <div class="col-12 col-lg-6">
            <div class="p-4 bg-white rounded-3 shadow-sm h-100">
                <h5 class="fw-semibold mb-3">Hubungi Developer</h5>
                <div class="alert alert-warning"><a href="https://smkn4bogor.sch.id/"
                        class="btn btn-primary rounded-circle"><i class="bi bi-envelope-fill"></i></a>Email Admin</div>

                {{-- Jika form aktif, bisa ganti ini dengan form input --}}
                {{-- 
                <form>
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" class="form-control" placeholder="Masukkan nama Anda">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="Masukkan email Anda">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan</label>
                        <textarea class="form-control" rows="4" placeholder="Tulis pesan Anda"></textarea>
                    </div>
                    <button class="btn btn-primary w-100">Kirim</button>
                </form>
                --}}
            </div>
        </div>

        <!-- Alamat -->
        <div class="col-12 col-lg-6">
            <div class="p-4 bg-white rounded-3 shadow-sm h-100">
                <h5 class="fw-semibold mb-3">Alamat</h5>
                <p class="mb-1 text-muted">
                    Jl. Raya Tajur, Kp. Buntar RT.02/RW.08, Kel. Muara sari, Kec. Bogor Selatan, RT.03/RW.08, Muarasari,
                    Kec. Bogor Sel., Kota Bogor, Jawa Barat 16137
                </p>
                <p class="mb-1"><strong>No Telp:</strong> (0251) 8645033</p>
                <p class="mb-3"><strong>Email:</strong> smkn4bogor.sch.id</p>

                <!-- Sosial Media -->
                <div class="d-flex gap-2">
                    <a href="https://web.facebook.com/p/SMK-NEGERI-4-KOTA-BOGOR-100054636630766/?locale=id_ID&_rdc=1&_rdr#"
                        class="btn btn-primary rounded-circle"><i class="bi bi-facebook"></i></a>
                    <a href="https://youtube.com/@smknegeri4bogor905?si=MyOYZY6C7uFtFyEP"
                        class="btn btn-danger rounded-circle"><i class="bi bi-youtube"></i></a>
                    <a href="https://www.instagram.com/smkn4bogor" class="btn btn-dark rounded-circle"><i
                            class="bi bi-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Lokasi Sekolah -->
    <div class="map-container mx-auto bg-white rounded-3 shadow-sm p-3 mt-5"
        style="width: 100%; max-width: 1000px; aspect-ratio: 16/9;">
        <h5 class="text-center fw-semibold mb-3">📍 Lokasi Sekolah</h5>
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.0498825216937!2d106.82211897410242!3d-6.640728064915767!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c8b16ee07ef5%3A0x14ab253dd267de49!2sSMAN%201%20Cibungbulang!5e0!3m2!1sid!2sid!4v1756168089377!5m2!1sid!2sid"
            width="100%" height="100%" style="border:0; border-radius:8px;" allowfullscreen loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>

</div>

<style>
.btn.rounded-circle {
    width: 40px;
    height: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 1.2rem;
}

.map-container {
    position: relative;
    overflow: hidden;
}
</style>
@endsection
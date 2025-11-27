@extends('layout.app')

@section('content')

<div class="card shadow mb-4 w-100">
    <div class="card-header py-3">
        <h6 class="fw-bold text-center">SMKN 4 Kota Bogor</h6>
    </div>
    <div class="card-body">

        <!-- Slider -->
        <section class="slider mb-4">
            <div class="slider-card overflow-hidden">
                <div class="slides d-flex">
                    <img src="{{ asset('image/Sekolah.jpg') }}" alt="Slide 1">
                    <img src="{{ asset('image/Bhio.jpg') }}" alt="Slide 2">
                    <img src="{{ asset('image/smk-negeri-4-kota-bogor.jpg') }}" alt="Slide 3">
                </div>
                <div class="container my-4">
                    <div class="row align-items-center">
                        <!-- Teks -->
                        <div class="col-12 col-lg-6 mb-3">
                            <p class="fw-bold text-justify">
                                SMKN 4 Kota Bogor adalah sekolah menengah kejuruan negeri yang beralamat di KP. Buntar,
                                Kelurahan Muarasari, Kecamatan Kota Bogor Selatan, Kota Bogor, Jawa Barat.
                                Sekolah ini resmi didirikan pada Tahun 2009, berdasarkan SK Pendirian dan Operasional
                                Nomor
                                421-45-177 Tahun 2009, tertanggal 15 Juni 2009.
                                <br><br>
                                SMKN 4 Bogor memiliki Akreditasi <strong>A</strong>, menunjukkan mutu pendidikan yang
                                tinggi, serta
                                komitmen dalam menghasilkan lulusan yang kompeten dan siap bersaing.
                                <br><br>
                                Sekolah ini mempunyai luas tanah sekitar 12.720 m², yang digunakan sebagai modal untuk
                                mendukung
                                fasilitas pembelajaran yang memadai.
                                <br><br>
                                Untuk mendukung pelaksanaan pendidikan vokasi, SMKN 4 Bogor menerapkan kerja sama dengan
                                sejumlah
                                industri besar, baik di dalam maupun luar negeri. Program kelas industri seperti di
                                jurusan
                                Teknik Kendaraan Ringan (TKR), Teknik Komputer dan Jaringan (TKJ), Rekayasa Perangkat
                                Lunak (RPL), dan
                                Teknik Fabrikasi Logam (TFL) menjadi daya tarik tersendiri.
                            </p>
                        </div>

                        <div class="col-12 col-lg-6">
                            <div class="ratio ratio-16x9 shadow rounded">
                                <iframe src="https://www.youtube.com/embed/N6cmqCbQllo?controls=1&rel=0"
                                    title="Profil SMKN 4 Kota Bogor"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                </div>

                    <section class="mb-5 bg-primary text-white p-4 rounded">
                        <h5 class="fw-bold text-center mb-4">Berita & Kegiatan</h5>

                        <div class="row g-4">
                            @forelse ($latestNews as $item)
                            <div class="col-12 col-md-4">
                                <article class="card h-100 shadow-sm">
                                    <a href="{{ route('news.show', $item->id) }}">
                                        <img src="{{ asset('image/' . $item->image) }}" alt="{{ $item->title }}"
                                            class="card-img-top img-fluid rounded-top"
                                            style="height: 220px; object-fit: cover;">

                                    </a>
                                    <div class="card-body">
                                        <h6 class="card-title fw-bold text-dark">{{ $item->title }}</h6>
                                    </div>
                                </article>
                            </div>
                            @empty
                            <p class="text-center text-white">Belum ada berita.</p>
                            @endforelse
                        </div>

                        <!-- Link ke halaman berita lain -->
                        <div class="text-center mt-4">
                            <a href="/news" class="btn btn-light btn-sm fw-bold shadow-sm">
                                Lihat Berita Lainnya &raquo;
                            </a>
                        </div>
                    </section>



                    <style>
                    /* Supaya teks rapi di layar kecil */
                    @media (max-width: 768px) {
                        p.fw-bold {
                            font-size: 0.9rem;
                            line-height: 1.6;
                        }
                    }
                    </style>

            </div>
            <p class="fw-bold text-center mt-3">
                Didirikan dengan tujuan mendukung pendidikan kejuruan berkualitas, SMKN 4 Kota Bogor memiliki
                berbagai jurusan unggulan, seperti:
            </p>
        </section>

        <!-- 4 Card Jurusan -->
        <div class="row text-center">
            <!-- TKJ -->
            <div class="col-md-3 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            Teknik Jaringan Komputer dan Telekomunikasi (TJKT)
                        </h5>
                        <img src="{{ asset('image/tjkt.jpeg') }}" alt="TJKT" class="img-fluid mb-2 jurusan-img">
                        <p class="card-text">
                            Fokus pada perakitan, konfigurasi, dan perawatan jaringan komputer.
                        </p>
                    </div>
                </div>
            </div>

            <!-- PPLG -->
            <div class="col-md-3 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            Pengembangan Perangkat Lunak dan Gim (PPLG)
                        </h5>
                        <img src="{{ asset('image/pplg.jpeg') }}" alt="PPLG" class="img-fluid mb-2 jurusan-img">
                        <p class="card-text">
                            Mempelajari pembuatan aplikasi, pemrograman, dan pengembangan sistem.
                        </p>
                    </div>
                </div>
            </div>

            <!-- TPFL -->
            <div class="col-md-3 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            Teknik Pengelasan dan Fabrikasi Logam (TPFL)
                        </h5>
                        <img src="{{ asset('image/tplf.jpeg') }}" alt="TPFL" class="img-fluid mb-2 jurusan-img">
                        <p class="card-text">
                            Spesialisasi di bidang pengelasan, fabrikasi, dan konstruksi logam.
                        </p>
                    </div>
                </div>
            </div>

            <!-- TO -->
            <div class="col-md-3 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">
                            Teknik Otomotif (TO)
                        </h5><br><br>
                        <img src="{{ asset('image/to.jpeg') }}" alt="TO" class="img-fluid mb-2 jurusan-img">
                        <p class="card-text">
                            Mempelajari perawatan, perbaikan, dan teknologi kendaraan bermotor.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const slides = document.querySelector('.slides');
    const total = document.querySelectorAll('.slides img').length;
    let index = 0;

    function showSlide(i) {
        index = (i + total) % total;
        slides.style.transform = `translateX(-${index * 100}%)`;
    }

    setInterval(() => showSlide(index + 1), 5000);
});
</script>

<style>
.slides {
    display: flex;
    transition: transform 0.5s ease-in-out;
}

.slides img {
    flex: 0 0 100%;
    height: auto;
    max-width: 100%;
}

/* Ukuran seragam untuk gambar jurusan */
.jurusan-img {
    height: 150px;
    /* Semua gambar setinggi 150px */
    width: 100%;
    /* Ikuti lebar container */
    object-fit: cover;
    /* Memotong bagian luar agar rapi */
    border-radius: 8px;
    /* Tambahan: sudut sedikit membulat */
}
</style>

@endsection
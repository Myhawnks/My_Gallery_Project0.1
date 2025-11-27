<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak - My Gallery</title>
    <link href="{{ asset('template/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('template/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        html, body { height: 100%; margin: 0; }
        .container-full { display: flex; height: 100vh; }
        .sidebar-left { width: 50%; background-color: #4e73df; color: #fff; padding: 30px; }
        .sidebar-nav { display: flex; gap: 20px; margin-bottom: 30px; }
        .sidebar-nav a { color: #fff; text-decoration: none; font-weight: 600; }
        .sidebar-nav a:hover { text-decoration: underline; }
        .sidebar-intro h2 { font-size: 1.8rem; margin-bottom: 15px; }
        .sidebar-images { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-top: 20px; }
        .sidebar-images img { width: 100%; height: 120px; object-fit: cover; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        .content-section { width: 50%; display: flex; justify-content: center; align-items: center; background-color: #f8f9fc; padding: 30px; }
        .card-content { background: #fff; padding: 30px; border-radius: 20px; box-shadow: 0 8px 30px rgba(0,0,0,0.2); max-width: 500px; }
        .contact-info p { margin: 10px 0; }
        @media (max-width: 992px) { .container-full { flex-direction: column; } .sidebar-left, .content-section { width: 100%; } .sidebar-images { grid-template-columns: 1fr 1fr; } }
    </style>
</head>
<body>
    <div class="container-full">
        <!-- Sidebar kiri -->
        <div class="sidebar-left">
            <div class="sidebar-nav">
                <a href="/">Beranda</a>
                <a href="/about">Tentang</a>
                <a href="/contact">Kontak</a>
            </div>
            <div class="sidebar-intro">
                <h2>Hubungi Kami</h2>
                <p>Jika ada pertanyaan atau saran, silakan hubungi kami melalui informasi di bawah.</p>
            </div>
            <div class="sidebar-images">
                <img src="{{ asset('image/smk-negeri-4-kota-bogor.jpg') }}" alt="Image 1">
                <img src="{{ asset('image/upacara.jpeg') }}" alt="Image 2">
                <img src="{{ asset('image/Sekolah.jpg') }}" alt="Image 3">
                <img src="{{ asset('image/6.jpg') }}" alt="Image 4">
                <img src="{{ asset('image/7.jpg') }}" alt="Image 5">
                <img src="{{ asset('image/8.jpg') }}" alt="Image 6">
                <img src="{{ asset('image/9.jpg') }}" alt="Image 1">
                <img src="{{ asset('image/10.jpg') }}" alt="Image 2">
                <img src="{{ asset('image/11.jpg') }}" alt="Image 3">
                <img src="{{ asset('image/12.jpg') }}" alt="Image 4">
                <img src="{{ asset('image/13.jpg') }}" alt="Image 5">
                <img src="{{ asset('image/21.jpg') }}" alt="Image 6">
            </div>
        </div>

        <!-- Konten kanan -->
        <div class="content-section">
            <div class="card-content contact-info">
                <h3>Kontak Kami</h3>
                <p><i class="fas fa-map-marker-alt"></i> Alamat: Jl. Buntar No. 123, Kota Bogor</p>
                <p><i class="fas fa-phone"></i> Telepon: (0251) 123456</p>
                <p><i class="fas fa-envelope"></i> Email: hunk8417@gmail.com</p>
                <p><i class="fas fa-globe"></i> Website: www.mygallery.com</p>
            </div>
        </div>
    </div>
</body>
</html>

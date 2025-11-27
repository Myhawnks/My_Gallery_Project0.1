<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>My Gallery - Login</title>

    <!-- Custom fonts -->
    <link href="{{ asset('template/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800,900" rel="stylesheet">

    <!-- Custom styles -->
    <link href="{{ asset('template/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        html, body {
            height: 100%;
            margin: 0;
        }

        .container-full {
            display: flex;
            height: 100vh;
        }

        /* Sidebar kiri setengah layar */
        .sidebar-left {
            width: 50%;
            background-color: #4e73df;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            padding: 30px;
        }

        /* Navbar atas di sidebar kiri */
        .sidebar-nav {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .sidebar-nav a {
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .sidebar-nav a:hover {
            text-decoration: underline;
        }

        /* Judul / intro */
        .sidebar-intro {
            margin-bottom: 20px;
            font-size: 1.4rem;
            font-weight: 500;
        }

        /* Container 6 images */
        .sidebar-images {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 20px;
        }

        .sidebar-images img {
            width: 100%;
            height: 120px;
            object-fit: cover;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        /* Login card setengah layar */
        .login-section {
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f8f9fc;
        }

        .login-card {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            background: #ffffff;
            max-width: 400px;
            width: 100%;
            padding: 30px;
        }

        .login-logo {
            width: 120px;
            height: 130px;
            object-fit: cover;
            margin-bottom: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-login {
            background: #4e73df;
            border: none;
            transition: background 0.3s ease;
        }

        .btn-login:hover {
            background: #2e59d9;
        }

        @media (max-width: 992px) {
            .container-full {
                flex-direction: column;
            }
            .sidebar-left, .login-section {
                width: 100%;
                height: auto;
            }
            .sidebar-images {
                grid-template-columns: 1fr 1fr;
            }
            .sidebar-images img {
                height: 100px;
            }
        }
    </style>
</head>

<body>
    @if($errors->any())
    <script>
        Swal.fire({
            title: "Terjadi Kesalahan",
            text: "@foreach($errors->all() as $error) {{ $error }}{{ $loop->last ? '.' : ',' }} @endforeach",
            icon: "error"
        });
    </script>
    @endif

    <div class="container-full">
        <!-- Sidebar kiri -->
        <div class="sidebar-left">
            <!-- Navbar atas di sidebar -->
            <div class="sidebar-nav">
                <a href="/">Beranda</a>
                <a href="/about">Tentang</a>
                <a href="/contact">Kontak</a>
            </div>

            <!-- Intro text -->
            <div class="sidebar-intro">
                <h2>Selamat Datang di Web Gallery</h2>
                <p>Berikut beberapa koleksi gambar kami</p>
            </div>

            <!-- Gallery images -->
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

        <!-- Login card setengah layar -->
        <div class="login-section">
            <div class="login-card">
                <div class="text-center">
                    <img src="{{ asset('image/smkn 4.jpeg') }}" alt="Logo SMKN 4" class="login-logo">
                    <h3 class="fw-bold text-dark mb-2" style="font-size: 2rem; letter-spacing: 1px;">
                        <strong>Login</strong>
                    </h3>
                    <p class="text-muted fs-5">
                        Silahkan <span class="fw-semibold text-primary">Login Untuk Masuk ke halaman utama</span>
                    </p>
                </div>

                <form class="user" action="/login" method="POST">
                    @csrf
                    <div class="form-group mb-3">
                        <input type="email" class="form-control form-control-user" name="email"
                            placeholder="Alamat Email" required>
                    </div>
                    <div class="form-group mb-3">
                        <input type="password" class="form-control form-control-user" name="password"
                            placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn btn-login text-white btn-user btn-block">
                        Login
                    </button>
                </form>

                <div class="text-center mt-3">
                    <a class="small" href="/register">Buat Akun Baru</a>
                </div>      
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('template/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('template/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('template/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('template/js/sb-admin-2.min.js') }}"></script>

</body>
</html>

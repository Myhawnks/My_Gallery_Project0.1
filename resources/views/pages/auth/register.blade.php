<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>My Gallery - Register</title>

    <!-- Custom fonts -->
    <link href="{{ asset('template/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800,900" rel="stylesheet">

    <!-- Custom styles -->
    <link href="{{ asset('template/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-card {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2);
            background: #ffffff;
            max-width: 420px;
            width: 100%;
            padding: 30px;
        }

        .register-logo {
            width: 120px;
            height: 130px;
            object-fit: cover;
            margin-bottom: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-register {
            background: #4e73df;
            border: none;
            transition: background 0.3s ease;
        }

        .btn-register:hover {
            background: #2e59d9;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 col-xl-5">
                <div class="card register-card">
                    <div class="text-center">
                        <img src="{{ asset('image/smkn 4.jpeg') }}" alt="Logo SMKN 4" class="register-logo">
                        <h3 class="text-dark fw-bold mb-2">Buat Akun Baru</h3>
                        <p class="text-muted mb-4">Daftar untuk mengakses Web Gallery SMKN 4</p>
                    </div>
                    <form class="user" action="/register" method="POST" onsubmit="const submitBtn = document.getElementById('submitBtn'); submitBtn.disabled = true; submitBtn.textContent = 'Loading...'">
                        @csrf
                        <div class="form-group mb-3">
                            <input type="text" class="form-control form-control-user @error('name') is-invalid @enderror"
                                name="name" placeholder="Masukan Nama Lengkap">
                                @error('name')
                                    <span class="invalid-feedback">
                                        {{ $message }}
                                    </span>
                                @enderror
                        </div>
                        <div class="form-group mb-3">
                            <input type="email" class="form-control form-control-user @error('email') is-invalid @enderror"
                                name="email" placeholder="Masukan Alamat Email">
                                @error('email')
                                    <span class="invalid-feedback">
                                        {{ $message }}
                                    </span>
                                @enderror
                        </div>
                        <div class="form-group mb-3">
                            <input type="password" class="form-control form-control-user @error('password') is-invalid @enderror"
                                name="password" placeholder="Masukan Password">
                                @error('password')
                                    <span class="invalid-feedback">
                                        {{ $message }}
                                    </span>
                                @enderror
                        </div>
                        <button id="submitBtn" type="submit" class="btn btn-register text-white btn-user btn-block">
                            Daftar
                        </button>
                    </form>
                    <div class="text-center mt-3">
                        <a class="small" href="/">Sudah punya akun? Login</a>
                    </div>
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

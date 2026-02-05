<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bimbel | Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #ffffff, #aec8ff);
            min-height: 100vh;
        }

        .login-card {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .2);
        }

        .login-left {
            background: #f8f9fa;
            padding: 40px;
        }

        .login-right {
            background: #fff;
            padding: 40px;
        }

        .form-control {
            height: 48px;
            border-radius: 10px;
        }

        .btn-login {
            height: 48px;
            border-radius: 10px;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .login-left {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="row login-card w-100" style="max-width: 900px;">

            <!-- LEFT -->
            <div class="col-md-6 login-left d-flex align-items-center justify-content-center">
                {{-- <img src="https://mdbcdn.b-cdn.net/img/Photos/new-templates/bootstrap-login-form/draw2.webp"
                    class="img-fluid" alt="Login"> --}}
                <img src="{{ asset('assets/img/brand.png') }}" class="img-fluid" alt="Login">
            </div>

            <!-- RIGHT -->
            <div class="col-md-6 login-right">
                <h3 class="fw-bold mb-2">Selamat Datang 👋</h3>
                <p class="text-muted mb-4">Silakan login untuk melanjutkan</p>

                <form action="{{ route('proses-Login') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••">
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="remember">
                            <label class="form-check-label" for="remember">
                                Remember me
                            </label>
                        </div>
                        <a href="#" class="text-decoration-none">Lupa password?</a>
                    </div>

                    <button class="btn btn-primary w-100 btn-login">Login</button>

                    <p id="login-message" class="text-center mt-4 mb-0 text-muted">
                        Anda saat ini belum login !!
                    </p>
                </form>
            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {

            @if (session('gagal'))
                $('#login-message')
                    .text("{{ session('gagal') }}")
                    .removeClass('text-muted')
                    .addClass('text-danger fw-bold');
            @endif

        });
    </script>

</body>

</html>

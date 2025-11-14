<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login - Purple Admin</title>

    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" />

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #7b2ff7, #f107a3);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .auth-card {
            width: 380px;
            background: #fff;
            border-radius: 16px;
            padding: 40px 35px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .auth-card img {
            width: 100px;
            margin-bottom: 15px;
        }

        .auth-card h4 {
            font-weight: 600;
            color: #3b3b3b;
            margin-bottom: 5px;
        }

        .auth-card h6 {
            font-weight: 400;
            color: #888;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-control {
            width: 100%;
            border: 1.5px solid #ddd;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 15px;
            color: #333;
            transition: all 0.3s ease;
            background-color: #fff;
            display: block;
        }

        .form-control:focus {
            border-color: #7b2ff7;
            box-shadow: 0 0 5px rgba(123, 47, 247, 0.4);
            outline: none;
        }

        .btn-login {
            background: linear-gradient(45deg, #9b51e0, #6a11cb);
            border: none;
            width: 100%;
            padding: 14px;
            border-radius: 10px;
            color: #fff;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .btn-login:hover {
            background: linear-gradient(45deg, #6a11cb, #9b51e0);
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(155, 81, 224, 0.3);
        }

        .text-danger {
            color: #d9534f;
            font-size: 13px;
            margin-top: 5px;
            display: block;
        }

        @media (max-width: 420px) {
            .auth-card {
                width: 90%;
                padding: 30px 25px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-card">
        <img src="{{ asset('assets/images/logo.svg') }}" alt="logo">
        <h4>Welcome Back!</h4>
        <h6>Sign in to continue</h6>

        <form method="POST" action="{{ route('actionLogin') }}">
            @csrf

            <div class="form-group">
                <input type="email" name="email" placeholder="Email"
                    class="form-control @error('email') is-invalid @enderror" required autofocus>
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <input type="password" name="password" placeholder="Password"
                    class="form-control @error('password') is-invalid @enderror" required>
                @error('password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn-login">SIGN IN</button>
        </form>
    </div>

    <script>
        @if (session('success'))
            Swal.fire({
                icon: "success",
                title: "Berhasil",
                text: "{{ session('success') }}",
                showConfirmButton: true
            });
        @elseif (session('error'))
            Swal.fire({
                icon: "error",
                title: "Gagal!",
                text: "{{ session('error') }}",
                showConfirmButton: true
            });
        @endif
    </script>
</body>

</html>

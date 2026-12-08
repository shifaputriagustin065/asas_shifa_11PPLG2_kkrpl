
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PPLG SMKN 4 Tasikmalaya</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #83c9df, #d9f2fa);
            padding: 20px;
        }

        .login-container {
            width: 900px;
            max-width: 100%;
            min-height: 500px;
            background: white;
            border-radius: 18px;
            display: flex;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }

        .login-left {
            flex: 1;
            background: #83c9df;
            color: #073b55;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-left h1 {
            font-size: 34px;
            margin-bottom: 15px;
        }

        .login-left p {
            line-height: 1.7;
            font-size: 15px;
        }

        .login-left .logo {
            font-size: 55px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .login-right {
            flex: 1;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-right h2 {
            color: #087397;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #174c60;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbdde3;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #269fc0;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #168bad;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #086c8c;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 7px;
        }

        .footer {
            text-align: center;
            color: #888;
            font-size: 12px;
            margin-top: 30px;
        }

        @media(max-width: 700px) {
            .login-container {
                flex-direction: column;
            }

            .login-left {
                padding: 35px 25px;
            }

            .login-left h1 {
                font-size: 26px;
            }

            .login-right {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="login-left">
        <div class="logo">PPLG</div>

        <h1>Selamat Datang!</h1>

        <p>
            Sistem Informasi Jurusan Pengembangan
            Perangkat Lunak dan Gim
            SMKN 4 Tasikmalaya.
        </p>

        <br>

        <p>
            Silakan login untuk mengakses
            informasi dan data jurusan PPLG.
        </p>
    </div>

    <div class="login-right">

        <h2>Login Akun</h2>

        <p class="subtitle">
            Masuk untuk melanjutkan ke halaman utama
        </p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn-login">
                LOGIN
            </button>
        </form>

        <div class="footer">
            © 2026 PPLG SMKN 4 Tasikmalaya
        </div>

    </div>

</div>

</body>
</html>

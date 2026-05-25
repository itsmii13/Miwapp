<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MI WATCH — Register Customer</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700;800&display=swap" rel="stylesheet">
</head>
<body>
<main class="container-fluid px-5" style="padding: 60px 0;">
    <!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>MI WATCH — Register Customer</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;700;800&display=swap" rel="stylesheet">

    <style>
        body{
            margin:0;
            min-height:100vh;
            font-family:'Poppins',sans-serif;

            background:
                radial-gradient(circle at left, rgba(0,212,255,.25), transparent 35%),
                radial-gradient(circle at right, rgba(157,0,255,.20), transparent 35%),
                #020617;

            display:flex;
            justify-content:center;
            align-items:center;

            overflow:hidden;
        }

        .register-wrapper{
            width:100%;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px;
        }

        .glass{
            width:100%;
            max-width:1000px;

            background:rgba(255,255,255,.06);
            backdrop-filter:blur(18px);

            border:1px solid rgba(255,255,255,.08);

            border-radius:32px;

            padding:60px;

            box-shadow:
                0 10px 40px rgba(0,0,0,.35);
        }

        .mi-title{
            color:white;
            font-size:72px;
            font-weight:800;
            line-height:.95;
            margin-bottom:14px;
        }

        .mi-subtitle{
            color:rgba(255,255,255,.65);
            font-size:18px;
        }

        .form-label{
            color:white;
            font-weight:600;
            margin-bottom:10px;
            display:block;
        }

        .form-control{
            width:100%;
            height:64px;

            border:none;
            outline:none;

            border-radius:18px;

            padding:0 22px;

            background:rgba(0,0,0,.25);

            border:1px solid rgba(255,255,255,.10);

            color:white;

            font-size:17px;
        }

        .form-control:focus{
            border:1px solid #00d4ff;
            box-shadow:0 0 0 4px rgba(0,212,255,.15);
        }

        .btn-watch{
            border:none;

            height:64px;

            padding:0 50px;

            border-radius:18px;

            font-weight:700;

            font-size:18px;

            background:linear-gradient(
                90deg,
                #00d4ff,
                #5b5fff
            );

            color:black;

            transition:.3s;
        }

        .btn-watch:hover{
            transform:translateY(-2px);
        }

        .btn-outline{
            height:64px;

            padding:0 40px;

            border-radius:18px;

            border:1px solid rgba(255,255,255,.45);

            color:white;

            text-decoration:none;

            display:flex;
            align-items:center;
            justify-content:center;

            font-weight:600;

            transition:.3s;
        }

        .btn-outline:hover{
            background:white;
            color:black;
        }

        .btn-group-custom{
            display:flex;
            gap:16px;
            flex-wrap:wrap;
            margin-top:20px;
        }

        .watch-img{
            width:130px;

            filter:
                drop-shadow(0 20px 40px rgba(0,0,0,.45));
        }

        @media(max-width:992px){

            .glass{
                padding:35px;
            }

            .mi-title{
                font-size:52px;
            }

            .watch-img{
                width:90px;
            }
        }

        @media(max-width:768px){

            body{
                overflow:auto;
            }

            .glass{
                padding:28px;
            }

            .mi-title{
                font-size:42px;
            }

            .btn-group-custom{
                flex-direction:column;
            }

            .btn-watch,
            .btn-outline{
                width:100%;
            }
        }
    </style>
</head>

<body>

<div class="register-wrapper">

    <div class="glass">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-4 mb-5">

            <div>
                <h1 class="mi-title">
                    Register <br>
                    Customer
                </h1>

                <p class="mi-subtitle">
                    Buat akun untuk login customer.
                </p>
            </div>

            <div>
                <img
                    src="{{ asset('images/watch-main.png') }}"
                    alt="watch"
                    class="watch-img"
                >
            </div>

        </div>

        @if (session('success'))
            <div class="alert alert-success mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger mb-4">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/register-customer') }}">

            @csrf

            <div class="mb-4">
                <label class="form-label">
                    Nama
                </label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ old('name') }}"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    name="password"
                    class="form-control"
                    required
                >
            </div>

            <div class="btn-group-custom">

                <button
                    type="submit"
                    class="btn-watch">
                    REGISTER
                </button>

                <a
                    href="{{ url('/login-customer') }}"
                    class="btn-outline">
                    Login
                </a>

                <a
                    href="/"
                    class="btn-outline">
                    Kembali
                </a>

            </div>

            <p
                style="
                    color:rgba(255,255,255,.55);
                    margin-top:24px;
                    font-size:14px;
                ">
                Setelah daftar, kamu bisa login sebagai customer.
            </p>

        </form>

    </div>

</div>

</body>
</html>
</main>
</body>
</html>


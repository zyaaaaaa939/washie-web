<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar — Washie</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Nunito:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Nunito', sans-serif; min-height: 100vh; background: linear-gradient(160deg, #ffffff 0%, #EDF4FF 40%, #dce8fc 100%); overflow-x: hidden; }
        h1, h2, .brand-font { font-family: 'Baloo 2', sans-serif; }

        .page {
            display: flex; align-items: center; justify-content: center;
            min-height: 100vh; padding: 32px;
            max-width: 1400px; margin: 0 auto;
        }

        .left {
            flex: 1; display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 20px; position: relative;
        }

        .left .headline {
            font-family: 'Baloo 2', sans-serif;
            font-size: 38px; font-weight: 800; color: #2C3E50;
            line-height: 1.2; text-align: center; margin-bottom: 8px;
        }
        .left .headline span { color: #7DA4FF; }
        .left .tagline { font-size: 14px; color: #6b7280; text-align: center; margin-bottom: 28px; max-width: 360px; line-height: 1.6; }

        .machine-area { position: relative; display: inline-block; }
        .machine-area img { height: 340px; object-fit: contain; filter: drop-shadow(0 20px 40px rgba(44,62,80,.1)); }

        .fbadge {
            position: absolute; display: flex; align-items: center; gap: 8px;
            background: rgba(255,255,255,.85); backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,.6); border-radius: 12px; padding: 8px 12px;
            box-shadow: 0 4px 14px rgba(0,0,0,.05);
            font-size: 11px; font-weight: 700; color: #2C3E50;
            animation: badgeFloat 3.5s ease-in-out infinite;
        }
        .fbadge .dot { width: 26px; height: 26px; border-radius: 8px; background: #EDF4FF; display: flex; align-items: center; justify-content: center; }
        .fbadge .dot svg { width: 13px; height: 13px; stroke: #7DA4FF; }
        .fbadge small { display: block; font-size: 8px; color: #7DA4FF; font-weight: 800; letter-spacing: .5px; margin-bottom: 1px; }
        .fbadge-1 { top: 5%; left: -10%; animation-delay: 0s; }
        .fbadge-2 { top: 40%; right: -12%; animation-delay: .8s; }
        .fbadge-3 { bottom: 5%; left: 0%; animation-delay: 1.6s; }

        @keyframes badgeFloat { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-6px); } }

        .circ { position: absolute; border-radius: 50%; border: 1.5px solid rgba(125,164,255,.12); pointer-events: none; }
        .circ-1 { width: 50px; height: 50px; top: 5%; right: 10%; }
        .circ-2 { width: 30px; height: 30px; bottom: 15%; right: 5%; }
        .circ-3 { width: 70px; height: 70px; bottom: 0%; left: -5%; border-color: rgba(125,164,255,.08); }

        .right { flex: 0; display: flex; align-items: center; justify-content: center; padding: 20px; }

        .card {
            width: 400px; background: #fff; border-radius: 36px;
            padding: 36px 32px 30px;
            box-shadow: 0 8px 32px rgba(44,62,80,.06), 0 2px 6px rgba(0,0,0,.02);
        }

        .card .logo { text-align: center; margin-bottom: 18px; margin-left: 45px; }
        .card .logo img { height: 48px; }
        .card h2 { font-size: 20px; font-weight: 800; color: #2C3E50; text-align: center; margin-bottom: 3px; }
        .card .sub { font-size: 12.5px; color: #8494a7; text-align: center; margin-bottom: 22px; font-weight: 500; }

        .field { margin-bottom: 14px; }
        .field label { display: block; font-size: 12px; font-weight: 700; color: #2C3E50; margin-bottom: 5px; }
        .field input {
            width: 100%; height: 50px; padding: 0 18px;
            border: 2px solid #EDF2FF; border-radius: 25px;
            font-size: 14px; font-family: 'Nunito', sans-serif; color: #2C3E50;
            background: #F8FBFF; transition: all .2s;
        }
        .field input:focus { outline: none; border-color: #7DA4FF; background: #fff; box-shadow: 0 0 0 4px rgba(125,164,255,.08); }
        .field input::placeholder { color: #b0bdd0; }
        .field .err { font-size: 11px; color: #e53e3e; margin-top: 4px; font-weight: 600; padding-left: 18px; }

        .btn-register {
            width: 100%; height: 54px; border: none; border-radius: 27px;
            background: linear-gradient(135deg, #7DA4FF 0%, #6B8FF0 100%);
            color: #fff; font-size: 16px; font-weight: 800;
            font-family: 'Baloo 2', sans-serif; cursor: pointer;
            transition: all .2s; letter-spacing: .3px; margin-top: 6px;
        }
        .btn-register:hover { transform: translateY(-2px); box-shadow: 0 10px 28px rgba(125,164,255,.3); }
        .btn-register:active { transform: translateY(0); }

        .foot { text-align: center; margin-top: 16px; font-size: 12px; color: #8494a7; font-weight: 600; }
        .foot a { color: #7DA4FF; font-weight: 700; text-decoration: none; }
        .foot a:hover { text-decoration: underline; }

        @media (max-width: 900px) {
            .page { flex-direction: column; padding: 24px 16px; gap: 24px; }
            .left { padding: 10px; }
            .left .headline { font-size: 22px; }
            .machine-area img { height: 180px; }
            .fbadge { display: none; }
            .right { padding: 0; width: 100%; }
            .card { width: 100%; max-width: 400px; padding: 28px 22px 24px; border-radius: 28px; }
        }
    </style>
</head>
<body>

<div class="page">

    {{-- LEFT --}}
    <div class="left">
        <div class="circ circ-1"></div>
        <div class="circ circ-2"></div>
        <div class="circ circ-3"></div>

        <h1 class="headline">Gabung Washie &<br><span>nikmati kemudahan</span> 🎉</h1>
        <p class="tagline">Daftar sekarang dan rasakan layanan laundry modern yang cepat, aman, dan nyaman.</p>

        <div class="machine-area">
            <img src="{{ asset('storage/mesincuci.png') }}" alt="Washie Laundry">

            <div class="fbadge fbadge-1">
                <div class="dot"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 5v14m-7-7h14"/></svg></div>
                <div><small>WASHIE</small>Gratis Ongkir</div>
            </div>
            <div class="fbadge fbadge-2">
                <div class="dot"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M5 13l4 4L19 7"/></svg></div>
                <div><small>WASHIE</small>Cucian Wangi</div>
            </div>
            <div class="fbadge fbadge-3">
                <div class="dot"><svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                <div><small>WASHIE</small>Selesai 1-2 Hari</div>
            </div>
        </div>

        <div style="display:flex; gap:24px; margin-top:28px; text-align:center;">
            <div>
                <p style="font-size:20px; font-weight:800; color:#2C3E50; margin:0;">2.000+</p>
                <p style="font-size:11px; color:#7a8ca0; margin:0;">Pelanggan Happy</p>
            </div>
            <div style="width:1px; background:#e0e7f0;"></div>
            <div>
                <p style="font-size:20px; font-weight:800; color:#2C3E50; margin:0;">98%</p>
                <p style="font-size:11px; color:#7a8ca0; margin:0;">Tepat Waktu</p>
            </div>
            <div style="width:1px; background:#e0e7f0;"></div>
            <div>
                <p style="font-size:20px; font-weight:800; color:#2C3E50; margin:0;">4.9/5</p>
                <p style="font-size:11px; color:#7a8ca0; margin:0;">Rating</p>
            </div>
        </div>
    </div>

    {{-- RIGHT --}}
    <div class="right">
        <div class="card">

            <div class="logo">
                <img src="{{ asset('storage/washi-name.png') }}" alt="Washie">
            </div>

            <h2>Daftar</h2>
            <p class="sub">Buat akun dan mulai pakai Washie</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="field">
                    <label for="name">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus placeholder="Nama kamu">
                    @error('name')<p class="err">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com">
                    @error('email')<p class="err">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter">
                    @error('password')<p class="err">{{ $message }}</p>@enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required placeholder="Ulangi password">
                    @error('password_confirmation')<p class="err">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn-register">Daftar Sekarang</button>
            </form>

            <p class="foot">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>

        </div>
    </div>

</div>

</body>
</html>

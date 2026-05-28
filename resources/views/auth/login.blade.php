<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Washie Login</title>

    <!-- Tailwind -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        :root{
            --sky:#7DA4FF;
            --sky-dark:#5A85F5;
            --navy:#2C3E50;
            --brown:#6F4E37;
            --white:#ffffff;
            --soft:#F5F8FF;
        }

        body{
            font-family:'Nunito',sans-serif;
            overflow-x:hidden;
        }

        .title-font{
            font-family:'Baloo 2',cursive;
        }

        .glass{
            background:rgba(255,255,255,.85);
            backdrop-filter:blur(14px);
        }

        .washie-shadow{
            box-shadow:
            0 25px 60px rgba(125,164,255,.20),
            0 10px 20px rgba(44,62,80,.05);
        }

        .input-style{
            background:#F7FAFF;
            border:2px solid transparent;
            transition:.25s;
        }

        .input-style:focus{
            border-color:var(--sky);
            box-shadow:0 0 0 5px rgba(125,164,255,.12);
            outline:none;
            background:white;
        }

        .btn-main{
            background:linear-gradient(135deg,var(--sky),var(--sky-dark));
            box-shadow:0 18px 35px rgba(125,164,255,.35);
            transition:.3s;
        }

        .btn-main:hover{
            transform:translateY(-3px);
            box-shadow:0 22px 40px rgba(125,164,255,.45);
        }

        .bubble{
            position:absolute;
            border-radius:9999px;
            background:rgba(125,164,255,.18);
            filter:blur(20px);
        }
    </style>
</head>

<body class="min-h-screen bg-[#F8FAFF] relative flex items-center justify-center px-4 py-10">

    <!-- Background Bubble -->
    <div class="bubble w-72 h-72 -top-20 -left-20"></div>
    <div class="bubble w-80 h-80 bottom-0 right-0"></div>

    <!-- Main -->
    <div class="w-full max-w-5xl grid lg:grid-cols-2 rounded-[40px] overflow-hidden washie-shadow glass relative z-10">

        <!-- LEFT -->
        <div class="hidden lg:flex flex-col justify-center px-14 py-16 relative overflow-hidden"
             style="background:linear-gradient(180deg,#7DA4FF 0%,#5A85F5 100%)">

            <div class="absolute top-0 right-0 w-60 h-60 bg-white/10 rounded-full -translate-y-20 translate-x-20"></div>

            <div class="absolute bottom-0 left-0 w-52 h-52 bg-white/10 rounded-full translate-y-20 -translate-x-20"></div>

            <div class="relative z-10">

                <div class="w-24 h-24 bg-white rounded-[28px] flex items-center justify-center mb-8 shadow-xl">

                    <img src="{{ asset('storage/washi-name.png') }}"
                         alt="Washie"
                         class="h-12 object-contain">

                </div>

                <h1 class="title-font text-6xl font-extrabold text-white leading-none">
                    Washie
                </h1>

                <p class="mt-6 text-white/90 text-lg leading-relaxed max-w-md font-semibold">
                    Laundry digital modern dengan pengalaman cepat,
                    bersih, dan nyaman untuk pelanggan.
                </p>

                <div class="mt-10 space-y-4">

                    <div class="flex items-center gap-3 text-white font-bold">
                        <div class="w-3 h-3 rounded-full bg-white"></div>
                        Tracking status laundry realtime
                    </div>

                    <div class="flex items-center gap-3 text-white font-bold">
                        <div class="w-3 h-3 rounded-full bg-white"></div>
                        Invoice digital otomatis
                    </div>

                    <div class="flex items-center gap-3 text-white font-bold">
                        <div class="w-3 h-3 rounded-full bg-white"></div>
                        Mudah dan cepat digunakan
                    </div>

                </div>

            </div>

        </div>

        <!-- RIGHT -->
        <div class="bg-white px-8 sm:px-12 py-12 flex flex-col justify-center">

            <!-- mobile logo -->
            <div class="lg:hidden flex flex-col items-center text-center mb-8">

                <div class="w-24 h-24 rounded-[28px] flex items-center justify-center mb-5"
                     style="background:linear-gradient(145deg,#7DA4FF 0%,#5A85F5 100%);
                            box-shadow:0 20px 40px rgba(125,164,255,.35)">

                    <img src="{{ asset('storage/washi-name.png') }}"
                         alt="Washie"
                         class="h-12 object-contain">

                </div>

            </div>

            <!-- text -->
            <div class="mb-8">

                <h2 class="title-font text-5xl font-extrabold leading-none"
                    style="color:var(--navy)">
                    Welcome Back
                </h2>

                <p class="mt-3 text-base font-semibold leading-relaxed"
                   style="color:rgba(44,62,80,.65)">
                    Login untuk melanjutkan pengalaman laundry digital terbaik bersama Washie.
                </p>

            </div>

            <!-- form -->
            <form method="POST" action="{{ route('login') }}" class="space-y-5">

                @csrf

                <!-- email -->
                <div>

                    <label class="block mb-2 text-sm font-extrabold"
                           style="color:var(--navy)">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email"
                           class="w-full px-4 py-4 rounded-2xl input-style text-[15px] font-semibold"
                           style="color:var(--navy)"
                           required
                           autofocus>

                    @error('email')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror

                </div>

                <!-- password -->
                <div>

                    <label class="block mb-2 text-sm font-extrabold"
                           style="color:var(--navy)">
                        Password
                    </label>

                    <input type="password"
                           name="password"
                           placeholder="Masukkan password"
                           class="w-full px-4 py-4 rounded-2xl input-style text-[15px] font-semibold"
                           style="color:var(--navy)"
                           required>

                    @error('password')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror

                </div>

                <!-- remember -->
                <div class="flex items-center justify-between pt-1">

                    <label class="flex items-center gap-2 cursor-pointer">

                        <input type="checkbox"
                               name="remember"
                               class="accent-[#7DA4FF] w-4 h-4">

                        <span class="text-sm font-bold"
                              style="color:rgba(44,62,80,.7)">
                            Remember me
                        </span>

                    </label>

                </div>

                <!-- button -->
                <button type="submit"
                        class="w-full py-4 rounded-2xl text-white text-base font-extrabold btn-main mt-2">

                    Login Sekarang

                </button>

            </form>

        </div>

    </div>

</body>
</html>
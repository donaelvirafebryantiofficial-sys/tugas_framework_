<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — HMIT Kas Himpunan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .bg-pattern {
            background-color: #1E104E;
            background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.05) 0%, transparent 50%),
                              radial-gradient(circle at 80% 20%, rgba(255,255,255,0.07) 0%, transparent 40%),
                              radial-gradient(circle at 60% 80%, rgba(255,255,255,0.04) 0%, transparent 40%);
        }
        .input-focus:focus {
            border-color: #1E104E;
            box-shadow: 0 0 0 3px rgba(30,16,78,0.15);
            outline: none;
        }
        .btn-primary {
            background: linear-gradient(135deg, #1E104E 0%, #2d1a6e 100%);
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #2d1a6e 0%, #3d2490 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(30,16,78,0.4);
        }
        .btn-primary:active { transform: translateY(0); }
        .card-shadow { box-shadow: 0 25px 60px rgba(30,16,78,0.2), 0 8px 20px rgba(0,0,0,0.1); }
        .logo-ring {
            background: rgba(255,255,255,0.12);
            border: 2px solid rgba(255,255,255,0.25);
            backdrop-filter: blur(10px);
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .float-anim { animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4" style="background: linear-gradient(135deg, #f0f0f8 0%, #e8e4f5 50%, #f0f0f8 100%);">

    {{-- Decorative blobs --}}
    <div class="fixed top-0 left-0 w-72 h-72 rounded-full opacity-10 pointer-events-none" style="background:#1E104E; filter:blur(80px); transform:translate(-30%,-30%);"></div>
    <div class="fixed bottom-0 right-0 w-96 h-96 rounded-full opacity-10 pointer-events-none" style="background:#1E104E; filter:blur(100px); transform:translate(30%,30%);"></div>

    <div class="w-full max-w-md relative z-10">

        {{-- Card --}}
        <div class="bg-white rounded-3xl overflow-hidden card-shadow">

            {{-- Header --}}
            <div class="bg-pattern px-8 pt-10 pb-8 text-center relative overflow-hidden">
                {{-- Decorative circles --}}
                <div class="absolute top-0 right-0 w-32 h-32 rounded-full opacity-10" style="background:white; transform:translate(30%,-30%);"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 rounded-full opacity-10" style="background:white; transform:translate(-30%,30%);"></div>

                {{-- Logo HMIT --}}
                <div class="float-anim mx-auto mb-5 w-28 h-28 rounded-full logo-ring flex items-center justify-center relative z-10 overflow-hidden">
                    <img src="/images/logo-hmit.jpg"
                         alt="Logo HMIT"
                         class="w-full h-full object-cover rounded-full">
                </div>

                <h1 class="text-2xl font-black text-white tracking-wide">HMIT</h1>
                <p class="text-white/80 font-semibold text-sm mt-0.5">Himpunan Mahasiswa Informatika</p>
                <div class="mt-3 inline-flex items-center gap-2 bg-white/10 rounded-full px-4 py-1.5">
                    <svg class="w-3.5 h-3.5 text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-white/90 text-xs font-medium">Sistem Pembayaran Uang Kas</span>
                </div>
            </div>

            {{-- Form --}}
            <div class="px-8 py-8">

                {{-- Alert session error --}}
                @if (session('error'))
                    <div class="mb-5 flex items-start gap-3 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        <svg class="mt-0.5 w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    {{-- NIM --}}
                    <div class="mb-5">
                        <label for="nim" class="block text-sm font-semibold mb-1.5" style="color:#1E104E;">
                            NIM <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                                <svg class="w-4 h-4" style="color:#1E104E; opacity:0.5;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                                </svg>
                            </span>
                            <input type="text" id="nim" name="nim"
                                value="{{ old('nim') }}"
                                placeholder="Masukkan NIM kamu"
                                autocomplete="username" autofocus
                                class="input-focus w-full pl-10 pr-4 py-3 rounded-xl border text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 {{ $errors->has('nim') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50 hover:border-gray-300' }}"
                            >
                        </div>
                        @error('nim')
                            <p class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div class="mb-5">
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm font-semibold" style="color:#1E104E;">
                                Password <span class="text-red-500">*</span>
                            </label>
                            <a href="{{ route('password.request') }}" class="text-xs font-semibold hover:underline" style="color:#1E104E;">
                                Lupa Password?
                            </a>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                                <svg class="w-4 h-4" style="color:#1E104E; opacity:0.5;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                                </svg>
                            </span>
                            <input type="password" id="password" name="password"
                                placeholder="Masukkan password kamu"
                                autocomplete="current-password"
                                class="input-focus w-full pl-10 pr-11 py-3 rounded-xl border text-sm text-gray-800 placeholder-gray-400 transition-all duration-200 {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50 hover:border-gray-300' }}"
                            >
                            <button type="button" id="togglePassword"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-gray-400 hover:text-gray-600 transition-colors">
                                <svg id="eyeIcon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/></svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    {{-- Remember Me --}}
                    <div class="mb-6 flex items-center gap-2.5">
                        <input type="checkbox" id="remember" name="remember"
                            {{ old('remember') ? 'checked' : '' }}
                            class="w-4 h-4 rounded cursor-pointer"
                            style="accent-color: #1E104E;">
                        <label for="remember" class="text-sm text-gray-500 cursor-pointer select-none">
                            Ingat saya di perangkat ini
                        </label>
                    </div>

                    {{-- Tombol Login --}}
                    <button type="submit" class="btn-primary w-full py-3 px-4 rounded-xl text-white text-sm font-bold tracking-wide shadow-lg">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l3 3m0 0l-3 3m3-3H2.25"/>
                            </svg>
                            Masuk ke Sistem
                        </span>
                    </button>
                </form>
            </div>

            {{-- Footer Card --}}
            <div class="px-8 pb-7 text-center border-t border-gray-100 pt-5">
                <p class="text-xs text-gray-400">
                    Belum punya akun?
                    <a href="{{ route('register.info') }}"
                       class="font-semibold hover:underline transition-colors"
                       style="color:#1E104E;">
                        Klik di sini untuk info daftar
                    </a>
                </p>
            </div>
        </div>

        <p class="mt-5 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} HMIT — Himpunan Mahasiswa Informatika
        </p>
    </div>

    <script>
        const toggleBtn   = document.getElementById('togglePassword');
        const passInput   = document.getElementById('password');
        const eyeIcon     = document.getElementById('eyeIcon');
        const eyeOpen  = `<path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>`;
        const eyeClosed = `<path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>`;
        toggleBtn.addEventListener('click', () => {
            const show = passInput.type === 'password';
            passInput.type = show ? 'text' : 'password';
            eyeIcon.innerHTML = show ? eyeClosed : eyeOpen;
        });
    </script>
</body>
</html>

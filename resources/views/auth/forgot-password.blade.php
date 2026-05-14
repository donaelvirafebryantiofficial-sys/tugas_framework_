<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password — HMIT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .bg-pattern {
            background-color: #1E104E;
            background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.05) 0%, transparent 50%),
                              radial-gradient(circle at 80% 20%, rgba(255,255,255,0.07) 0%, transparent 40%);
        }
        .card-shadow { box-shadow: 0 25px 60px rgba(30,16,78,0.2), 0 8px 20px rgba(0,0,0,0.1); }
        .btn-primary {
            background: linear-gradient(135deg, #1E104E 0%, #2d1a6e 100%);
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #2d1a6e 0%, #3d2490 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(30,16,78,0.4);
        }
        .input-focus:focus {
            border-color: #1E104E;
            box-shadow: 0 0 0 3px rgba(30,16,78,0.15);
            outline: none;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        .float-anim { animation: float 3s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4"
      style="background: linear-gradient(135deg, #f0f0f8 0%, #e8e4f5 50%, #f0f0f8 100%);">

    {{-- Decorative blobs --}}
    <div class="fixed top-0 left-0 w-72 h-72 rounded-full opacity-10 pointer-events-none"
         style="background:#1E104E; filter:blur(80px); transform:translate(-30%,-30%);"></div>
    <div class="fixed bottom-0 right-0 w-96 h-96 rounded-full opacity-10 pointer-events-none"
         style="background:#1E104E; filter:blur(100px); transform:translate(30%,30%);"></div>

    <div class="w-full max-w-md relative z-10">
        <div class="bg-white rounded-3xl overflow-hidden card-shadow">

            {{-- Header --}}
            <div class="bg-pattern px-8 pt-10 pb-8 text-center relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 rounded-full opacity-10"
                     style="background:white; transform:translate(30%,-30%);"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 rounded-full opacity-10"
                     style="background:white; transform:translate(-30%,30%);"></div>

                {{-- Logo --}}
                <div class="float-anim mx-auto mb-5 w-20 h-20 rounded-full flex items-center justify-center relative z-10 overflow-hidden"
                     style="background:rgba(255,255,255,0.12); border:2px solid rgba(255,255,255,0.25);">
                    <img src="{{ asset('images/logo-hmit.png') }}" alt="Logo HMIT"
                         class="w-16 h-16 object-contain"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="hidden w-full h-full items-center justify-center">
                        <svg class="w-9 h-9 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                    </div>
                </div>

                <h1 class="text-xl font-black text-white tracking-wide">Lupa Password?</h1>
                <p class="text-white/70 text-sm mt-1">Kami bantu reset password kamu</p>
            </div>

            {{-- Body --}}
            <div class="px-8 py-8">

                {{-- Info box --}}
                <div class="mb-6 rounded-2xl p-4 flex gap-3" style="background:rgba(30,16,78,0.06);">
                    <div class="shrink-0 w-9 h-9 rounded-xl flex items-center justify-center" style="background:#1E104E;">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold" style="color:#1E104E;">Cara Reset Password</p>
                        <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">
                            Masukkan NIM kamu di bawah, lalu hubungi bendahara HMIT untuk konfirmasi dan reset password.
                        </p>
                    </div>
                </div>

                {{-- Alert success --}}
                @if (session('status'))
                    <div class="mb-5 flex items-start gap-3 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
                        <svg class="mt-0.5 w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                        </svg>
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Form NIM --}}
                <form method="POST" action="{{ route('password.request.submit') }}">
                    @csrf
                    <div class="mb-5">
                        <label for="nim" class="block text-sm font-semibold mb-1.5" style="color:#1E104E;">
                            NIM Kamu <span class="text-red-500">*</span>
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
                                autofocus
                                class="input-focus w-full pl-10 pr-4 py-3 rounded-xl border text-sm text-gray-800 placeholder-gray-400 transition-all duration-200
                                    {{ $errors->has('nim') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50 hover:border-gray-300' }}">
                        </div>
                        @error('nim')
                            <p class="mt-1.5 flex items-center gap-1 text-xs text-red-600">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full py-3 px-4 rounded-xl text-white text-sm font-bold tracking-wide shadow-lg">
                        <span class="flex items-center justify-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/>
                            </svg>
                            Kirim Permintaan Reset
                        </span>
                    </button>
                </form>

                {{-- Info kontak tanpa nomor --}}
                <div class="mt-6 rounded-2xl p-4" style="background:rgba(30,16,78,0.05); border:1px solid rgba(30,16,78,0.12);">
                    <div class="flex items-start gap-3">
                        <div class="shrink-0 w-9 h-9 rounded-xl flex items-center justify-center mt-0.5" style="background:#1E104E;">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold" style="color:#1E104E;">Hubungi Bendahara HMIT</p>
                            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                Setelah mengirim permintaan, temui atau hubungi bendahara HMIT secara langsung dengan menyebutkan <strong>NIM kamu</strong> untuk proses reset password.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Footer --}}
            <div class="px-8 pb-7 pt-2 text-center border-t border-gray-100">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold hover:underline transition-colors" style="color:#1E104E;">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    Kembali ke halaman login
                </a>
            </div>
        </div>

        <p class="mt-5 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} HMIT — Himpunan Mahasiswa Informatika
        </p>
    </div>
</body>
</html>

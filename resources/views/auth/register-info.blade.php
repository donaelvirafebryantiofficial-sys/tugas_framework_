<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — HMIT</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .bg-pattern {
            background-color: #1E104E;
            background-image: radial-gradient(circle at 20% 50%, rgba(255,255,255,0.05) 0%, transparent 50%),
                              radial-gradient(circle at 80% 20%, rgba(255,255,255,0.07) 0%, transparent 40%);
        }
        .card-shadow { box-shadow: 0 25px 60px rgba(30,16,78,0.2), 0 8px 20px rgba(0,0,0,0.1); }
        .step-circle {
            width: 2rem; height: 2rem;
            background: linear-gradient(135deg, #1E104E, #2d1a6e);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 0.75rem; font-weight: 700;
            flex-shrink: 0;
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

                <div class="float-anim mx-auto mb-5 w-20 h-20 rounded-full flex items-center justify-center relative z-10 overflow-hidden"
                     style="background:rgba(255,255,255,0.12); border:2px solid rgba(255,255,255,0.25);">
                    <img src="{{ asset('images/logo-hmit.png') }}" alt="Logo HMIT"
                         class="w-16 h-16 object-contain"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                    <div class="hidden w-full h-full items-center justify-center">
                        <svg class="w-9 h-9 text-white/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                        </svg>
                    </div>
                </div>

                <h1 class="text-xl font-black text-white tracking-wide">Belum Punya Akun?</h1>
                <p class="text-white/70 text-sm mt-1">Ikuti langkah berikut untuk mendaftar</p>
            </div>

            {{-- Body --}}
            <div class="px-8 py-8">

                {{-- Langkah-langkah --}}
                <p class="text-sm font-bold mb-4" style="color:#1E104E;">Cara Mendapatkan Akun:</p>

                <div class="flex flex-col gap-4 mb-7">
                    <div class="flex items-start gap-3">
                        <div class="step-circle">1</div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Siapkan data diri</p>
                            <p class="text-xs text-gray-500 mt-0.5">NIM, nama lengkap, dan nomor HP aktif kamu.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="step-circle">2</div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Hubungi Bendahara HMIT</p>
                            <p class="text-xs text-gray-500 mt-0.5">Kirim data kamu via WhatsApp ke bendahara untuk dibuatkan akun.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="step-circle">3</div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Terima NIM & Password</p>
                            <p class="text-xs text-gray-500 mt-0.5">Bendahara akan mengirimkan NIM dan password awal untuk login.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="step-circle">4</div>
                        <div>
                            <p class="text-sm font-semibold text-gray-800">Login & Ganti Password</p>
                            <p class="text-xs text-gray-500 mt-0.5">Masuk ke sistem dan segera ganti password kamu.</p>
                        </div>
                    </div>
                </div>

                {{-- Kontak Bendahara --}}
                <div class="rounded-2xl p-4 mb-6" style="background:rgba(30,16,78,0.05); border:1px solid rgba(30,16,78,0.1);">
                    <p class="text-xs font-bold mb-3 text-center" style="color:#1E104E;">Kontak Bendahara HMIT</p>
                    <div class="flex flex-col gap-2.5">
                        <a href="https://wa.me/6281234567890" target="_blank"
                           class="flex items-center gap-3 rounded-xl px-4 py-3 bg-green-50 border border-green-200 hover:bg-green-100 transition-all hover:shadow-sm">
                            <div class="w-9 h-9 rounded-xl bg-green-500 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-green-700">WhatsApp Bendahara</p>
                                <p class="text-xs text-green-600">+62 812-3456-7890</p>
                            </div>
                            <svg class="w-4 h-4 text-green-400 ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>

                        <div class="flex items-center gap-3 rounded-xl px-4 py-3 bg-blue-50 border border-blue-200">
                            <div class="w-9 h-9 rounded-xl bg-blue-500 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-blue-700">Email Bendahara</p>
                                <p class="text-xs text-blue-600">bendahara@hmit.ac.id</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tombol kembali --}}
                <a href="{{ route('login') }}"
                   class="flex items-center justify-center gap-2 w-full py-3 px-4 rounded-xl text-white text-sm font-bold tracking-wide shadow-lg transition-all duration-200 hover:shadow-xl"
                   style="background: linear-gradient(135deg, #1E104E 0%, #2d1a6e 100%);"
                   onmouseover="this.style.background='linear-gradient(135deg, #2d1a6e 0%, #3d2490 100%)'"
                   onmouseout="this.style.background='linear-gradient(135deg, #1E104E 0%, #2d1a6e 100%)'">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    Kembali ke Login
                </a>
            </div>
        </div>

        <p class="mt-5 text-center text-xs text-gray-400">
            &copy; {{ date('Y') }} HMIT — Himpunan Mahasiswa Informatika
        </p>
    </div>
</body>
</html>

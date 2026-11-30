<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR — Daftar Interior Designer</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#B5733A',
                        'primary-dark': '#8A5229',
                        secondary: '#E3DCD6',
                        lightbg: '#F8F6F4',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Poppins"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    @include('partials.typography')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes kenBurns {
            0% { transform: scale(1) translate3d(0, 0, 0); }
            100% { transform: scale(1.08) translate3d(-1.2%, -0.8%, 0); }
        }
        @keyframes fadeUp {
            0% { opacity: 0; transform: translateY(14px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .ken-burns-slide {
            animation: kenBurns 18s ease-in-out infinite alternate;
        }
        .animate-fade-up {
            animation: fadeUp 0.55s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .terms-container {
            max-height: 360px;
            overflow-y: auto;
            padding: 20px;
            background: #FAF8F6;
            border: 1px solid #E5E7EB;
            border-radius: 12px;
            font-size: 0.8125rem;
            line-height: 1.65;
            color: #374151;
        }
        .terms-container::-webkit-scrollbar { width: 6px; }
        .terms-container::-webkit-scrollbar-track { background: #F1F1F1; border-radius: 10px; }
        .terms-container::-webkit-scrollbar-thumb { background: #B5733A; border-radius: 10px; }
    </style>
</head>
<body class="min-h-screen bg-[#F8F6F4] text-gray-800 antialiased relative flex items-center justify-center p-4 sm:p-6 lg:p-8 overflow-x-hidden">

    <!-- Soft Bright Interior Background -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=1600&auto=format&fit=crop"
             alt="Latar Studio Desain DECOR"
             class="ken-burns-slide absolute inset-0 w-full h-full object-cover opacity-55">
        <div class="absolute inset-0 bg-gradient-to-br from-[#F8F6F4]/85 via-[#F8F6F4]/72 to-[#EFE7DE]/82 backdrop-blur-md"></div>
    </div>

    <!-- EDITORIAL LIGHT SPLIT-CARD (FORM KIRI, FOTO KANAN) -->
    <div class="relative z-10 w-full max-w-5xl bg-white rounded-3xl p-3 sm:p-4 shadow-[0_20px_60px_rgba(44,24,16,0.08)] border border-[#EAE2DA] grid grid-cols-1 lg:grid-cols-12 gap-4 animate-fade-up">

        <!-- LEFT SIDE: 3-STEP DESIGNER FORM -->
        <main class="lg:col-span-7 p-4 sm:p-7 lg:p-8 flex flex-col justify-between gap-5">
            <!-- Top Bar: Brand + Back to Role Selection -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-primary text-white flex items-center justify-center shadow-sm shadow-primary/25">
                        <i class="fa-solid fa-couch text-xs"></i>
                    </div>
                    <span class="font-heading text-base font-bold tracking-[0.2em] text-gray-900 leading-none">DECOR</span>
                </a>
                <a href="{{ route('role.selection') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-gray-500 hover:text-primary transition-colors">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>Ganti Peran</span>
                </a>
            </div>

            <!-- Form Body -->
            <div class="space-y-5">
                <div class="space-y-1">
                    <p class="text-[10px] font-bold text-primary uppercase tracking-widest">Registrasi Desainer</p>
                    <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Daftar Interior Designer</h1>
                    <p class="text-xs text-gray-500">Lengkapi 3 langkah singkat berikut untuk mulai menampilkan karyamu di DECOR.</p>
                </div>

                <!-- 3-Step Indicator -->
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="nextStep(1)" id="step-pill-1" class="step-pill flex items-center gap-2 p-2.5 rounded-xl border border-primary/30 bg-primary/5 text-left transition-all cursor-pointer">
                        <span id="step-num-1" class="w-6 h-6 rounded-full bg-primary text-white text-[11px] font-bold flex items-center justify-center shrink-0">1</span>
                        <span class="text-[11px] font-bold text-gray-900 truncate">Akun &amp; Studio</span>
                    </button>
                    <button type="button" onclick="nextStep(2)" id="step-pill-2" class="step-pill flex items-center gap-2 p-2.5 rounded-xl border border-gray-200/80 bg-[#FAF8F6] text-left transition-all cursor-pointer">
                        <span id="step-num-2" class="w-6 h-6 rounded-full bg-gray-200 text-gray-500 text-[11px] font-bold flex items-center justify-center shrink-0">2</span>
                        <span class="text-[11px] font-semibold text-gray-500 truncate">Profil &amp; Keahlian</span>
                    </button>
                    <button type="button" onclick="nextStep(3)" id="step-pill-3" class="step-pill flex items-center gap-2 p-2.5 rounded-xl border border-gray-200/80 bg-[#FAF8F6] text-left transition-all cursor-pointer">
                        <span id="step-num-3" class="w-6 h-6 rounded-full bg-gray-200 text-gray-500 text-[11px] font-bold flex items-center justify-center shrink-0">3</span>
                        <span class="text-[11px] font-semibold text-gray-500 truncate">Portofolio &amp; Selesai</span>
                    </button>
                </div>

                @if ($errors->any())
                    <div class="p-3.5 bg-red-50 border border-red-200 text-red-700 text-xs font-medium rounded-xl space-y-1">
                        @foreach ($errors->all() as $error)
                            <div class="flex items-center gap-2">
                                <i class="fa-solid fa-circle-exclamation shrink-0"></i>
                                <span>{{ $error }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST" novalidate>
                    @csrf
                    <input type="hidden" name="role" value="designer">

                    <!-- STEP 1: AKUN & STUDIO -->
                    <div id="section-1" class="space-y-4">
                        <div class="space-y-1.5">
                            <label for="username" class="block text-xs font-semibold text-gray-700">Nama Studio / Username</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fa-solid fa-at text-xs"></i>
                                </span>
                                <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="cth: Vane Interior Studio"
                                    class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                            </div>
                            @error('username')
                                <span class="text-red-500 text-[11px] font-medium block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="email" class="block text-xs font-semibold text-gray-700">Email Profesional</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fa-regular fa-envelope text-xs"></i>
                                </span>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="design@studio.com"
                                    class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                            </div>
                            @error('email')
                                <span class="text-red-500 text-[11px] font-medium block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="space-y-1.5">
                                <label for="passInput" class="block text-xs font-semibold text-gray-700">Password</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-lock text-xs"></i>
                                    </span>
                                    <input type="password" name="password" id="passInput" placeholder="Min. 8 karakter"
                                        class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-10 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                    <button type="button" onclick="togglePass('passInput', 'eyeIcon')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-primary transition-colors cursor-pointer">
                                        <i id="eyeIcon" class="fa-solid fa-eye-slash text-xs"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="text-red-500 text-[11px] font-medium block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="space-y-1.5">
                                <label for="passConfirmInput" class="block text-xs font-semibold text-gray-700">Konfirmasi Password</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-lock text-xs"></i>
                                    </span>
                                    <input type="password" name="password_confirmation" id="passConfirmInput" placeholder="Ulangi password"
                                        class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-10 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                    <button type="button" onclick="togglePass('passConfirmInput', 'eyeConfirmIcon')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-primary transition-colors cursor-pointer">
                                        <i id="eyeConfirmIcon" class="fa-solid fa-eye-slash text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="pt-1">
                            <button type="button" onclick="nextStep(2)" class="w-full h-11 bg-primary hover:bg-primary-dark text-white font-semibold text-xs rounded-xl transition-all flex justify-center items-center gap-2 shadow-md shadow-primary/20 cursor-pointer">
                                <span>Lanjut ke Profil Profesional</span>
                                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2: PROFIL & KEAHLIAN -->
                    <div id="section-2" class="hidden space-y-4">
                        <div class="space-y-1.5">
                            <label for="name" class="block text-xs font-semibold text-gray-700">Nama Lengkap Desainer</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fa-regular fa-user text-xs"></i>
                                </span>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama lengkap sesuai identitas"
                                    class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                            </div>
                            @error('name')
                                <span class="text-red-500 text-[11px] font-medium block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="space-y-1.5">
                                <label for="phone_number" class="block text-xs font-semibold text-gray-700">Nomor Telepon / WA</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-phone text-xs"></i>
                                    </span>
                                    <input type="text" id="phone_number" name="phone_number" value="{{ old('phone_number') }}" placeholder="0812xxxxxxxx"
                                        class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label for="experience_years" class="block text-xs font-semibold text-gray-700">Pengalaman (Tahun)</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-briefcase text-xs"></i>
                                    </span>
                                    <input type="number" id="experience_years" name="experience_years" value="{{ old('experience_years') }}" placeholder="cth: 5"
                                        class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                </div>
                                @error('experience_years')
                                    <span class="text-red-500 text-[11px] font-medium block">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="specialty" class="block text-xs font-semibold text-gray-700">Spesialisasi Desain</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fa-solid fa-compass-drafting text-xs"></i>
                                </span>
                                <input type="text" id="specialty" name="specialty" value="{{ old('specialty') }}" placeholder="cth: Modern Minimalist, Japandi, Komersial"
                                    class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                            </div>
                            @error('specialty')
                                <span class="text-red-500 text-[11px] font-medium block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex items-center gap-3 pt-1">
                            <button type="button" onclick="nextStep(1)" class="w-1/3 h-11 border border-gray-200 hover:bg-gray-50 text-gray-600 font-semibold text-xs rounded-xl transition-all inline-flex items-center justify-center gap-1.5 cursor-pointer">
                                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                                <span>Kembali</span>
                            </button>
                            <button type="button" onclick="nextStep(3)" class="w-2/3 h-11 bg-primary hover:bg-primary-dark text-white font-semibold text-xs rounded-xl transition-all inline-flex items-center justify-center gap-2 shadow-md shadow-primary/20 cursor-pointer">
                                <span>Lanjut ke Portofolio</span>
                                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 3: PORTOFOLIO & ALAMAT STUDIO -->
                    <div id="section-3" class="hidden space-y-3.5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="space-y-1.5">
                                <label for="address" class="block text-xs font-semibold text-gray-700">Alamat Studio / Kantor</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-location-dot text-xs"></i>
                                    </span>
                                    <input type="text" id="address" name="address" value="{{ old('address') }}" placeholder="Jalan, Kota, Provinsi"
                                        class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label for="portfolio_link" class="block text-xs font-semibold text-gray-700">Tautan Portofolio (Opsional)</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-link text-xs"></i>
                                    </span>
                                    <input type="url" id="portfolio_link" name="portfolio_link" value="{{ old('portfolio_link') }}" placeholder="https://behance.net/username"
                                        class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-primary placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="bio" class="block text-xs font-semibold text-gray-700">Bio Singkat</label>
                            <textarea id="bio" name="bio" rows="2" placeholder="Ceritakan singkat gaya dan pendekatan desain Anda..."
                                class="w-full bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl p-3 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all resize-none">{{ old('bio') }}</textarea>
                            @error('bio')
                                <span class="text-red-500 text-[11px] font-medium block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex items-start gap-2.5 p-3 rounded-xl bg-[#FAF8F6] border border-gray-200/70">
                            <input type="checkbox" id="terms-checkbox" disabled class="mt-0.5 w-4 h-4 accent-[#B5733A] border-gray-300 rounded focus:ring-primary cursor-not-allowed shrink-0">
                            <label for="terms-checkbox" class="text-[11px] text-gray-600 leading-relaxed">
                                Saya telah membaca dan menyetujui
                                <button type="button" onclick="openTerms()" class="font-semibold text-primary hover:underline cursor-pointer">Syarat &amp; Ketentuan Designer</button>
                                yang berlaku di platform DECOR.
                            </label>
                        </div>

                        <div class="flex items-center gap-3 pt-1">
                            <button type="button" onclick="nextStep(2)" class="w-1/3 h-11 border border-gray-200 hover:bg-gray-50 text-gray-600 font-semibold text-xs rounded-xl transition-all inline-flex items-center justify-center gap-1.5 cursor-pointer">
                                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                                <span>Kembali</span>
                            </button>
                            <button type="submit" id="submit-reg" disabled class="w-2/3 h-11 bg-primary hover:bg-primary-dark text-white font-semibold text-xs rounded-xl transition-all inline-flex items-center justify-center gap-2 shadow-md shadow-primary/20 opacity-50 cursor-not-allowed">
                                <span>Daftar Sekarang</span>
                                <i class="fa-solid fa-check text-[11px]"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Footer Links -->
            <div class="pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-500">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-gray-400 hover:text-primary transition-colors font-medium">
                    <i class="fa-solid fa-arrow-left text-[10px]"></i>
                    <span>Beranda</span>
                </a>
                <p>
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline ml-1">Masuk di sini</a>
                </p>
            </div>
        </main>

        <!-- RIGHT SIDE: DESIGNER EDITORIAL SLIDESHOW CARD -->
        <aside class="hidden lg:flex lg:col-span-5 relative rounded-2xl overflow-hidden min-h-[540px] flex-col justify-between p-7 text-white bg-[#2C1810]">
            <div id="registerCardSlideshow" class="absolute inset-0 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=1400&auto=format&fit=crop"
                     alt="Studio Desain Interior DECOR"
                     class="reg-slide ken-burns-slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000">
                <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?q=80&w=1400&auto=format&fit=crop"
                     alt="Arsitektur Interior DECOR"
                     class="reg-slide ken-burns-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
                <img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?q=80&w=1400&auto=format&fit=crop"
                     alt="Konsep Ruang DECOR"
                     class="reg-slide ken-burns-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#1A110B]/90 via-[#1A110B]/25 to-[#1A110B]/15"></div>

            <!-- Top Pill -->
            <div class="relative z-10 flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 backdrop-blur-sm text-gray-900 text-[11px] font-bold shadow-sm">
                    <i class="fa-solid fa-pen-ruler text-primary text-[10px]"></i>
                    <span>Interior Designer</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/30 backdrop-blur-sm text-white/90 text-[10px] font-medium">
                    <span>3 Langkah</span>
                </span>
            </div>

            <!-- Bottom Copy -->
            <div class="relative z-10 space-y-4">
                <div class="space-y-1.5">
                    <h2 class="text-2xl font-bold leading-snug tracking-tight text-white">
                        Satu ruang untuk portofolio, klien, dan produksi.
                    </h2>
                    <p class="text-xs text-white/80 leading-relaxed">
                        Pajang portofolio 360°, terima konsultasi klien, lalu produksi furnitur custom bareng workshop mitra.
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                    <div class="flex flex-wrap gap-1.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/15 backdrop-blur-md border border-white/15 text-[10px] font-medium text-white">
                            <i class="fa-solid fa-vr-cardboard text-amber-300 text-[9px]"></i> Portofolio 360°
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/15 backdrop-blur-md border border-white/15 text-[10px] font-medium text-white">
                            <i class="fa-solid fa-industry text-amber-300 text-[9px]"></i> Mitra Produksi
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="reg-dot w-4 h-1.5 rounded-full bg-amber-300 transition-all"></span>
                        <span class="reg-dot w-1.5 h-1.5 rounded-full bg-white/40 transition-all"></span>
                        <span class="reg-dot w-1.5 h-1.5 rounded-full bg-white/40 transition-all"></span>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <!-- Terms Modal (Designer) -->
    <div id="terms-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 backdrop-blur-sm">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl space-y-5">
                <div class="flex justify-between items-center border-b border-gray-100 pb-4">
                    <div>
                        <p class="text-[10px] font-bold text-primary uppercase tracking-widest">Platform DECOR</p>
                        <h3 class="text-lg font-bold text-gray-900">Syarat &amp; Ketentuan Designer</h3>
                    </div>
                    <button type="button" onclick="closeTerms()" class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 flex items-center justify-center transition-colors cursor-pointer">
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>
                <div id="modal-terms-box" class="terms-container">
                    <p class="mb-4">Dengan mendaftarkan akun sebagai Designer, pengguna dianggap telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan yang berlaku pada platform marketplace.</p>

                    <h4 class="font-bold text-gray-800 mt-5 mb-2 uppercase text-[11px] tracking-wider">Kewajiban Designer</h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-600">
                        <li>Designer wajib mengunggah karya desain yang merupakan hasil karya sendiri dan bukan hasil plagiarisme atau pencurian karya pihak lain.</li>
                        <li>Designer wajib memastikan desain yang diunggah tidak mengandung unsur yang melanggar hukum, mengandung unsur SARA, pornografi, kekerasan, maupun konten yang tidak pantas.</li>
                        <li>Designer bertanggung jawab penuh atas seluruh desain dan konten yang diunggah ke dalam platform.</li>
                    </ul>

                    <h4 class="font-bold text-gray-800 mt-5 mb-2 uppercase text-[11px] tracking-wider">Larangan Bagi Designer</h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-600">
                        <li>Designer dilarang mengunggah karya yang melanggar hak cipta, merek dagang, atau hak kekayaan intelektual milik pihak lain tanpa izin resmi.</li>
                        <li>Designer dilarang mengunggah desain palsu, hasil copy, atau desain yang dapat menimbulkan sengketa hukum di kemudian hari.</li>
                        <li>Designer dilarang menggunakan platform untuk aktivitas yang merugikan pengguna lain maupun platform.</li>
                    </ul>

                    <h4 class="font-bold text-gray-800 mt-5 mb-2 uppercase text-[11px] tracking-wider">Hak Platform</h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-600">
                        <li>Platform berhak meninjau, membatasi, atau menghapus desain yang dianggap melanggar syarat dan ketentuan maupun ketentuan hukum yang berlaku.</li>
                        <li>Platform berhak memberikan peringatan, suspend sementara, maupun suspend permanen terhadap akun designer yang terbukti melakukan pelanggaran.</li>
                        <li>Platform berhak menghapus konten atau desain yang dilaporkan bermasalah oleh pengguna lain maupun pihak terkait.</li>
                    </ul>

                    <div class="mt-6 p-3.5 bg-primary/5 border border-primary/20 rounded-xl">
                        <p class="text-primary font-semibold text-center text-xs">Scroll hingga bagian bawah untuk mengaktifkan tombol persetujuan.</p>
                    </div>
                </div>
                <div class="flex justify-end gap-2.5 pt-1">
                    <button type="button" onclick="closeTerms()" class="h-10 px-4 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition-colors cursor-pointer">Batal</button>
                    <button type="button" id="btn-modal-close" disabled onclick="acceptTerms()" class="h-10 bg-gray-200 text-gray-500 px-6 rounded-xl font-bold text-xs cursor-not-allowed transition-all">Setuju &amp; Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function nextStep(step) {
            for (let i = 1; i <= 3; i++) {
                document.getElementById('section-' + i)?.classList.add('hidden');
                const pill = document.getElementById('step-pill-' + i);
                const num = document.getElementById('step-num-' + i);
                const label = pill?.querySelector('span:last-child');
                if (!pill || !num) continue;

                if (i === step) {
                    pill.className = 'step-pill flex items-center gap-2 p-2.5 rounded-xl border border-primary/30 bg-primary/5 text-left transition-all cursor-pointer';
                    num.className = 'w-6 h-6 rounded-full bg-primary text-white text-[11px] font-bold flex items-center justify-center shrink-0';
                    num.innerHTML = i;
                    if (label) label.className = 'text-[11px] font-bold text-gray-900 truncate';
                } else if (i < step) {
                    pill.className = 'step-pill flex items-center gap-2 p-2.5 rounded-xl border border-emerald-200 bg-emerald-50/60 text-left transition-all cursor-pointer';
                    num.className = 'w-6 h-6 rounded-full bg-emerald-600 text-white text-[10px] font-bold flex items-center justify-center shrink-0';
                    num.innerHTML = '<i class="fa-solid fa-check"></i>';
                    if (label) label.className = 'text-[11px] font-semibold text-emerald-800 truncate';
                } else {
                    pill.className = 'step-pill flex items-center gap-2 p-2.5 rounded-xl border border-gray-200/80 bg-[#FAF8F6] text-left transition-all cursor-pointer';
                    num.className = 'w-6 h-6 rounded-full bg-gray-200 text-gray-500 text-[11px] font-bold flex items-center justify-center shrink-0';
                    num.innerHTML = i;
                    if (label) label.className = 'text-[11px] font-semibold text-gray-500 truncate';
                }
            }
            document.getElementById('section-' + step)?.classList.remove('hidden');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function togglePass(inputId, iconId) {
            const pass = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!pass || !icon) return;
            if (pass.type === 'password') {
                pass.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                pass.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

        const modalTermsBox = document.getElementById('modal-terms-box');
        const modalCloseBtn = document.getElementById('btn-modal-close');
        const termsCheckbox = document.getElementById('terms-checkbox');
        const submitBtn = document.getElementById('submit-reg');

        function openTerms() {
            document.getElementById('terms-modal').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeTerms() {
            document.getElementById('terms-modal').classList.add('hidden');
            document.body.style.overflow = 'auto';
        }

        function acceptTerms() {
            termsCheckbox.disabled = false;
            termsCheckbox.classList.remove('cursor-not-allowed');
            termsCheckbox.checked = true;
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            submitBtn.classList.add('cursor-pointer');
            closeTerms();
        }

        if (modalTermsBox) {
            modalTermsBox.addEventListener('scroll', function() {
                const isAtBottom = modalTermsBox.scrollHeight - modalTermsBox.scrollTop <= modalTermsBox.clientHeight + 12;
                if (isAtBottom) {
                    modalCloseBtn.disabled = false;
                    modalCloseBtn.classList.remove('bg-gray-200', 'text-gray-500', 'cursor-not-allowed');
                    modalCloseBtn.classList.add('bg-primary', 'hover:bg-primary-dark', 'text-white', 'cursor-pointer');
                    termsCheckbox.disabled = false;
                    termsCheckbox.classList.remove('cursor-not-allowed');
                }
            });
        }

        if (termsCheckbox) {
            termsCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                    submitBtn.classList.add('cursor-pointer');
                } else {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                    submitBtn.classList.remove('cursor-pointer');
                }
            });
        }

        (function() {
            const slides = document.querySelectorAll('#registerCardSlideshow .reg-slide');
            const dots = document.querySelectorAll('.reg-dot');
            if (slides.length < 2) return;
            let idx = 0;
            setInterval(() => {
                slides[idx].classList.remove('opacity-100');
                slides[idx].classList.add('opacity-0');
                dots[idx]?.classList.remove('w-4', 'bg-amber-300');
                dots[idx]?.classList.add('w-1.5', 'bg-white/40');
                idx = (idx + 1) % slides.length;
                slides[idx].classList.remove('opacity-0');
                slides[idx].classList.add('opacity-100');
                dots[idx]?.classList.remove('w-1.5', 'bg-white/40');
                dots[idx]?.classList.add('w-4', 'bg-amber-300');
            }, 5000);
        })();
    </script>
</body>
</html>

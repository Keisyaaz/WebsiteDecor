<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR — Daftar Mitra Seller</title>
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
        <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=1600&auto=format&fit=crop"
             alt="Latar Furnitur DECOR"
             class="ken-burns-slide absolute inset-0 w-full h-full object-cover opacity-55">
        <div class="absolute inset-0 bg-gradient-to-br from-[#F8F6F4]/85 via-[#F8F6F4]/72 to-[#EFE7DE]/82 backdrop-blur-md"></div>
    </div>

    <!-- EDITORIAL LIGHT SPLIT-CARD (FORM KIRI, FOTO KANAN) -->
    <div class="relative z-10 w-full max-w-5xl bg-white rounded-3xl p-3 sm:p-4 shadow-[0_20px_60px_rgba(44,24,16,0.08)] border border-[#EAE2DA] grid grid-cols-1 lg:grid-cols-12 gap-4 animate-fade-up">

        <!-- LEFT SIDE: 3-STEP SELLER FORM -->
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
                    <p class="text-[10px] font-bold text-primary uppercase tracking-widest">Registrasi Seller</p>
                    <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Daftar Mitra Toko</h1>
                    <p class="text-xs text-gray-500">Lengkapi 3 langkah singkat berikut untuk mulai berjualan di DECOR.</p>
                </div>

                <!-- 3-Step Indicator -->
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="nextStep(1)" id="step-pill-1" class="step-pill flex items-center gap-2 p-2.5 rounded-xl border border-primary/30 bg-primary/5 text-left transition-all cursor-pointer">
                        <span id="step-num-1" class="w-6 h-6 rounded-full bg-primary text-white text-[11px] font-bold flex items-center justify-center shrink-0">1</span>
                        <span class="text-[11px] font-bold text-gray-900 truncate">Akun &amp; Toko</span>
                    </button>
                    <button type="button" onclick="nextStep(2)" id="step-pill-2" class="step-pill flex items-center gap-2 p-2.5 rounded-xl border border-gray-200/80 bg-[#FAF8F6] text-left transition-all cursor-pointer">
                        <span id="step-num-2" class="w-6 h-6 rounded-full bg-gray-200 text-gray-500 text-[11px] font-bold flex items-center justify-center shrink-0">2</span>
                        <span class="text-[11px] font-semibold text-gray-500 truncate">Pemilik &amp; Bank</span>
                    </button>
                    <button type="button" onclick="nextStep(3)" id="step-pill-3" class="step-pill flex items-center gap-2 p-2.5 rounded-xl border border-gray-200/80 bg-[#FAF8F6] text-left transition-all cursor-pointer">
                        <span id="step-num-3" class="w-6 h-6 rounded-full bg-gray-200 text-gray-500 text-[11px] font-bold flex items-center justify-center shrink-0">3</span>
                        <span class="text-[11px] font-semibold text-gray-500 truncate">Alamat &amp; Selesai</span>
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

                    <!-- STEP 1: AKUN & TOKO -->
                    <div id="section-1" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="space-y-1.5">
                                <label for="username" class="block text-xs font-semibold text-gray-700">Username</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-at text-xs"></i>
                                    </span>
                                    <input type="text" id="username" name="username" value="{{ old('username') }}" placeholder="cth: mebel_nusantara" required
                                        class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label for="store_name" class="block text-xs font-semibold text-gray-700">Nama Toko / Workshop</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-store text-xs"></i>
                                    </span>
                                    <input type="text" id="store_name" name="store_name" value="{{ old('store_name') }}" placeholder="cth: Mebel Nusantara" required
                                        class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="email" class="block text-xs font-semibold text-gray-700">Email Bisnis</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fa-regular fa-envelope text-xs"></i>
                                </span>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="toko@email.com" required
                                    class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all @error('email') !border-red-500 @enderror">
                            </div>
                            @error('email')
                                <span class="text-red-500 text-[11px] font-medium block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="space-y-1.5">
                                <label for="password" class="block text-xs font-semibold text-gray-700">Password</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-lock text-xs"></i>
                                    </span>
                                    <input type="password" id="password" name="password" placeholder="Min. 8 karakter" required
                                        class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-10 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                    <button type="button" onclick="togglePasswordVisibility('password', 'password-toggle-icon')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-primary transition-colors cursor-pointer">
                                        <i id="password-toggle-icon" class="fa-solid fa-eye-slash text-xs"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label for="password_confirmation" class="block text-xs font-semibold text-gray-700">Konfirmasi Password</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-lock text-xs"></i>
                                    </span>
                                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" required
                                        class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-10 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                    <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'confirm-password-toggle-icon')" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-primary transition-colors cursor-pointer">
                                        <i id="confirm-password-toggle-icon" class="fa-solid fa-eye-slash text-xs"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="pt-1">
                            <button type="button" onclick="nextStep(2)" class="w-full h-11 bg-primary hover:bg-primary-dark text-white font-semibold text-xs rounded-xl transition-all flex justify-center items-center gap-2 shadow-md shadow-primary/20 cursor-pointer">
                                <span>Lanjut ke Data Pemilik</span>
                                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 2: PEMILIK & REKENING -->
                    <div id="section-2" class="hidden space-y-4">
                        <div class="space-y-1.5">
                            <label for="name" class="block text-xs font-semibold text-gray-700">Nama Lengkap Pemilik</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fa-regular fa-user text-xs"></i>
                                </span>
                                <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Nama sesuai KTP" required
                                    class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div class="space-y-1.5">
                                <label for="phone" class="block text-xs font-semibold text-gray-700">Nomor Telepon / WA</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-phone text-xs"></i>
                                    </span>
                                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx"
                                        class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                </div>
                            </div>
                            <div class="space-y-1.5">
                                <label for="bank_name" class="block text-xs font-semibold text-gray-700">Nama Bank</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                        <i class="fa-solid fa-building-columns text-xs"></i>
                                    </span>
                                    <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name') }}" placeholder="BCA / Mandiri / BNI"
                                        class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                </div>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="accNumber" class="block text-xs font-semibold text-gray-700">Nomor Rekening</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fa-regular fa-credit-card text-xs"></i>
                                </span>
                                <input type="text" id="accNumber" name="account_number" value="{{ old('account_number') }}" placeholder="0000 0000 0000"
                                    class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-bold tracking-wider text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                            </div>
                        </div>

                        <div class="flex items-center gap-3 pt-1">
                            <button type="button" onclick="nextStep(1)" class="w-1/3 h-11 border border-gray-200 hover:bg-gray-50 text-gray-600 font-semibold text-xs rounded-xl transition-all inline-flex items-center justify-center gap-1.5 cursor-pointer">
                                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                                <span>Kembali</span>
                            </button>
                            <button type="button" onclick="nextStep(3)" class="w-2/3 h-11 bg-primary hover:bg-primary-dark text-white font-semibold text-xs rounded-xl transition-all inline-flex items-center justify-center gap-2 shadow-md shadow-primary/20 cursor-pointer">
                                <span>Lanjut ke Alamat</span>
                                <i class="fa-solid fa-arrow-right text-[11px]"></i>
                            </button>
                        </div>
                    </div>

                    <!-- STEP 3: ALAMAT & PERSETUJUAN -->
                    <div id="section-3" class="hidden space-y-4">
                        <div class="space-y-1.5">
                            <label for="store_address" class="block text-xs font-semibold text-gray-700">Alamat Toko / Workshop</label>
                            <textarea id="store_address" name="store_address" rows="3" required placeholder="Nama jalan, nomor bangunan, kecamatan, kota..."
                                class="w-full bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl p-3.5 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all resize-none">{{ old('store_address') }}</textarea>
                        </div>

                        <div class="flex items-start gap-2.5 p-3 rounded-xl bg-[#FAF8F6] border border-gray-200/70">
                            <input type="checkbox" id="terms-checkbox" disabled class="mt-0.5 w-4 h-4 accent-[#B5733A] border-gray-300 rounded focus:ring-primary cursor-not-allowed shrink-0">
                            <label for="terms-checkbox" class="text-[11px] text-gray-600 leading-relaxed">
                                Saya telah membaca dan menyetujui
                                <button type="button" onclick="openTerms()" class="font-semibold text-primary hover:underline cursor-pointer">Syarat &amp; Ketentuan Seller</button>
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

        <!-- RIGHT SIDE: SELLER EDITORIAL SLIDESHOW CARD -->
        <aside class="hidden lg:flex lg:col-span-5 relative rounded-2xl overflow-hidden min-h-[540px] flex-col justify-between p-7 text-white bg-[#2C1810]">
            <div id="registerCardSlideshow" class="absolute inset-0 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?q=80&w=1400&auto=format&fit=crop"
                     alt="Furnitur Kayu DECOR"
                     class="reg-slide ken-burns-slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000">
                <img src="https://images.unsplash.com/photo-1555041469-a586c61ea9bc?q=80&w=1400&auto=format&fit=crop"
                     alt="Katalog Mebel DECOR"
                     class="reg-slide ken-burns-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
                <img src="https://images.unsplash.com/photo-1538688525198-9b88f6f53126?q=80&w=1400&auto=format&fit=crop"
                     alt="Produk Mebel Pilihan"
                     class="reg-slide ken-burns-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#1A110B]/90 via-[#1A110B]/25 to-[#1A110B]/15"></div>

            <!-- Top Pill -->
            <div class="relative z-10 flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 backdrop-blur-sm text-gray-900 text-[11px] font-bold shadow-sm">
                    <i class="fa-solid fa-store text-primary text-[10px]"></i>
                    <span>Mitra Seller</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/30 backdrop-blur-sm text-white/90 text-[10px] font-medium">
                    <span>3 Langkah</span>
                </span>
            </div>

            <!-- Bottom Copy -->
            <div class="relative z-10 space-y-4">
                <div class="space-y-1.5">
                    <h2 class="text-2xl font-bold leading-snug tracking-tight text-white">
                        Perluas jualan mebelmu ke pembeli &amp; proyek.
                    </h2>
                    <p class="text-xs text-white/80 leading-relaxed">
                        Kelola katalog toko, pesanan ritel, hingga permintaan proyek custom dari desainer di satu tempat.
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                    <div class="flex flex-wrap gap-1.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/15 backdrop-blur-md border border-white/15 text-[10px] font-medium text-white">
                            <i class="fa-solid fa-box text-amber-300 text-[9px]"></i> Katalog Toko
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/15 backdrop-blur-md border border-white/15 text-[10px] font-medium text-white">
                            <i class="fa-solid fa-hammer text-amber-300 text-[9px]"></i> Pesanan Proyek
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

    <!-- Terms Modal (Seller) -->
    <div id="terms-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 backdrop-blur-sm">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl space-y-5">
                <div class="flex justify-between items-center border-b border-gray-100 pb-4">
                    <div>
                        <p class="text-[10px] font-bold text-primary uppercase tracking-widest">Platform DECOR</p>
                        <h3 class="text-lg font-bold text-gray-900">Syarat &amp; Ketentuan Seller</h3>
                    </div>
                    <button type="button" onclick="closeTerms()" class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 flex items-center justify-center transition-colors cursor-pointer">
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>
                <div id="modal-terms-box" class="terms-container">
                    <p class="mb-4">Dengan mendaftarkan akun sebagai Seller, pengguna dianggap telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan yang berlaku pada platform marketplace.</p>

                    <h4 class="font-bold text-gray-800 mt-5 mb-2 uppercase text-[11px] tracking-wider">Kewajiban Seller</h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-600">
                        <li>Seller wajib memberikan informasi produk secara lengkap, jelas, dan sesuai dengan kondisi asli produk, termasuk nama produk, deskripsi, harga, stok, ukuran, warna, dan foto produk.</li>
                        <li>Seller dilarang menjual produk yang melanggar hukum, produk ilegal, barang terlarang, produk palsu, maupun barang yang tidak sesuai dengan peraturan yang berlaku.</li>
                        <li>Seller wajib menjaga kualitas produk dan memastikan barang yang dikirim kepada customer dalam kondisi baik, layak, dan sesuai dengan deskripsi produk yang ditampilkan.</li>
                        <li>Seller wajib memproses dan mengirimkan pesanan customer tepat waktu sesuai dengan ketentuan pengiriman yang berlaku pada platform.</li>
                        <li>Seller wajib memberikan tanggapan yang baik terhadap pertanyaan, komplain, maupun permintaan pengembalian barang dari customer sesuai prosedur yang berlaku.</li>
                    </ul>

                    <h4 class="font-bold text-gray-800 mt-5 mb-2 uppercase text-[11px] tracking-wider">Larangan Bagi Seller</h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-600">
                        <li>Seller dilarang melakukan tindakan penipuan dalam bentuk apa pun, termasuk memberikan informasi palsu, manipulasi transaksi, maupun tindakan yang merugikan customer dan platform.</li>
                        <li>Seller dilarang melakukan manipulasi harga produk, termasuk menaikkan harga secara tidak wajar untuk kepentingan tertentu atau membuat promo yang menyesatkan.</li>
                        <li>Seller dilarang mengunggah atau menjual produk palsu, tiruan, atau produk yang melanggar hak kekayaan intelektual pihak lain.</li>
                        <li>Seller dilarang melakukan spam produk, duplikasi produk berlebihan, maupun aktivitas lain yang dapat mengganggu kenyamanan pengguna platform.</li>
                    </ul>

                    <h4 class="font-bold text-gray-800 mt-5 mb-2 uppercase text-[11px] tracking-wider">Hak Platform</h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-600">
                        <li>Platform berhak melakukan peninjauan, pembatasan, penghapusan produk, maupun penonaktifan toko apabila ditemukan pelanggaran terhadap syarat dan ketentuan yang berlaku.</li>
                        <li>Platform berhak memberikan peringatan, suspend sementara, maupun suspend permanen terhadap akun seller yang terbukti melakukan pelanggaran.</li>
                        <li>Platform berhak menghapus produk atau konten yang dianggap tidak sesuai, menyesatkan, melanggar hukum, atau merugikan pihak lain.</li>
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
        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            }
        }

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

        document.getElementById('accNumber')?.addEventListener('input', function (e) {
            e.target.value = e.target.value.replace(/[^\d]/g, '').replace(/(.{4})/g, '$1 ').trim();
        });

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

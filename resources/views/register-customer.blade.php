<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR — Daftar Akun Customer</title>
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

    <!-- Soft Bright Interior Background (Light Editorial Blur + Slow Motion) -->
    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?q=80&w=1600&auto=format&fit=crop"
             alt="Latar Interior DECOR"
             class="ken-burns-slide absolute inset-0 w-full h-full object-cover opacity-55">
        <div class="absolute inset-0 bg-gradient-to-br from-[#F8F6F4]/85 via-[#F8F6F4]/72 to-[#EFE7DE]/82 backdrop-blur-md"></div>
    </div>

    <!-- EDITORIAL LIGHT SPLIT-CARD (FORM KIRI, FOTO KANAN) -->
    <div class="relative z-10 w-full max-w-5xl bg-white rounded-3xl p-3 sm:p-4 shadow-[0_20px_60px_rgba(44,24,16,0.08)] border border-[#EAE2DA] grid grid-cols-1 lg:grid-cols-12 gap-4 animate-fade-up">

        <!-- LEFT SIDE: CLEAN FORM -->
        <main class="lg:col-span-7 p-4 sm:p-7 lg:p-8 flex flex-col justify-between gap-6">
            <!-- Top Bar: Brand + Role Switcher -->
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
                    <p class="text-[10px] font-bold text-primary uppercase tracking-widest">Registrasi Customer</p>
                    <h1 class="text-2xl font-bold text-gray-900 tracking-tight">Buat Akun Baru</h1>
                    <p class="text-xs text-gray-500">Lengkapi data di bawah untuk mulai berbelanja &amp; mendesain ruangan.</p>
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

                <form action="{{ route('register') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="space-y-1.5">
                            <label for="username" class="block text-xs font-semibold text-gray-700">Username</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fa-solid fa-at text-xs"></i>
                                </span>
                                <input type="text" id="username" name="username" value="{{ old('username') }}"
                                    class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all"
                                    placeholder="cth: audri.decor" required autofocus>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label for="name" class="block text-xs font-semibold text-gray-700">Nama Lengkap</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fa-regular fa-user text-xs"></i>
                                </span>
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                    class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all"
                                    placeholder="Masukkan nama lengkap" required>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="email" class="block text-xs font-semibold text-gray-700">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <i class="fa-regular fa-envelope text-xs"></i>
                            </span>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-4 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all"
                                placeholder="nama@email.com" required>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                        <div class="space-y-1.5">
                            <label for="password" class="block text-xs font-semibold text-gray-700">Password</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                    <i class="fa-solid fa-lock text-xs"></i>
                                </span>
                                <input type="password" id="password" name="password"
                                    class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-10 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all"
                                    placeholder="Min. 8 karakter" required>
                                <button type="button" onclick="togglePasswordVisibility('password', 'password-toggle-icon')" aria-label="Tampilkan password"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-primary transition-colors cursor-pointer">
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
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    class="w-full h-11 bg-[#FAF8F6]/60 focus:bg-white border border-gray-200 rounded-xl pl-10 pr-10 text-xs font-medium text-gray-800 placeholder-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all"
                                    placeholder="Ulangi password" required>
                                <button type="button" onclick="togglePasswordVisibility('password_confirmation', 'confirm-password-toggle-icon')" aria-label="Tampilkan konfirmasi password"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-primary transition-colors cursor-pointer">
                                    <i id="confirm-password-toggle-icon" class="fa-solid fa-eye-slash text-xs"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Syarat & Ketentuan -->
                    <div class="flex items-start gap-2.5 p-3 rounded-xl bg-[#FAF8F6] border border-gray-200/70">
                        <input type="checkbox" id="terms-checkbox" disabled class="mt-0.5 w-4 h-4 accent-[#B5733A] border-gray-300 rounded focus:ring-primary cursor-not-allowed shrink-0">
                        <label for="terms-checkbox" class="text-[11px] text-gray-600 leading-relaxed">
                            Saya telah membaca dan menyetujui
                            <button type="button" onclick="openTerms()" class="font-semibold text-primary hover:underline cursor-pointer">Syarat &amp; Ketentuan</button>
                            yang berlaku di platform DECOR.
                        </label>
                    </div>

                    <button type="submit" id="submit-reg" disabled
                        class="w-full h-11 bg-primary hover:bg-primary-dark text-white font-semibold text-xs rounded-xl transition-all flex justify-center items-center gap-2 shadow-md shadow-primary/20 opacity-50 cursor-not-allowed">
                        <span>Daftar Sekarang</span>
                        <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    </button>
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

        <!-- RIGHT SIDE: BRIGHT EDITORIAL INTERIOR SLIDESHOW CARD -->
        <aside class="hidden lg:flex lg:col-span-5 relative rounded-2xl overflow-hidden min-h-[540px] flex-col justify-between p-7 text-white bg-[#2C1810]">
            <div id="registerCardSlideshow" class="absolute inset-0 overflow-hidden">
                <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?q=80&w=1400&auto=format&fit=crop"
                     alt="Ruang Tamu Hangat DECOR"
                     class="reg-slide ken-burns-slide absolute inset-0 w-full h-full object-cover opacity-100 transition-opacity duration-1000">
                <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=1400&auto=format&fit=crop"
                     alt="Interior Modern DECOR"
                     class="reg-slide ken-burns-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
                <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?q=80&w=1400&auto=format&fit=crop"
                     alt="Desain Ruang DECOR"
                     class="reg-slide ken-burns-slide absolute inset-0 w-full h-full object-cover opacity-0 transition-opacity duration-1000">
            </div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#1A110B]/90 via-[#1A110B]/25 to-[#1A110B]/15"></div>

            <!-- Top Pill -->
            <div class="relative z-10 flex items-center justify-between">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/90 backdrop-blur-sm text-gray-900 text-[11px] font-bold shadow-sm">
                    <i class="fa-solid fa-bag-shopping text-primary text-[10px]"></i>
                    <span>Akun Customer</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-black/30 backdrop-blur-sm text-white/90 text-[10px] font-medium">
                    <i class="fa-solid fa-sparkles text-amber-300 text-[9px]"></i>
                    <span>Gratis</span>
                </span>
            </div>

            <!-- Bottom Editorial Copy -->
            <div class="relative z-10 space-y-4">
                <div class="space-y-1.5">
                    <h2 class="text-2xl font-bold leading-snug tracking-tight text-white">
                        Cari mebel &amp; tata ruang tanpa ribet.
                    </h2>
                    <p class="text-xs text-white/80 leading-relaxed">
                        Belanja furnitur pilihan, coba tata di Design Lab, atau konsultasi langsung dengan desainer.
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                    <div class="flex flex-wrap gap-1.5">
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/15 backdrop-blur-md border border-white/15 text-[10px] font-medium text-white">
                            <i class="fa-solid fa-chair text-amber-300 text-[9px]"></i> Katalog
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/15 backdrop-blur-md border border-white/15 text-[10px] font-medium text-white">
                            <i class="fa-solid fa-cube text-amber-300 text-[9px]"></i> Design Lab
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white/15 backdrop-blur-md border border-white/15 text-[10px] font-medium text-white">
                            <i class="fa-solid fa-pen-ruler text-amber-300 text-[9px]"></i> Konsultasi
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

    <!-- Terms Modal -->
    <div id="terms-modal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/60 backdrop-blur-sm">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-2xl max-w-2xl w-full p-6 sm:p-8 shadow-2xl space-y-5">
                <div class="flex justify-between items-center border-b border-gray-100 pb-4">
                    <div>
                        <p class="text-[10px] font-bold text-primary uppercase tracking-widest">Platform DECOR</p>
                        <h3 class="text-lg font-bold text-gray-900">Syarat &amp; Ketentuan Customer</h3>
                    </div>
                    <button type="button" onclick="closeTerms()" class="w-8 h-8 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 flex items-center justify-center transition-colors cursor-pointer">
                        <i class="fa-solid fa-xmark text-base"></i>
                    </button>
                </div>

                <div id="modal-terms-box" class="terms-container">
                    <p class="mb-4">Dengan membuat akun dan menggunakan platform DECOR, pengguna dianggap telah membaca, memahami, dan menyetujui seluruh syarat dan ketentuan yang berlaku.</p>

                    <h4 class="font-bold text-gray-800 mt-5 mb-2 uppercase text-[11px] tracking-wider">Ketentuan Penggunaan Akun</h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-600">
                        <li>Customer wajib menjaga keamanan akun, termasuk menjaga kerahasiaan password dan data akun yang dimiliki. Segala aktivitas yang terjadi pada akun menjadi tanggung jawab pemilik akun.</li>
                        <li>Customer wajib memberikan data pribadi yang benar, lengkap, dan sesuai dengan identitas asli saat melakukan pendaftaran maupun transaksi pada platform.</li>
                        <li>Customer dilarang menggunakan platform untuk aktivitas yang melanggar hukum, merugikan pengguna lain, maupun mengganggu kenyamanan dan keamanan platform.</li>
                    </ul>

                    <h4 class="font-bold text-gray-800 mt-5 mb-2 uppercase text-[11px] tracking-wider">Ketentuan Transaksi</h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-600">
                        <li>Customer wajib melakukan transaksi dengan itikad baik dan mengikuti seluruh prosedur transaksi, pembayaran, pengiriman, serta pengembalian barang yang berlaku pada platform.</li>
                        <li>Customer dilarang melakukan tindakan penipuan, manipulasi transaksi, penyalahgunaan voucher, spam pesanan, maupun aktivitas lain yang dapat merugikan seller, designer, maupun platform.</li>
                        <li>Customer wajib memberikan komplain, ulasan, maupun penilaian secara jujur, sopan, dan bertanggung jawab.</li>
                    </ul>

                    <h4 class="font-bold text-gray-800 mt-5 mb-2 uppercase text-[11px] tracking-wider">Etika Penggunaan Platform</h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-600">
                        <li>Customer dilarang menggunakan kata-kata kasar, ujaran kebencian, penghinaan, ancaman, maupun tindakan yang mengandung unsur SARA, diskriminasi, pelecehan, atau perilaku tidak pantas terhadap pengguna lain maupun pihak platform.</li>
                        <li>Customer wajib menjaga etika dan kenyamanan bersama selama menggunakan fitur komunikasi, ulasan, maupun interaksi lainnya di dalam platform.</li>
                    </ul>

                    <h4 class="font-bold text-gray-800 mt-5 mb-2 uppercase text-[11px] tracking-wider">Hak Platform</h4>
                    <ul class="list-disc pl-5 space-y-1.5 text-gray-600">
                        <li>Platform berhak memberikan peringatan, membatasi akses, melakukan suspend sementara, maupun menonaktifkan akun customer yang terbukti melanggar syarat dan ketentuan yang berlaku.</li>
                        <li>Platform berhak menghapus konten, komentar, ulasan, maupun aktivitas pengguna yang dianggap tidak pantas, merugikan pihak lain, atau melanggar ketentuan platform.</li>
                    </ul>

                    <div class="mt-6 p-3.5 bg-primary/5 border border-primary/20 rounded-xl">
                        <p class="text-primary font-semibold text-center text-xs">Scroll hingga bagian bawah untuk mengaktifkan tombol persetujuan.</p>
                    </div>
                </div>

                <div class="flex justify-end gap-2.5 pt-1">
                    <button type="button" onclick="closeTerms()" class="h-10 px-4 rounded-xl border border-gray-200 text-xs font-semibold text-gray-600 hover:bg-gray-50 transition-colors cursor-pointer">
                        Batal
                    </button>
                    <button type="button" id="btn-modal-close" disabled onclick="acceptTerms()"
                        class="h-10 bg-gray-200 text-gray-500 px-6 rounded-xl font-bold text-xs cursor-not-allowed transition-all">
                        Setuju &amp; Lanjutkan
                    </button>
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
                    if (modalCloseBtn) {
                        modalCloseBtn.disabled = false;
                        modalCloseBtn.classList.remove('bg-gray-200', 'text-gray-500', 'cursor-not-allowed');
                        modalCloseBtn.classList.add('bg-primary', 'hover:bg-primary-dark', 'text-white', 'cursor-pointer');
                    }
                    if (termsCheckbox) {
                        termsCheckbox.disabled = false;
                        termsCheckbox.classList.remove('cursor-not-allowed');
                    }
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
        // Auto-slideshow lembut untuk kartu foto kanan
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

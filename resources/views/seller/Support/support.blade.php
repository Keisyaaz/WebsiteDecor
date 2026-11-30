<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR Seller - Pusat Bantuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#B5733A',
                        'primary-dark': '#8A5229',
                        secondary: '#E3DCD6',
                        sage: '#2F4F43',
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        heading: ['"Poppins"', 'sans-serif'],
                    },
                    letterSpacing: {
                        tight: '-0.02em',
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@600;700&display=swap');
        html { scroll-behavior: smooth; }
        body { background-color: #F8F6F4; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; color: #1F2937; }
        h1, h2, h3, h4, h5, h6, .font-heading { font-family: 'Poppins', sans-serif; letter-spacing: -0.02em; }
        p, label, input, select, textarea, table, td, th { font-family: 'Plus Jakarta Sans', sans-serif; }
        p { line-height: 1.6; }
        a.bg-primary, button.bg-primary, button[type="submit"]:not(.btn-plain), .btn-primary { font-family: 'Poppins', sans-serif; letter-spacing: -0.02em; }
        .bg-primary { background-color: #B5733A; }
        .text-primary { color: #B5733A; }
        .active-link { background-color: rgba(181, 115, 58, 0.1); color: #B5733A; border-right: 4px solid #B5733A; }
        .sidebar-transition { transition: transform 0.3s ease-in-out, margin 0.3s ease-in-out; }
        @media (max-width: 767px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.sidebar-open { transform: translateX(0); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); }
            #main-content { margin-left: 0 !important; }
        }
        @media (min-width: 768px) {
            #sidebar.sidebar-hidden { transform: translateX(-100%); }
            #main-content.main-expanded { margin-left: 0 !important; }
        }

        /* Subtle entrance animation */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .reveal-item { animation: fadeSlideUp 0.45s cubic-bezier(0.22, 1, 0.36, 1) both; }
        .reveal-delay-1 { animation-delay: 0.06s; }
        .reveal-delay-2 { animation-delay: 0.12s; }
        .reveal-delay-3 { animation-delay: 0.18s; }
        .reveal-delay-4 { animation-delay: 0.24s; }

        /* Shimmer sweep on primary CTA */
        @keyframes shimmerSweep {
            0% { transform: translateX(-120%) skewX(-18deg); }
            100% { transform: translateX(240%) skewX(-18deg); }
        }
        .btn-shimmer { position: relative; overflow: hidden; }
        .btn-shimmer::after {
            content: '';
            position: absolute;
            inset: 0;
            width: 45%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
            transform: translateX(-120%) skewX(-18deg);
        }
        .btn-shimmer:hover::after { animation: shimmerSweep 0.7s cubic-bezier(0.22, 1, 0.36, 1); }

        /* Input focus flash */
        @keyframes inputFlash {
            0% { box-shadow: 0 0 0 0 rgba(181, 115, 58, 0.35); border-color: #B5733A; }
            100% { box-shadow: 0 0 0 8px rgba(181, 115, 58, 0); }
        }
        .input-flash { animation: inputFlash 0.55s ease-out; }

        /* Smooth FAQ accordion inside modal */
        .faq-content {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .faq-item.is-open .faq-content { grid-template-rows: 1fr; }
        .faq-inner { overflow: hidden; }
        .faq-icon { transition: transform 0.25s ease; }
        .faq-item.is-open .faq-icon { transform: rotate(45deg); }

        @media (prefers-reduced-motion: reduce) {
            .reveal-item, .btn-shimmer::after, .input-flash { animation: none !important; }
            .faq-content, .faq-icon { transition: none !important; }
        }
    </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

    @include('seller.partials.sidebar')

    @php
        $supports = \App\Models\Support::where('user_id', Auth::id())->latest()->get();
        $faqs = [
            [
                'q' => 'Berapa lama proses validasi produk baru oleh Admin?',
                'a' => 'Tim kurasi DECOR memverifikasi produk baru maksimal 1×24 jam kerja. Pastikan foto jelas, kategori sesuai, serta harga dan deskripsi lengkap agar cepat disetujui.',
            ],
            [
                'q' => 'Kapan dana hasil penjualan dicairkan ke rekening toko?',
                'a' => 'Dana pesanan reguler masuk secara otomatis setelah pesanan berstatus Selesai. Untuk pesanan proyek B2B, pencairan dapat diajukan setelah pelanggan mengonfirmasi penerimaan barang.',
            ],
            [
                'q' => 'Bagaimana cara mendaftar Layanan Pesanan Proyek (B2B)?',
                'a' => 'Buka menu Pengaturan Toko, lalu pilih tombol Daftar Layanan Proyek untuk melengkapi spesifikasi workshop Anda.',
            ],
            [
                'q' => 'Bagaimana cara mengganti nomor rekening bank toko?',
                'a' => 'Masuk ke menu Pengaturan Toko, perbarui Nama Bank dan Nomor Rekening pada bagian Informasi Rekening Bank, lalu simpan perubahan.',
            ],
            [
                'q' => 'Kapan sebaiknya menggunakan layanan pesan langsung dengan Admin?',
                'a' => 'Gunakan layanan pesan langsung apabila Anda memerlukan respons cepat untuk kendala mendesak, seperti masalah pesanan, pencairan dana, atau verifikasi akun.',
            ],
        ];
    @endphp

    <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition min-h-screen">
        @include('seller.partials.header', ['title' => 'Pusat Bantuan'])

        <div class="p-4 sm:p-6 lg:p-8 flex-1 max-w-7xl w-full space-y-6">

            <!-- HEADER -->
            <header class="reveal-item">
                <p class="text-[10px] font-bold uppercase tracking-widest text-primary">Layanan Bantuan</p>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#261911] mt-1">Pusat Bantuan Penjual</h1>
                <p class="text-sm text-gray-500 mt-1">Hubungi tim Admin DECOR untuk bantuan terkait operasional dan transaksi toko Anda.</p>
            </header>

            <!-- ROW 1: 3 KARTU LAYANAN -->
            <section class="grid grid-cols-1 md:grid-cols-3 gap-5 reveal-item reveal-delay-1">
                <!-- Card 1: Panduan & FAQ -->
                <button type="button" id="openFaqModalBtn"
                    class="group text-left bg-white rounded-2xl border border-[#EAE0D5] hover:border-primary/45 p-6 shadow-xs hover:shadow-md transition-all duration-300 hover:-translate-y-1 cursor-pointer flex flex-col justify-between gap-4">
                    <div class="w-11 h-11 rounded-xl bg-[#FAF1E8] border border-[#E6D5C3] text-primary group-hover:bg-primary group-hover:text-white group-hover:border-primary flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-book-open text-sm"></i>
                    </div>
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-base font-bold text-[#261911]">Panduan &amp; FAQ</h2>
                            <i class="fa-solid fa-arrow-right text-xs text-gray-300 group-hover:text-primary group-hover:translate-x-1 transition-all"></i>
                        </div>
                        <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">Temukan jawaban atas pertanyaan umum seputar pengelolaan toko dan transaksi.</p>
                    </div>
                </button>

                <!-- Card 2: Kirim Tiket -->
                <button type="button" id="focusTicketBtn"
                    class="group text-left bg-white rounded-2xl border border-[#EAE0D5] hover:border-amber-400/70 p-6 shadow-xs hover:shadow-md transition-all duration-300 hover:-translate-y-1 cursor-pointer flex flex-col justify-between gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 border border-amber-200/80 text-amber-700 group-hover:bg-amber-600 group-hover:text-white group-hover:border-amber-600 flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-envelope-open-text text-sm"></i>
                    </div>
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-base font-bold text-[#261911]">Kirim Tiket</h2>
                            <i class="fa-solid fa-arrow-right text-xs text-gray-300 group-hover:text-amber-700 group-hover:translate-x-1 transition-all"></i>
                        </div>
                        <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">Ajukan laporan kendala atau pertanyaan resmi kepada tim Admin DECOR.</p>
                    </div>
                </button>

                <!-- Card 3: Pesan Langsung -->
                <a href="{{ route('seller.support.chat') }}"
                    class="group text-left bg-white rounded-2xl border border-[#EAE0D5] hover:border-[#2F4F43]/50 p-6 shadow-xs hover:shadow-md transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between gap-4">
                    <div class="w-11 h-11 rounded-xl bg-[#EAF1ED] border border-[#CFE0D7] text-[#2F4F43] group-hover:bg-[#2F4F43] group-hover:text-white group-hover:border-[#2F4F43] flex items-center justify-center transition-colors">
                        <i class="fa-solid fa-comments text-sm"></i>
                    </div>
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-base font-bold text-[#261911]">Pesan Langsung</h2>
                            <i class="fa-solid fa-arrow-right text-xs text-gray-300 group-hover:text-[#2F4F43] group-hover:translate-x-1 transition-all"></i>
                        </div>
                        <p class="text-xs text-gray-500 mt-1.5 leading-relaxed">Mulai percakapan langsung dengan Admin DECOR untuk penanganan lebih cepat.</p>
                    </div>
                </a>
            </section>

            <!-- ROW 2: BANNER HORIZONTAL HUBUNGI ADMIN -->
            <section class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#8A5229] to-[#B5733A] py-5 px-6 sm:px-7 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 shadow-sm reveal-item reveal-delay-2">
                <div class="relative z-10">
                    <h2 class="text-base sm:text-lg font-bold text-white">Memerlukan Respons Lebih Cepat?</h2>
                    <p class="text-xs sm:text-sm text-white/85 mt-0.5">Hubungi Admin DECOR secara langsung pada hari Senin–Sabtu, pukul 08.00–20.00 WIB.</p>
                </div>
                <a href="{{ route('seller.support.chat') }}"
                    class="relative z-10 group h-10 px-5 bg-white hover:bg-[#FAF1E8] text-primary rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 transition-colors shadow-xs shrink-0">
                    <i class="fa-solid fa-headset text-xs"></i>
                    <span>Hubungi Admin</span>
                </a>
            </section>

            <!-- ROW 3: FORM KIRIM TIKET + RIWAYAT TIKET (2 KOLOM BERDAMPINGAN) -->
            <section id="ticketSection" class="grid grid-cols-1 lg:grid-cols-2 gap-6 reveal-item reveal-delay-3">
                <!-- Left: Kirim Tiket Bantuan -->
                <div class="bg-white rounded-2xl border border-[#EAE0D5] shadow-xs overflow-hidden flex flex-col">
                    <div class="px-6 py-4 bg-[#FAF5EF]/70 border-b border-[#EFE5DA]">
                        <h3 class="text-base font-bold text-[#261911]">Kirim Tiket Bantuan</h3>
                        <p class="text-xs text-[#6E5948] mt-0.5">Sampaikan kendala atau pertanyaan Anda kepada tim Admin DECOR.</p>
                    </div>

                    <div class="px-6 pt-4 pb-6 flex-1">
                        @if(session('success'))
                            <div class="mb-4 bg-[#EAF3EE] border border-[#C6DFD1] text-[#244A39] px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2.5" role="alert">
                                <i class="fa-solid fa-circle-check text-sm"></i>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        <form action="{{ route('seller.support.submit') }}" method="POST">
                            @csrf
                            <div class="space-y-4">
                                <div class="space-y-1.5">
                                    <label for="subject" class="block text-xs font-semibold text-gray-700">Subjek</label>
                                    <input id="subject" type="text" name="subject" value="{{ old('subject') }}"
                                        placeholder="Contoh: Validasi produk baru atau kendala pencairan dana"
                                        class="w-full h-11 bg-[#FCFAF7] focus:bg-white border @error('subject') border-red-500 @else border-[#E5DDD5] @enderror rounded-xl px-4 text-sm text-gray-800 placeholder:text-gray-400 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all">
                                    @error('subject')
                                        <p class="text-red-500 text-xs font-medium"><i class="fa-solid fa-circle-exclamation mr-1"></i> Kolom subjek tidak boleh kosong.</p>
                                    @enderror
                                </div>

                                <div class="space-y-1.5">
                                    <label for="message" class="block text-xs font-semibold text-gray-700">Detail Pesan</label>
                                    <textarea id="message" name="message" rows="4"
                                        placeholder="Uraikan kendala Anda secara singkat dan jelas..."
                                        class="w-full bg-[#FCFAF7] focus:bg-white border @error('message') border-red-500 @else border-[#E5DDD5] @enderror rounded-xl p-4 text-sm text-gray-800 placeholder:text-gray-400 leading-relaxed focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-all resize-none">{{ old('message') }}</textarea>
                                    @error('message')
                                        <p class="text-red-500 text-xs font-medium"><i class="fa-solid fa-circle-exclamation mr-1"></i> Kolom detail pesan tidak boleh kosong.</p>
                                    @enderror
                                </div>

                                <div class="pt-1">
                                    <button type="submit"
                                        class="group btn-shimmer h-10 px-6 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 transition-colors shadow-sm cursor-pointer">
                                        <span>Kirim Tiket</span>
                                        <i class="fa-solid fa-paper-plane text-[11px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Right: Riwayat Tiket -->
                <div class="bg-white rounded-2xl border border-[#EAE0D5] shadow-xs overflow-hidden flex flex-col">
                    <div class="px-6 py-4 bg-[#FAF5EF]/70 border-b border-[#EFE5DA] flex items-center justify-between gap-3">
                        <div>
                            <h3 class="text-base font-bold text-[#261911]">Riwayat Tiket</h3>
                            <p class="text-xs text-[#6E5948] mt-0.5">Balasan dari Admin akan ditampilkan pada tiket terkait.</p>
                        </div>
                        <span class="inline-flex items-center justify-center px-2.5 py-0.5 rounded-md text-[10px] font-bold bg-white text-[#6E533E] border border-[#E6D5C3] tabular-nums">
                            {{ $supports->count() }} Tiket
                        </span>
                    </div>

                    <div class="p-6 flex-1 flex flex-col">
                        @if($supports->isEmpty())
                            <div class="flex-1 min-h-[220px] flex flex-col items-center justify-center text-center rounded-xl border border-dashed border-[#E6D5C3] bg-[#FAF8F6] px-6 py-8">
                                <div class="w-11 h-11 rounded-xl bg-white border border-[#EAE0D5] text-primary/50 flex items-center justify-center mb-3 shadow-xs">
                                    <i class="fa-solid fa-inbox text-base"></i>
                                </div>
                                <p class="text-xs font-bold text-gray-700">Belum ada riwayat tiket</p>
                                <p class="text-[11px] text-gray-400 mt-1 max-w-xs">Tiket bantuan yang Anda kirimkan akan tercatat di sini beserta balasan dari Admin.</p>
                            </div>
                        @else
                            <div class="space-y-3 max-h-[300px] overflow-y-auto pr-1">
                                @foreach($supports as $s)
                                    @php
                                        $sBadge = match($s->status) {
                                            'resolved' => ['label' => 'SELESAI', 'class' => 'bg-green-50 text-green-600 border-green-200'],
                                            'replied' => ['label' => 'DIBALAS', 'class' => 'bg-blue-50 text-blue-600 border-blue-200'],
                                            default => ['label' => 'MENUNGGU', 'class' => 'bg-amber-50 text-amber-600 border-amber-200'],
                                        };
                                    @endphp
                                    <div class="p-4 rounded-xl border border-[#EFE5DA] bg-[#FCFAF7] hover:border-primary/35 transition-colors space-y-2">
                                        <div class="flex items-start justify-between gap-3">
                                            <div class="min-w-0">
                                                <h4 class="text-xs font-bold text-[#261911] leading-snug">{{ $s->subject }}</h4>
                                                <p class="text-[11px] text-gray-400 mt-0.5">{{ $s->created_at->locale('id')->diffForHumans() }}</p>
                                            </div>
                                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap shrink-0 {{ $sBadge['class'] }}">
                                                {{ $sBadge['label'] }}
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-600 leading-relaxed">{{ $s->message }}</p>
                                        @if($s->admin_reply)
                                            <div class="mt-2 p-3 rounded-lg bg-white border border-[#EAE0D5] border-l-4 border-l-primary">
                                                <p class="text-[10px] font-bold uppercase tracking-wider text-primary mb-1">Balasan Admin</p>
                                                <p class="text-xs text-gray-700 leading-relaxed">{{ $s->admin_reply }}</p>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </section>

            <!-- ROW 4: EDITORIAL PHOTO (FULL COLOR) + DEEP SAGE HIGHLIGHT CARD -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 reveal-item reveal-delay-4">
                <!-- Left (8 cols): Full-Color Interior Photo -->
                <div class="lg:col-span-8 group relative rounded-2xl overflow-hidden min-h-[210px] border border-[#E6D5C3] shadow-xs">
                    <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=1400&auto=format&fit=crop"
                        alt="Interior DECOR"
                        class="w-full h-full object-cover absolute inset-0 transition-transform duration-700 ease-out group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#261911]/65 via-[#261911]/15 to-transparent"></div>
                    <div class="relative z-10 h-full min-h-[210px] p-6 flex flex-col justify-end">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#F3D1AE]">Ekosistem DECOR</p>
                        <h3 class="text-lg font-bold text-white mt-0.5">Mendukung Kelancaran Bisnis Anda</h3>
                    </div>
                </div>

                <!-- Right (4 cols): Deep Sage Highlight Card -->
                <div class="lg:col-span-4 relative overflow-hidden rounded-2xl bg-gradient-to-br from-[#2F4F43] to-[#1F372E] border border-[#3C6355] p-6 text-white shadow-xs flex flex-col justify-between gap-5">
                    <div class="absolute -right-8 -bottom-8 w-32 h-32 rounded-full bg-white/5 pointer-events-none"></div>
                    <div class="relative z-10 w-10 h-10 rounded-xl bg-white/15 border border-white/20 text-[#F3D1AE] flex items-center justify-center">
                        <i class="fa-solid fa-award text-sm"></i>
                    </div>
                    <div class="relative z-10 space-y-2">
                        <h3 class="text-base font-bold text-white">Layanan Resmi DECOR</h3>
                        <p class="text-xs text-[#CBE0D6] leading-relaxed">Setiap laporan dan percakapan tercatat secara sistematis untuk memastikan kendala Anda tertangani dengan baik.</p>
                        <p class="pt-1 text-[11px] font-medium text-[#F3D1AE] flex items-center gap-2">
                            <i class="fa-regular fa-envelope"></i>
                            <span>decorofficial@gmail.com</span>
                        </p>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <!-- MODAL PANDUAN & FAQ (RINGKAS & BERSIH) -->
    <div id="faqModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-[#261911]/45 backdrop-blur-xs">
        <div class="bg-white rounded-2xl border border-[#EAE0D5] shadow-xl max-w-xl w-full overflow-hidden">
            <div class="px-6 py-4 bg-[#FAF5EF] border-b border-[#EFE5DA] flex items-center justify-between gap-3">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-primary">Panduan Cepat</p>
                    <h3 class="text-base font-bold text-[#261911]">Pertanyaan Umum (FAQ)</h3>
                </div>
                <button type="button" id="closeFaqModalBtn" class="w-8 h-8 rounded-lg bg-white border border-[#EAE0D5] text-gray-500 hover:text-gray-800 inline-flex items-center justify-center cursor-pointer transition-colors">
                    <i class="fa-solid fa-xmark text-xs"></i>
                </button>
            </div>
            <div class="p-6 space-y-2.5 max-h-[65vh] overflow-y-auto">
                @foreach($faqs as $idx => $faq)
                    <div class="faq-item rounded-xl border border-[#EFE5DA] bg-[#FCFAF7] overflow-hidden transition-colors {{ $idx === 0 ? 'is-open border-primary/35 bg-[#FAF5EF]/60' : '' }}">
                        <button type="button" class="faq-trigger w-full px-4 py-3.5 text-left flex items-center justify-between gap-3 cursor-pointer">
                            <span class="text-xs font-bold text-[#261911] leading-snug">{{ $faq['q'] }}</span>
                            <span class="faq-icon w-6 h-6 rounded-md bg-white border border-[#E6D5C3] text-primary inline-flex items-center justify-center shrink-0 text-[10px]">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </button>
                        <div class="faq-content">
                            <div class="faq-inner">
                                <div class="px-4 pb-3.5 text-xs text-gray-600 leading-relaxed border-t border-[#EFE5DA]/80 pt-2.5">
                                    {{ $faq['a'] }}
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        (function() {
            // Focus Ticket Form when clicking "Kirim Tiket" card
            const focusBtn = document.getElementById('focusTicketBtn');
            const subjectInput = document.getElementById('subject');
            const ticketSection = document.getElementById('ticketSection');

            focusBtn?.addEventListener('click', function() {
                ticketSection?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => {
                    if (subjectInput) {
                        subjectInput.focus();
                        subjectInput.classList.remove('input-flash');
                        void subjectInput.offsetWidth;
                        subjectInput.classList.add('input-flash');
                    }
                }, 250);
            });

            // FAQ Modal open/close
            const faqModal = document.getElementById('faqModal');
            const openFaqBtn = document.getElementById('openFaqModalBtn');
            const closeFaqBtn = document.getElementById('closeFaqModalBtn');

            function openFaq() {
                faqModal.classList.remove('hidden');
                faqModal.classList.add('flex');
            }
            function closeFaq() {
                faqModal.classList.add('hidden');
                faqModal.classList.remove('flex');
            }

            openFaqBtn?.addEventListener('click', openFaq);
            closeFaqBtn?.addEventListener('click', closeFaq);
            faqModal?.addEventListener('click', function(e) {
                if (e.target === faqModal) closeFaq();
            });
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && !faqModal.classList.contains('hidden')) closeFaq();
            });

            // FAQ Accordion
            const faqItems = document.querySelectorAll('.faq-item');
            document.querySelectorAll('.faq-trigger').forEach(trigger => {
                trigger.addEventListener('click', function() {
                    const item = this.closest('.faq-item');
                    const wasOpen = item.classList.contains('is-open');
                    faqItems.forEach(i => i.classList.remove('is-open', 'border-primary/35', 'bg-[#FAF5EF]/60'));
                    if (!wasOpen) {
                        item.classList.add('is-open', 'border-primary/35', 'bg-[#FAF5EF]/60');
                    }
                });
            });
        })();

        (function() {
            const toggleBtn = document.getElementById("toggle-sidebar");
            const sidebar = document.getElementById("sidebar");
            const main = document.getElementById("main-content");
            if (toggleBtn && !toggleBtn.dataset.sellerSidebarBound) {
                toggleBtn.dataset.sellerSidebarBound = "1";
                toggleBtn.addEventListener("click", function(e) {
                    e.stopImmediatePropagation();
                    if (window.innerWidth < 768) {
                        sidebar?.classList.toggle("sidebar-open");
                    } else {
                        sidebar?.classList.toggle("sidebar-hidden");
                        main?.classList.toggle("main-expanded");
                    }
                }, true);
            }
            main?.addEventListener("click", function(e) {
                if (window.innerWidth < 768 && sidebar?.classList.contains("sidebar-open") && !e.target.closest("#toggle-sidebar")) {
                    sidebar.classList.remove("sidebar-open");
                }
            });
        })();
    </script>
</body>
</html>

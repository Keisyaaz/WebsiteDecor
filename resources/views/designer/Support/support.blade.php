<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR Designer - Pusat Bantuan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#B5733A',
                        'primary-dark': '#8A5229',
                        secondary: '#E3DCD6',
                        walnut: '#2B1C13',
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
        h1, h2, h3, h4, h5, h6, .font-heading, .hero-banner-text { font-family: 'Poppins', sans-serif; letter-spacing: -0.02em; }
        p, label, input, select, textarea, table, td, th { font-family: 'Plus Jakarta Sans', sans-serif; }
        p { line-height: 1.6; }
        a.bg-primary, button.bg-primary, button[type="submit"]:not(.btn-plain), .cta-button, .btn-primary { font-family: 'Poppins', sans-serif; letter-spacing: -0.02em; }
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
            #sidebar.sidebar-hidden, #sidebar.sidebar-closed { transform: translateX(-100%); }
            #main-content.main-expanded, #main-content.main-full { margin-left: 0 !important; }
        }

        @keyframes kenBurnsSlow {
            0% { transform: scale(1) translate3d(0, 0, 0); }
            50% { transform: scale(1.07) translate3d(-1.5%, -1%, 0); }
            100% { transform: scale(1) translate3d(0, 0, 0); }
        }
        .ken-burns { animation: kenBurnsSlow 22s ease-in-out infinite; }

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
        .btn-shimmer:hover::after { animation: shimmerSweep 0.75s cubic-bezier(0.22, 1, 0.36, 1); }

        .scroll-reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1), transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .scroll-reveal.is-visible { opacity: 1; transform: translateY(0); }

        .hover-lift {
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.24s ease;
        }
        .hover-lift:hover { transform: translateY(-4px); }

        .faq-content {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .faq-item.is-open .faq-content { grid-template-rows: 1fr; }
        .faq-inner { overflow: hidden; }
        .faq-icon { transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1); }
        .faq-item.is-open .faq-icon { transform: rotate(45deg); }

        .tab-slider { transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), width 0.28s cubic-bezier(0.22, 1, 0.36, 1); }

        @keyframes inputFlash {
            0% { box-shadow: 0 0 0 0 rgba(181, 115, 58, 0.35); border-color: #B5733A; }
            100% { box-shadow: 0 0 0 8px rgba(181, 115, 58, 0); }
        }
        .input-flash { animation: inputFlash 0.55s ease-out; }

        @media (prefers-reduced-motion: reduce) {
            .ken-burns, .btn-shimmer::after, .input-flash { animation: none !important; }
            .scroll-reveal { opacity: 1; transform: none; transition: none; }
            .hover-lift, .hover-lift:hover, .faq-content, .faq-icon, .tab-slider { transition: none; transform: none; }
        }
    </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

    @include('designer.partials.sidebar')

    @php
        $supports = \App\Models\Support::where('user_id', Auth::id())->latest()->get();
        $quickTopics = [
            'Validasi Portofolio Pending',
            'Kendala Konsultasi Klien',
            'Progres Produksi Mitra',
            'Pengaturan Studio & Rekening',
        ];
        $faqs = [
            [
                'q' => 'Berapa lama proses validasi portofolio baru oleh Admin?',
                'a' => 'Tim kurasi DECOR meninjau portofolio baru dalam 1x24 jam hari kerja. Pastikan gambar beresolusi baik serta informasi gaya & kategori terisi lengkap.'
            ],
            [
                'q' => 'Bagaimana alur pemesanan furnitur kustom ke Mitra Produksi?',
                'a' => 'Buka menu Mitra Produksi, pilih workshop sesuai kebutuhan, kirim detail spesifikasi proyek, lalu pantau penawaran harga hingga progres produksi secara transparan.'
            ],
            [
                'q' => 'Bagaimana cara memperbarui rekening tujuan pembayaran jasa desain?',
                'a' => 'Masuk ke menu Settings, lengkapi Nama Bank dan Nomor Rekening studio Anda, lalu klik Simpan Perubahan.'
            ],
            [
                'q' => 'Bagaimana jika klien meminta revisi di tengah proyek konsultasi?',
                'a' => 'Anda dapat membuka workspace konsultasi terkait di menu Konsultasi untuk melihat catatan revisi dan mengunggah pembaruan desain secara langsung.'
            ],
        ];
    @endphp

    <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition min-h-screen">
        @include('designer.partials.header', ['title' => 'Pusat Bantuan'])

        <div class="p-4 sm:p-6 lg:p-8 flex-1 max-w-7xl w-full space-y-6">

            <!-- ZONA 1: CINEMATIC WARM HERO STAGE -->
            <section id="conciergeHero" class="scroll-reveal is-visible relative rounded-2xl overflow-hidden bg-gradient-to-br from-[#342217] via-[#261810] to-[#1A100B] text-white shadow-lg border border-[#4A3222]/40">
                <div class="absolute inset-y-0 right-0 w-full lg:w-3/5 overflow-hidden pointer-events-none">
                    <img src="https://images.unsplash.com/photo-1616486338812-3dadae4b4ace?q=80&w=1400&auto=format&fit=crop"
                        alt="Studio Desain Interior DECOR"
                        class="w-full h-full object-cover opacity-45 ken-burns">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#261810] via-[#261810]/85 to-transparent"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-[#1A100B]/80 via-transparent to-transparent"></div>
                </div>

                <div id="heroSpotlight" class="pointer-events-none absolute inset-0 opacity-0 transition-opacity duration-300"
                    style="background: radial-gradient(460px circle at 50% 50%, rgba(181, 115, 58, 0.24), transparent 65%);"></div>

                <div class="relative z-10 p-6 sm:p-8 lg:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                    <div class="lg:col-span-7 space-y-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#E8B88A]">Pusat Bantuan Desainer DECOR</p>
                        <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-bold tracking-tight leading-[1.15] text-white">
                            Dukungan Prioritas untuk Setiap Proyek Desain Anda
                        </h1>
                        <p class="text-xs sm:text-sm text-[#E3DCD6]/85 max-w-xl leading-relaxed">
                            Dari validasi portofolio, pengelolaan konsultasi klien, hingga kolaborasi mitra produksi—tim admin DECOR siap mendampingi Anda.
                        </p>

                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <a href="{{ route('designer.support.chat') }}"
                                class="btn-shimmer group h-11 px-5 bg-primary hover:bg-[#C68246] text-white rounded-xl text-xs font-bold inline-flex items-center gap-2.5 shadow-lg shadow-black/20 transition-colors">
                                <i class="fa-solid fa-headset"></i>
                                <span>Chat Langsung Admin</span>
                                <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-200 group-hover:translate-x-1"></i>
                            </a>
                            <a href="#supportWorkspace" onclick="document.getElementById('subject')?.focus()"
                                class="h-11 px-5 bg-white/10 hover:bg-white/15 backdrop-blur-md border border-white/20 text-white rounded-xl text-xs font-semibold inline-flex items-center gap-2 transition-colors">
                                <i class="fa-regular fa-pen-to-square"></i>
                                <span>Tulis Laporan Kendala</span>
                            </a>
                        </div>
                    </div>

                    <div class="lg:col-span-5 flex lg:justify-end">
                        <div class="w-full sm:w-auto lg:w-full max-w-xs bg-white/10 backdrop-blur-md border border-white/15 rounded-xl p-4 sm:p-5 space-y-3.5 shadow-xl">
                            <div class="flex items-center justify-between gap-4 pb-3 border-b border-white/15">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-[#E8B88A]">Estimasi Respon</p>
                                    <p class="text-lg font-bold text-white leading-tight mt-0.5 tabular-nums">&lt; 2 Jam Kerja</p>
                                </div>
                                <div class="w-10 h-10 rounded-xl bg-primary/25 border border-[#E8B88A]/30 text-[#E8B88A] flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-bolt text-sm"></i>
                                </div>
                            </div>
                            <div class="flex items-center justify-between text-xs text-[#F5EDE6]/85">
                                <span class="inline-flex items-center gap-1.5"><i class="fa-regular fa-clock text-[#E8B88A]"></i> Senin – Sabtu</span>
                                <span class="font-semibold text-white tabular-nums">08:00 – 20:00 WIB</span>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ZONA 2: INTERACTIVE SPLIT WORKSPACE -->
            <section id="supportWorkspace" class="scroll-reveal grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- Kiri (7 kolom): Form Kirim Laporan + Quick-Topic Chips -->
                <div class="lg:col-span-7 bg-white p-6 sm:p-7 rounded-2xl border border-gray-100 shadow-sm space-y-5">
                    <div class="pb-4 border-b border-gray-100">
                        <h2 class="text-base font-bold text-gray-900">Kirim Laporan Kendala</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Pilih topik cepat di bawah atau tulis langsung kendala Anda.</p>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl text-xs font-semibold flex items-center gap-2.5" role="alert">
                            <i class="fa-solid fa-circle-check text-sm"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <div class="space-y-2">
                        <p class="text-[11px] font-semibold text-gray-500">Topik Cepat:</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($quickTopics as $topic)
                                <button type="button" data-topic="{{ $topic }}"
                                    class="quick-topic-btn px-3 py-1.5 rounded-lg border border-gray-200 bg-[#FAF8F6] hover:border-primary hover:bg-[#FAF1E8] hover:text-primary text-xs font-medium text-gray-600 transition-colors cursor-pointer">
                                    {{ $topic }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <form action="{{ route('designer.support.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="space-y-1.5">
                            <label for="subject" class="block text-xs font-semibold text-gray-700">Subjek Kendala</label>
                            <input id="subject" type="text" name="subject" required value="{{ old('subject') }}"
                                placeholder="Contoh: Kendala validasi portofolio atau konsultasi"
                                class="w-full h-11 bg-white border @error('subject') border-red-500 @else border-gray-200 @enderror rounded-xl px-4 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors">
                            @error('subject')
                                <p class="text-red-500 text-xs font-medium mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-1.5">
                            <label for="message" class="block text-xs font-semibold text-gray-700">Detail Pesan</label>
                            <textarea id="message" name="message" rows="5"
                                placeholder="Jelaskan kronologi kendala, nomor konsultasi/proyek (jika ada), dan bantuan yang Anda butuhkan..."
                                class="w-full bg-white border @error('message') border-red-500 @else border-gray-200 @enderror rounded-xl p-4 text-xs font-medium text-gray-700 leading-relaxed focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/15 transition-colors">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-xs font-medium mt-1"><i class="fa-solid fa-circle-exclamation mr-1"></i> {{ $message }}</p>
                            @enderror
                        </div>

                        <div class="pt-1 flex flex-wrap items-center justify-between gap-3">
                            <p class="text-[11px] text-gray-400">Tiket akan langsung masuk ke antrean Admin DECOR.</p>
                            <button type="submit"
                                class="group btn-shimmer h-10 px-6 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 transition-colors shadow-sm">
                                <span>Kirim Laporan</span>
                                <i class="fa-solid fa-paper-plane text-[11px] transition-transform duration-200 group-hover:translate-x-0.5 group-hover:-translate-y-0.5"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Kanan (5 kolom): Sliding Tab Switcher -->
                <div class="lg:col-span-5 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden flex flex-col">
                    <div class="p-4 border-b border-gray-100">
                        <div class="relative grid grid-cols-2 p-1 rounded-xl bg-[#F5F1ED]" id="panelTabs">
                            <div id="tabSlider" class="tab-slider absolute top-1 bottom-1 left-1 w-[calc(50%-4px)] bg-white rounded-lg shadow-sm border border-gray-200/60 pointer-events-none"></div>
                            <button type="button" data-panel="history"
                                class="panel-tab-btn relative z-10 h-9 text-xs font-bold text-gray-900 rounded-lg inline-flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                                <span>Riwayat Laporan</span>
                                <span class="px-1.5 py-0.5 rounded bg-primary/10 text-primary text-[10px] font-bold tabular-nums">{{ $supports->count() }}</span>
                            </button>
                            <button type="button" data-panel="faq"
                                class="panel-tab-btn relative z-10 h-9 text-xs font-semibold text-gray-500 hover:text-gray-800 rounded-lg inline-flex items-center justify-center gap-1.5 transition-colors cursor-pointer">
                                <span>FAQ Cepat</span>
                            </button>
                        </div>
                    </div>

                    <div id="panel-history" class="p-5 space-y-3.5 max-h-[430px] overflow-y-auto">
                        @forelse($supports as $s)
                            @php
                                $sBadge = match($s->status) {
                                    'resolved' => ['label' => 'SELESAI', 'class' => 'bg-green-50 text-green-600 border-green-200'],
                                    'replied' => ['label' => 'DIBALAS', 'class' => 'bg-blue-50 text-blue-600 border-blue-200'],
                                    default => ['label' => 'MENUNGGU', 'class' => 'bg-amber-50 text-amber-600 border-amber-200'],
                                };
                            @endphp
                            <div class="p-4 rounded-xl border border-gray-100 bg-[#FAF8F6]/70 hover:border-primary/30 transition-colors space-y-2">
                                <div class="flex items-start justify-between gap-2.5">
                                    <div class="min-w-0">
                                        <h4 class="text-xs font-bold text-gray-900 leading-snug">{{ $s->subject }}</h4>
                                        <p class="text-[11px] text-gray-400 mt-0.5">{{ $s->created_at->locale('id')->diffForHumans() }}</p>
                                    </div>
                                    <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap shrink-0 {{ $sBadge['class'] }}">
                                        {{ $sBadge['label'] }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-600 leading-relaxed">{{ $s->message }}</p>
                                @if($s->admin_reply)
                                    <div class="mt-2 p-3 rounded-lg bg-white border-l-4 border-primary border border-gray-100">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-primary mb-0.5">Balasan Admin</p>
                                        <p class="text-xs text-gray-700 leading-relaxed">{{ $s->admin_reply }}</p>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="py-12 text-center rounded-xl border border-dashed border-gray-200 bg-gray-50/50 px-4">
                                <div class="w-11 h-11 rounded-xl bg-white border border-gray-100 text-gray-300 flex items-center justify-center mx-auto mb-3 shadow-sm">
                                    <i class="fa-solid fa-inbox text-base"></i>
                                </div>
                                <p class="text-xs font-bold text-gray-700">Belum ada riwayat laporan</p>
                                <p class="text-[11px] text-gray-400 mt-1">Laporan yang Anda kirim lewat formulir akan muncul di sini.</p>
                            </div>
                        @endforelse
                    </div>

                    <div id="panel-faq" class="hidden p-5 space-y-2.5 max-h-[430px] overflow-y-auto">
                        @foreach($faqs as $idx => $faq)
                            <div class="faq-item rounded-xl border border-gray-100 bg-[#FAF8F6]/70 overflow-hidden transition-colors {{ $idx === 0 ? 'is-open border-primary/30 bg-[#FAF1E8]/40' : '' }}">
                                <button type="button" class="faq-trigger w-full px-4 py-3.5 text-left flex items-center justify-between gap-3 cursor-pointer">
                                    <span class="text-xs font-bold text-gray-800 leading-snug">{{ $faq['q'] }}</span>
                                    <span class="faq-icon w-6 h-6 rounded-md bg-white border border-gray-200 text-primary inline-flex items-center justify-center shrink-0 text-[10px]">
                                        <i class="fa-solid fa-plus"></i>
                                    </span>
                                </button>
                                <div class="faq-content">
                                    <div class="faq-inner">
                                        <p class="px-4 pb-4 text-xs text-gray-600 leading-relaxed">{{ $faq['a'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            <!-- ZONA 3: EDITORIAL BENTO STRIP -->
            <section class="scroll-reveal grid grid-cols-1 md:grid-cols-12 gap-5 items-stretch">
                <div class="md:col-span-5 hover-lift rounded-2xl overflow-hidden shadow-sm border border-gray-100 relative min-h-[210px] group">
                    <img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?q=80&w=1000&auto=format&fit=crop"
                        alt="Portofolio Desain Interior"
                        class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#2B1C13]/90 via-[#2B1C13]/35 to-transparent"></div>
                    <div class="absolute bottom-0 inset-x-0 p-5 text-white">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-[#E8B88A]">Kurasi Portofolio</p>
                        <h3 class="text-base font-bold mt-0.5 leading-snug">Tampilkan Karya Terbaik Studio Anda</h3>
                        <p class="text-xs text-white/80 mt-1">Lengkapi detail konsep, luas ruang, dan foto berkualitas untuk menarik lebih banyak klien.</p>
                    </div>
                </div>

                <div class="md:col-span-4 hover-lift rounded-2xl bg-[#FAF1E8] border border-primary/15 p-6 flex flex-col justify-between gap-4 shadow-sm">
                    <div class="space-y-3">
                        <div class="w-10 h-10 rounded-xl bg-white text-primary border border-primary/15 flex items-center justify-center shadow-xs">
                            <i class="fa-solid fa-compass-drafting text-sm"></i>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-gray-900 leading-snug">Pantau Konsultasi &amp; Produksi</h3>
                            <p class="text-xs text-gray-600 mt-1.5 leading-relaxed">Kelola seluruh brief desain klien dan progres pembuatan furnitur kustom dalam satu portal terpadu.</p>
                        </div>
                    </div>
                    <a href="{{ route('designer.consultations.index') }}" class="group inline-flex items-center gap-1.5 text-xs font-bold text-primary">
                        <span>Buka Riwayat Konsultasi</span>
                        <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-200 group-hover:translate-x-1"></i>
                    </a>
                </div>

                <a href="{{ route('designer.support.chat') }}"
                    class="md:col-span-3 hover-lift group rounded-2xl bg-gradient-to-br from-[#B5733A] to-[#8A5229] p-6 text-white flex flex-col justify-between gap-5 shadow-sm relative overflow-hidden">
                    <div class="absolute -right-8 -bottom-8 w-28 h-28 rounded-full bg-white/10 transition-transform duration-500 group-hover:scale-125 pointer-events-none"></div>
                    <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/20 flex items-center justify-center">
                        <i class="fa-solid fa-comments text-sm"></i>
                    </div>
                    <div class="relative z-10 space-y-2">
                        <h3 class="text-base font-bold leading-snug">Butuh Respon Cepat?</h3>
                        <p class="text-xs text-white/85 leading-relaxed">Ngobrol langsung dengan Admin DECOR sekarang.</p>
                        <div class="pt-1 inline-flex items-center gap-1.5 text-xs font-bold">
                            <span>Mulai Chat</span>
                            <i class="fa-solid fa-arrow-right text-[10px] transition-transform duration-200 group-hover:translate-x-1"></i>
                        </div>
                    </div>
                </a>
            </section>
        </div>

        @include('partials.footer')
    </main>

    <script>
        (function() {
            const hero = document.getElementById('conciergeHero');
            const spotlight = document.getElementById('heroSpotlight');
            if (hero && spotlight) {
                hero.addEventListener('mousemove', function(e) {
                    const rect = hero.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    spotlight.style.background = `radial-gradient(460px circle at ${x}px ${y}px, rgba(181, 115, 58, 0.28), transparent 65%)`;
                    spotlight.style.opacity = '1';
                });
                hero.addEventListener('mouseleave', function() {
                    spotlight.style.opacity = '0';
                });
            }

            const revealEls = document.querySelectorAll('.scroll-reveal');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                revealEls.forEach(el => observer.observe(el));
            } else {
                revealEls.forEach(el => el.classList.add('is-visible'));
            }

            const subjectInput = document.getElementById('subject');
            document.querySelectorAll('.quick-topic-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (!subjectInput) return;
                    subjectInput.value = this.dataset.topic;
                    subjectInput.focus();
                    subjectInput.classList.remove('input-flash');
                    void subjectInput.offsetWidth;
                    subjectInput.classList.add('input-flash');
                });
            });

            const tabBtns = document.querySelectorAll('.panel-tab-btn');
            const tabSlider = document.getElementById('tabSlider');
            const panelHistory = document.getElementById('panel-history');
            const panelFaq = document.getElementById('panel-faq');

            tabBtns.forEach((btn, idx) => {
                btn.addEventListener('click', function() {
                    const target = this.dataset.panel;
                    tabSlider.style.transform = idx === 0 ? 'translateX(0%)' : 'translateX(calc(100% + 4px))';
                    tabBtns.forEach(b => {
                        b.classList.remove('text-gray-900', 'font-bold');
                        b.classList.add('text-gray-500', 'font-semibold');
                    });
                    this.classList.add('text-gray-900', 'font-bold');
                    this.classList.remove('text-gray-500', 'font-semibold');

                    if (target === 'history') {
                        panelHistory.classList.remove('hidden');
                        panelFaq.classList.add('hidden');
                    } else {
                        panelFaq.classList.remove('hidden');
                        panelHistory.classList.add('hidden');
                    }
                });
            });

            document.querySelectorAll('.faq-trigger').forEach(trigger => {
                trigger.addEventListener('click', function() {
                    const item = this.closest('.faq-item');
                    const wasOpen = item.classList.contains('is-open');
                    document.querySelectorAll('.faq-item').forEach(i => {
                        i.classList.remove('is-open', 'border-primary/30', 'bg-[#FAF1E8]/40');
                    });
                    if (!wasOpen) {
                        item.classList.add('is-open', 'border-primary/30', 'bg-[#FAF1E8]/40');
                    }
                });
            });
        })();

        (function() {
            const sidebar = document.getElementById("sidebar");
            const main = document.getElementById("main-content");
            window.toggleSidebar = function() {
                if (!sidebar) return;
                if (window.innerWidth < 768) {
                    sidebar.classList.toggle("sidebar-open");
                } else {
                    sidebar.classList.toggle("sidebar-hidden");
                    main?.classList.toggle("main-expanded");
                }
            };
            const toggleBtn = document.getElementById("toggle-sidebar");
            if (toggleBtn && !toggleBtn.dataset.designerSidebarBound) {
                toggleBtn.dataset.designerSidebarBound = "1";
                toggleBtn.addEventListener("click", function(e) {
                    e.stopImmediatePropagation();
                    window.toggleSidebar();
                }, true);
            }
            main?.addEventListener("click", function(e) {
                if (window.innerWidth < 768 && sidebar?.classList.contains("sidebar-open") && !e.target.closest("#toggle-sidebar") && !e.target.closest("[onclick*=toggleSidebar]")) {
                    sidebar.classList.remove("sidebar-open");
                }
            });
        })();
    </script>
</body>
</html>

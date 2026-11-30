<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decor Seller - Negosiasi & Diskusi Teknis B2B</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#B5733A',
                        'primary-dark': '#8A5229',
                        secondary: '#E3DCD6',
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

        body {
            background-color: #F8F6F4;
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
            color: #1F2937;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        .font-heading,
        .hero-banner-text {
            font-family: 'Poppins', sans-serif;
            letter-spacing: -0.02em;
        }

        p,
        label,
        input,
        select,
        textarea,
        table,
        td,
        th {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        p {
            line-height: 1.6;
        }

        a.bg-primary,
        button.bg-primary,
        button[type="submit"]:not(.btn-plain),
        .cta-button,
        .btn-primary {
            font-family: 'Poppins', sans-serif;
            letter-spacing: -0.02em;
        }

        .bg-primary {
            background-color: #B5733A;
        }

        .text-primary {
            color: #B5733A;
        }

        .border-primary {
            border-color: #B5733A;
        }

        .active-link {
            background-color: rgba(181, 115, 58, 0.1);
            color: #B5733A;
            border-right: 4px solid #B5733A;
        }

        .sidebar-transition {
            transition: transform 0.3s ease-in-out, margin 0.3s ease-in-out;
        }

        @media (max-width: 767px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.sidebar-open {
                transform: translateX(0);
                box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2);
            }

            #main-content {
                margin-left: 0 !important;
            }
        }

        @media (min-width: 768px) {
            #sidebar.sidebar-hidden {
                transform: translateX(-100%);
            }

            #main-content.main-expanded {
                margin-left: 0 !important;
            }
        }
    </style>
</head>

<body class="text-gray-800 bg-[#F8F6F4]">

    @include('seller.partials.sidebar')

    <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition min-h-screen">
        <header
            class="h-16 bg-primary flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-40 shadow-sm text-white">
            <div class="flex items-center">
                <button id="toggle-sidebar"
                    class="text-white hover:opacity-80 mr-4 flex items-center justify-center transition-transform active:scale-95">
                    <i class="fa-solid fa-bars-staggered text-xl"></i>
                </button>
                <div class="flex flex-col">
                    <h2 class="font-bold text-xs uppercase tracking-widest leading-none">Ruang Diskusi Proyek</h2>
                    <span class="text-[10px] text-white/80 mt-1">Komunikasi Proyek {{ $rfq->project_name }}</span>
                </div>
            </div>
            <div class="flex items-center space-x-3 sm:space-x-6">
                <span
                    class="bg-emerald-500/20 text-white text-[10px] sm:text-xs px-2.5 sm:px-3 py-1 rounded-full font-bold border border-white/20 whitespace-nowrap">
                    <i class="fa-solid fa-shield-check mr-1 sm:mr-1.5"></i> <span class="hidden sm:inline">Pembayaran
                    </span>Terproteksi Decor
                </span>
            </div>
        </header>

        @php
            $designerUser = $rfq->designer->user ?? null;
            $quotation = $rfq->latestQuotation;
            $order = $rfq->order;
            $sampleLabels = [
                'NOT_REQUESTED' => ['label' => 'Belum Diajukan', 'class' => 'bg-gray-100 text-gray-700', 'box' => 'text-gray-700'],
                'REQUESTED' => ['label' => 'Diajukan Desainer', 'class' => 'bg-amber-100 text-amber-800', 'box' => 'text-amber-700'],
                'PREPARING' => ['label' => 'Sedang Disiapkan', 'class' => 'bg-blue-100 text-blue-800', 'box' => 'text-blue-700'],
                'SENT_BY_COURIER' => ['label' => 'Dikirim via Kurir', 'class' => 'bg-indigo-100 text-indigo-800', 'box' => 'text-indigo-700'],
                'APPROVED_BY_DESIGNER' => ['label' => 'ACC & Tervalidasi Desainer', 'class' => 'bg-emerald-100 text-emerald-800', 'box' => 'text-emerald-600'],
            ];
            $sample = $sampleLabels[$rfq->sample_status] ?? ['label' => $rfq->sample_status, 'class' => 'bg-gray-100 text-gray-700', 'box' => 'text-gray-600'];
            $dpHeld = $order && $order->payment_status !== 'UNPAID';
         @endphp

        <div class="p-4 sm:p-6 lg:p-8 space-y-6 sm:space-y-8 flex-1">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 text-xs font-semibold">
                    <i class="fa-solid fa-circle-check mr-1"></i> {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-4 text-xs">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>@endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 xl:gap-8 items-stretch">
                <!-- Sisi Kiri: Status Proyek & Sampel Material -->
                <div class="xl:col-span-4 flex flex-col">
                    <div
                        class="bg-white p-4 sm:p-6 rounded-xl border border-gray-100 shadow-sm space-y-5 sm:space-y-6 flex-1 flex flex-col">
                        <div class="flex items-center space-x-3 pb-4 border-b border-gray-100">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($designerUser->full_name ?? 'Desainer') }}&background=FAF1E8&color=B5733A"
                                class="w-12 h-12 rounded-full border-2 border-primary">
                            <div>
                                <h3 class="font-bold text-sm text-gray-900">{{ $designerUser->full_name ?? 'Desainer' }}
                                </h3>
                                <p class="text-[10px] text-gray-500">Desainer Interior &bull; {{ $rfq->project_name }}
                                </p>
                                <span
                                    class="bg-primary/10 text-primary text-[9px] font-bold px-2 py-0.5 rounded-full inline-block mt-1">{{ $rfq->rfq_number }}</span>
                            </div>
                        </div>

                        <!-- Card Sampel Material -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Permintaan
                                    Sampel Fisik:</p>
                                <span
                                    class="{{ $sample['class'] }} text-[9px] font-bold px-2 py-0.5 rounded-full">{{ $sample['label'] }}</span>
                            </div>
                            <div class="bg-[#FAF8F6] rounded-xl p-4 border border-gray-100 flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                                    <i class="fa-solid fa-swatchbook text-base"></i>
                                    <!-- Ringkasan Proyek -->
                                    <div class="space-y-2.5">
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">
                                            Ringkasan Proyek</p>
                                        <div
                                            class="bg-gray-50 rounded-xl p-3.5 space-y-2 text-xs border border-gray-100">
                                            <div class="flex justify-between gap-2">
                                                <span class="text-gray-400">Estimasi Anggaran</span>
                                                <span class="font-bold text-gray-900">Rp
                                                    {{ number_format((float) $rfq->budget_ceiling, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-bold text-xs text-gray-900 truncate">
                                                    {{ $rfq->wood_type && $rfq->wood_type !== 'Sesuai Berkas / Spesifikasi' ? 'Sampel ' . $rfq->wood_type : 'Sampel Material Proyek' }}
                                                </p>
                                                <p class="text-[11px] {{ $sample['box'] }} font-semibold mt-0.5">
                                                    @if($rfq->is_sample_approved)
                                                        ACC &amp; Tervalidasi Desainer
                                                    @elseif($rfq->sample_status === 'SENT_BY_COURIER')
                                                        Menunggu validasi desainer
                                                    @elseif($rfq->sample_status === 'REQUESTED')
                                                        Desainer mengajukan sampel fisik
                                                    @else
                                                        {{ $sample['label'] }}
                                                    @endif
                                                </p>
                                                <div class="flex justify-between gap-2">
                                                    <span class="text-gray-400">Target Selesai</span>
                                                    <span
                                                        class="font-semibold text-gray-800">{{ $rfq->deadline?->format('d M Y') ?? '-' }}</span>
                                                </div>
                                            </div>
                                            <div
                                                class="bg-gray-50 rounded-xl p-3 space-y-1 text-[11px] text-gray-500 border border-gray-100">
                                                <div class="flex justify-between"><span>Ekspedisi</span><b
                                                        class="text-gray-800">{{ $rfq->courier_name ?: '-' }}</b></div>
                                                <div class="flex justify-between"><span>No. Resi</span><span
                                                        class="font-mono text-primary font-bold">{{ $rfq->tracking_number ?: '-' }}</span>
                                                    <div class="flex justify-between gap-2">
                                                        <span class="text-gray-400">Alamat Kirim</span>
                                                        <span
                                                            class="font-semibold text-gray-800 text-right">{{ $rfq->delivery_address ?: '-' }}</span>
                                                    </div>
                                                </div>

                                                @if($rfq->sample_status === 'NOT_REQUESTED')
                                                    <div
                                                        class="bg-gray-50 border border-gray-100 rounded-xl p-3 text-[11px] text-gray-500">
                                                        Desainer belum mengajukan sampel fisik. Form pengiriman sampel akan
                                                        aktif jika desainer
                                                        mengajukan permintaan.
                                                    </div>
                                                @elseif(in_array($rfq->sample_status, ['REQUESTED', 'PREPARING', 'SENT_BY_COURIER'], true))
                                                    @php
                                                        $couriers = [
                                                            'JNE',
                                                            'J&T Express',
                                                            'SiCepat',
                                                            'Anteraja',
                                                            'Pos Indonesia',
                                                            'TIKI',
                                                            'Kurir Instan (GoSend / Grab / Lalamove)',
                                                            'Kurir Internal Toko',
                                                        ];
                                                        $isSentCourier = $rfq->sample_status === 'SENT_BY_COURIER';
                                                    @endphp
                                                    <form method="POST"
                                                        action="{{ b2b_route('seller.b2b.negosiasi.sample', $rfq) }}"
                                                        class="space-y-2.5 pt-3 border-t border-gray-100">
                                                        @csrf
                                                        <label
                                                            class="block text-[10px] font-bold text-gray-500 uppercase tracking-wider">Perbarui
                                                            Status Sampel</label>
                                                        <div class="relative">
                                                            <i
                                                                class="fa-solid fa-sliders absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                                            <select name="sample_status" id="sample_status_select"
                                                                onchange="toggleSampleShippingFields()"
                                                                class="w-full h-10 appearance-none bg-gray-50 border border-gray-200 rounded-xl pl-9 pr-9 text-xs font-semibold text-gray-800 focus:outline-none focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all cursor-pointer"
                                                                required>
                                                                <option value="PREPARING"
                                                                    @selected($rfq->sample_status === 'PREPARING')>Sedang
                                                                    Disiapkan</option>
                                                                <option value="SENT_BY_COURIER" @selected($isSentCourier)>
                                                                    Dikirim via Kurir</option>
                                                            </select>
                                                            <i
                                                                class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-[10px] pointer-events-none"></i>
                                                        </div>

                                                        <div id="sample-shipping-fields"
                                                            class="{{ $isSentCourier ? 'space-y-2.5' : 'hidden space-y-2.5' }}">
                                                            <div class="relative">
                                                                <i
                                                                    class="fa-solid fa-truck-fast absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
                                                                <select name="courier_name" id="courier_name_select"
                                                                    onchange="generateSampleResi()"
                                                                    class="w-full h-10 appearance-none bg-gray-50 border border-gray-200 rounded-xl pl-9 pr-9 text-xs font-semibold text-gray-800 focus:outline-none focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all cursor-pointer">
                                                                    <option value="">Pilih Ekspedisi / Kurir...</option>
                                                                    @foreach($couriers as $courier)
                                                                        <option value="{{ $courier }}"
                                                                            @selected($rfq->courier_name === $courier)>
                                                                            {{ $courier }}</option>
                                                                    @endforeach
                                                                    @if($rfq->courier_name && !in_array($rfq->courier_name, $couriers, true))
                                                                        <option value="{{ $rfq->courier_name }}" selected>
                                                                            {{ $rfq->courier_name }}</option>
                                                                    @endif
                                                                </select>
                                                                <i
                                                                    class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-[10px] pointer-events-none"></i>
                                                            </div>

                                                            <div class="relative flex items-center">
                                                                <i
                                                                    class="fa-solid fa-barcode absolute left-3 text-gray-400 text-xs pointer-events-none"></i>
                                                                <input type="text" name="tracking_number"
                                                                    id="tracking_number_input"
                                                                    value="{{ $rfq->tracking_number }}" readonly
                                                                    placeholder="No. Resi terisi otomatis..."
                                                                    class="w-full h-10 bg-gray-100/80 border border-gray-200 rounded-xl pl-9 pr-16 text-xs font-mono font-semibold text-gray-700 cursor-not-allowed outline-none">
                                                                <span
                                                                    class="absolute right-2.5 text-[10px] font-bold text-primary bg-primary/10 px-2 py-0.5 rounded-md pointer-events-none">Auto</span>
                                                            </div>
                                                        </div>

                                                        <button type="submit"
                                                            class="w-full h-10 bg-white hover:bg-primary text-primary hover:text-white border border-primary/30 hover:border-primary rounded-xl font-bold text-[11px] transition-all cursor-pointer">
                                                            Simpan &amp; Kabari Desainer
                                                        </button>
                                                    </form>
                                                    <script>
                                                        function getCourierPrefix(name) {
                                                            const map = {
                                                                'JNE': 'JNE',
                                                                'J&T Express': 'JNT',
                                                                'SiCepat': 'SCP',
                                                                'Anteraja': 'ANT',
                                                                'Pos Indonesia': 'POS',
                                                                'TIKI': 'TIK',
                                                                'Kurir Instan (GoSend / Grab / Lalamove)': 'INS',
                                                                'Kurir Internal Toko': 'INT',
                                                            };
                                                            return map[name] || 'SMP';
                                                        }
                                                        function generateSampleResi() {
                                                            const courier = document.getElementById('courier_name_select');
                                                            const input = document.getElementById('tracking_number_input');
                                                            if (!input) return;
                                                            const prefix = getCourierPrefix(courier ? courier.value : '');
                                                            const now = new Date();
                                                            const ym = String(now.getFullYear()) + String(now.getMonth() + 1).padStart(2, '0');
                                                            const code = String({{ $rfq->id }}).padStart(3, '0') + String(Math.floor(100 + Math.random() * 900));
                                                            input.value = prefix + '-' + ym + '-' + code;
                                                        }
                                                        function toggleSampleShippingFields() {
                                                            const statusSelect = document.getElementById('sample_status_select');
                                                            const fields = document.getElementById('sample-shipping-fields');
                                                            const input = document.getElementById('tracking_number_input');
                                                            const courier = document.getElementById('courier_name_select');
                                                            if (!statusSelect || !fields) return;
                                                            if (statusSelect.value === 'SENT_BY_COURIER') {
                                                                fields.classList.remove('hidden');
                                                                if (courier) courier.required = true;
                                                                if (input && !input.value.trim()) {
                                                                    generateSampleResi();
                                                                }
                                                            } else {
                                                                fields.classList.add('hidden');
                                                                if (courier) courier.required = false;
                                                            }
                                                        }
                                                        document.addEventListener('DOMContentLoaded', toggleSampleShippingFields);
                                                    </script>
                                                @endif
                                            </div>

                                            <!-- Status Escrow Box -->
                                            <div
                                                class="p-4 {{ $dpHeld ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200' }} rounded-xl border space-y-2">
                                                <div
                                                    class="flex items-center space-x-2 {{ $dpHeld ? 'text-emerald-800' : 'text-amber-800' }} font-bold text-xs">
                                                    <i class="fa-solid fa-circle-check text-base"></i>
                                                    <span>{{ $dpHeld ? 'DP Tahap 1 Sudah Masuk & Aman!' : 'Menunggu DP dari Desainer' }}</span>
                                                </div>
                                                @if($dpHeld)
                                                    <p class="text-xs text-emerald-900">
                                                        Desainer telah membayar <b>Rp
                                                            {{ number_format((float) $order->escrow_balance, 0, ',', '.') }}</b>
                                                        dan dana
                                                        ditahan aman oleh sistem Decor.
                                                    </p>
                                                    <p class="text-[10px] text-emerald-700 font-medium">Workshop diizinkan
                                                        resmi memulai
                                                        pemotongan kayu dan perakitan rangka.</p>
                                                @else
                                                    <p class="text-xs text-amber-900">
                                                        Produksi baru dapat dimulai setelah desainer menyetujui penawaran
                                                        dan membayar DP ke
                                                        sistem Decor.
                                                    </p>
                                                @endif
                                            </div>

                                            <!-- Link ke Produksi -->
                                            @if($order)
                                                <a href="{{ b2b_route('seller.b2b.produksi', $order) }}"
                                                    class="w-full bg-primary hover:bg-[#8C4E1E] text-white py-3.5 px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-md">
                                                    Mulai Produksi Massal &amp; Buka Manajemen Workshop <i
                                                        class="fa-solid fa-arrow-right ml-2"></i>
                                                </a>
                                            @elseif($quotation && in_array($quotation->status, ['DRAFT', 'REVISED'], true))
                                                <a href="{{ b2b_route('seller.b2b.quotation.edit', $quotation) }}"
                                                    class="w-full bg-primary hover:bg-[#8C4E1E] text-white py-3.5 px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-md">
                                                    Lengkapi &amp; Kirim Penawaran Harga <i
                                                        class="fa-solid fa-file-invoice-dollar ml-2"></i>
                                                </a>
                                            @else
                                                <a href="{{ b2b_route('seller.b2b.quotation.create', $rfq) }}"
                                                    class="w-full bg-primary hover:bg-[#8C4E1E] text-white py-3.5 px-4 rounded-xl font-bold text-xs flex items-center justify-center transition-all shadow-md">
                                                    Buat Penawaran Harga <i
                                                        class="fa-solid fa-file-invoice-dollar ml-2"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Sisi Kanan: Thread Chat Diskusi & Progres Proyek -->
                                    <div
                                        class="xl:col-span-8 flex flex-col bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden min-h-[540px] sm:min-h-[620px] xl:h-full">
                                        <!-- Chat Header -->
                                        <div
                                            class="p-3 sm:p-4 px-4 sm:px-6 border-b border-gray-100 flex items-center justify-between bg-gray-50/50">
                                            <div class="flex items-center space-x-3">
                                                <i class="fa-solid fa-comments text-primary text-lg sm:text-xl"></i>
                                                <div>
                                                    <h4 class="font-bold text-xs text-gray-900">Diskusi &amp; Progres
                                                        Proyek
                                                    </h4>
                                                    <p class="text-[10px] text-gray-500">Seluruh riwayat chat tersimpan
                                                        sebagai bukti
                                                        kesepakatan proyek di Decor</p>
                                                </div>
                                            </div>
                                            <span
                                                class="text-[10px] bg-orange-100 text-primary font-bold px-2.5 py-1 rounded-full whitespace-nowrap">
                                                {{ $quotation->quotation_number ?? 'Belum ada penawaran' }}
                                                @if($quotation) &bull; {{ str_replace('_', ' ', $quotation->status) }}
                                                @endif
                                            </span>
                                        </div>

                                        <!-- Chat Body -->
                                        <div class="flex-1 p-3 sm:p-6 overflow-y-auto space-y-4 text-xs">
                                            @forelse($rfq->negotiations as $chat)
                                                @php
                                                    $isOwn = $chat->sender_id === auth()->id();
                                                    $isSystem = str_starts_with($chat->message, '[Sistem]');
                                                @endphp
                                                @if($isSystem)
                                                    <div class="flex justify-center">
                                                        <div
                                                            class="bg-amber-50 border border-amber-200/80 text-amber-800 px-4 py-2 rounded-xl text-[11px] font-medium text-center max-w-lg">
                                                            <i class="fa-solid fa-circle-info mr-1.5 text-amber-600"></i>
                                                            {{ trim(str_replace('[Sistem]', '', $chat->message)) }}
                                                            <span
                                                                class="block text-[9px] text-amber-600/80 mt-0.5">{{ $chat->created_at->format('d M Y H:i') }}</span>
                                                        </div>
                                                    </div>
                                                @elseif($isOwn)
                                                    <div
                                                        class="flex items-start space-x-2 sm:space-x-3 max-w-[88%] sm:max-w-xl ml-auto flex-row-reverse space-x-reverse">
                                                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->full_name ?? 'Saya') }}&background=B5733A&color=fff"
                                                            class="w-7 h-7 sm:w-8 sm:h-8 rounded-full">
                                                        <div
                                                            class="bg-primary text-white p-3 sm:p-4 rounded-xl rounded-tr-none space-y-1">
                                                            <p class="font-bold text-[11px] text-white">
                                                                {{ $chat->sender->full_name ?? 'Anda' }}
                                                                (Anda)</p>
                                                            <p class="text-white/95 whitespace-pre-line text-xs">
                                                                {{ $chat->message }}</p>
                                                            @if($chat->attachment_url)
                                                                <a href="{{ asset('storage/' . $chat->attachment_url) }}"
                                                                    target="_blank"
                                                                    class="text-[10px] underline text-white/90 block">Lihat
                                                                    lampiran</a>
                                                            @endif
                                                            <span
                                                                class="text-[9px] text-white/70 block text-right">{{ $chat->created_at->format('d M Y H:i') }}</span>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div
                                                        class="flex items-start space-x-2 sm:space-x-3 max-w-[88%] sm:max-w-xl">
                                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($chat->sender->full_name ?? $designerUser->full_name ?? 'Desainer') }}&background=FAF1E8&color=B5733A"
                                                            class="w-7 h-7 sm:w-8 sm:h-8 rounded-full border border-primary/20">
                                                        <div
                                                            class="bg-gray-100 p-3 sm:p-4 rounded-xl rounded-tl-none space-y-1">
                                                            <p class="font-bold text-[11px] text-gray-900">
                                                                {{ $chat->sender->full_name ?? 'Desainer' }} (Desainer)
                                                            </p>
                                                            <p class="text-gray-700 whitespace-pre-line text-xs">
                                                                {{ $chat->message }}</p>
                                                            @if($chat->attachment_url)
                                                                <a href="{{ asset('storage/' . $chat->attachment_url) }}"
                                                                    target="_blank"
                                                                    class="text-[10px] underline text-primary block">Lihat
                                                                    lampiran</a>
                                                            @endif
                                                            <span
                                                                class="text-[9px] text-gray-400 block text-right">{{ $chat->created_at->format('d M Y H:i') }}</span>
                                                        </div>
                                                    </div>
                                                @endif
                                            @empty
                                                <div class="h-full flex items-center justify-center py-8">
                                                    <div
                                                        class="bg-[#FAF8F6] border border-gray-100 rounded-2xl p-6 max-w-sm w-full text-center space-y-2.5">
                                                        <div
                                                            class="w-12 h-12 rounded-2xl bg-primary/10 text-primary flex items-center justify-center mx-auto">
                                                            <i class="fa-solid fa-comments text-xl"></i>
                                                        </div>
                                                        <h4 class="text-sm font-bold text-gray-900">Belum Ada Diskusi</h4>
                                                        <p class="text-xs text-gray-500">Mulai percakapan dengan desainer
                                                            untuk membahas detail
                                                            proyek atau sampel material.</p>
                                                    </div>
                                                </div>
                                            @endforelse

                                            @if($dpHeld)
                                                <div
                                                    class="p-3 bg-emerald-50 rounded-xl border border-emerald-200 text-center text-xs text-emerald-800 space-y-0.5">
                                                    <p class="font-bold"><i
                                                            class="fa-solid fa-lock text-emerald-600 mr-1.5"></i> PEMBAYARAN
                                                        DP
                                                        TERPROTEKSI DECOR</p>
                                                    <p class="text-[10px]">
                                                        Uang Muka Rp
                                                        {{ number_format((float) $order->escrow_balance, 0, ',', '.') }}
                                                        telah dibayar oleh {{ $designerUser->full_name ?? 'desainer' }} dan
                                                        ditahan aman oleh
                                                        sistem Decor.
                                                    </p>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Chat Input -->
                                        <form method="POST"
                                            action="{{ b2b_route('seller.b2b.negosiasi.message', $rfq) }}"
                                            enctype="multipart/form-data"
                                            class="p-3 sm:p-4 border-t border-gray-100 bg-white space-y-2">
                                            @csrf
                                            <div id="seller-file-preview"
                                                class="hidden items-center justify-between bg-primary/5 border border-primary/20 text-primary px-3 py-1.5 rounded-lg text-[11px] font-semibold">
                                                <span class="truncate flex items-center gap-1.5"><i
                                                        class="fa-solid fa-paperclip"></i> <span
                                                        id="seller-file-name"></span></span>
                                                <button type="button" onclick="clearSellerFile()"
                                                    class="text-gray-400 hover:text-red-500 ml-2"><i
                                                        class="fa-solid fa-xmark"></i></button>
                                            </div>
                                            <div
                                                class="flex items-center gap-2 bg-gray-50 border border-gray-200 rounded-xl px-2.5 py-1.5 focus-within:bg-white focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/10 transition-all">
                                                <label for="seller-attachment"
                                                    class="w-9 h-9 flex items-center justify-center text-gray-400 hover:text-primary hover:bg-gray-100 rounded-lg cursor-pointer transition-colors shrink-0"
                                                    title="Lampirkan file atau gambar">
                                                    <i class="fa-solid fa-paperclip"></i>
                                                </label>
                                                <input type="file" id="seller-attachment" name="attachment"
                                                    accept=".jpg,.jpeg,.png,.pdf,.dwg,.dxf" class="hidden"
                                                    onchange="showSellerFile(this)">
                                                <input type="text" name="message" required
                                                    placeholder="Tuliskan respon atau update proyek ke desainer..."
                                                    class="flex-1 bg-transparent border-none outline-none text-xs font-medium text-gray-800 placeholder:text-gray-400 h-9 px-1">
                                                <button type="submit"
                                                    class="h-9 bg-primary hover:bg-[#8C4E1E] text-white px-4 sm:px-5 rounded-lg font-semibold text-xs transition-all flex items-center gap-1.5 whitespace-nowrap shrink-0">
                                                    <span class="hidden sm:inline">Kirim</span> <i
                                                        class="fa-solid fa-paper-plane text-[10px]"></i>
                                                </button>
                                            </div>
                                        </form>
                                        <script>
                                            function showSellerFile(input) {
                                                const preview = document.getElementById('seller-file-preview');
                                                const nameEl = document.getElementById('seller-file-name');
                                                if (input.files && input.files[0]) {
                                                    nameEl.textContent = input.files[0].name;
                                                    preview.classList.remove('hidden');
                                                    preview.classList.add('flex');
                                                }
                                            }
                                            function clearSellerFile() {
                                                const input = document.getElementById('seller-attachment');
                                                const preview = document.getElementById('seller-file-preview');
                                                input.value = '';
                                                preview.classList.add('hidden');
                                                preview.classList.remove('flex');
                                            }
                                        </script>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="h-full flex flex-col items-center justify-center text-center py-14">
                                <div class="w-12 h-12 rounded-2xl bg-white border border-[#EAE0D5] text-primary/50 flex items-center justify-center mb-3 shadow-xs">
                                    <i class="fa-regular fa-comments text-lg"></i>
                                </div>
                                <h4 class="text-sm font-bold text-[#261911]">Belum Ada Diskusi</h4>
                                <p class="text-xs text-gray-500 mt-1 max-w-xs">Mulai percakapan dengan desainer terkait detail proyek atau sampel material.</p>
                            </div>
                        @endforelse
                    </div>

                    <!-- Unified Chat Input -->
                    <form method="POST" action="{{ b2b_route('seller.b2b.negosiasi.message', $rfq) }}"
                        enctype="multipart/form-data" class="px-5 py-4 border-t border-[#EAE0D5] bg-white space-y-2">
                        @csrf
                        <div id="seller-file-preview"
                            class="hidden items-center justify-between bg-[#FAF1E8] border border-primary/25 text-primary px-3 py-1.5 rounded-lg text-xs font-semibold">
                            <span class="truncate flex items-center gap-1.5"><i class="fa-solid fa-paperclip text-[10px]"></i> <span id="seller-file-name"></span></span>
                            <button type="button" onclick="clearSellerFile()" class="text-primary hover:text-red-500 ml-2 cursor-pointer">
                                <i class="fa-solid fa-xmark text-xs"></i>
                            </button>
                        </div>
                        <div class="flex items-center gap-2 bg-[#FCFAF7] focus-within:bg-white border border-[#E5DDD5] focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/15 rounded-2xl px-2.5 py-1.5 transition-all">
                            <label for="seller-attachment"
                                class="w-9 h-9 flex items-center justify-center text-gray-400 hover:text-primary hover:bg-[#FAF1E8] rounded-xl cursor-pointer transition-colors shrink-0"
                                title="Lampirkan file atau gambar">
                                <i class="fa-solid fa-paperclip text-sm"></i>
                            </label>
                            <input type="file" id="seller-attachment" name="attachment"
                                accept=".jpg,.jpeg,.png,.pdf,.dwg,.dxf" class="hidden" onchange="showSellerFile(this)">
                            <input type="text" name="message" required
                                placeholder="Tulis respons atau pembaruan proyek untuk desainer..."
                                class="flex-1 bg-transparent border-none outline-none text-[13px] font-normal text-gray-800 placeholder:text-xs placeholder:font-normal placeholder:text-gray-400/75 py-2 px-1" autocomplete="off">
                            <button type="submit"
                                class="w-9 h-9 bg-primary hover:bg-primary-dark text-white rounded-xl inline-flex items-center justify-center shadow-xs transition-colors shrink-0 cursor-pointer"
                                title="Kirim pesan">
                                <i class="fa-solid fa-paper-plane text-xs"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        const toggleBtn = document.getElementById('toggle-sidebar');
        const sidebar = document.getElementById('sidebar');
        const main = document.getElementById('main-content');
        const backdrop = document.getElementById('sidebar-backdrop');
        const closeBtns = document.querySelectorAll('.close-sidebar-btn');

        function toggleSidebar() {
            if (window.innerWidth < 1280) {
                sidebar.classList.toggle('sidebar-open');
                if (backdrop) backdrop.classList.toggle('hidden');
            } else {
                sidebar.classList.toggle('sidebar-hidden');
                main.classList.toggle('main-expanded');
            }
        }

        function closeSidebarMobile() {
            if (window.innerWidth < 1280) {
                sidebar.classList.remove('sidebar-open');
                if (backdrop) backdrop.classList.add('hidden');
            }
        }

        if (toggleBtn) toggleBtn.addEventListener('click', toggleSidebar);
        if (backdrop) backdrop.addEventListener('click', closeSidebarMobile);
        closeBtns.forEach(btn => btn.addEventListener('click', closeSidebarMobile));
    </script>
    <script>
        (function () {
            const toggleBtn = document.getElementById("toggle-sidebar");
            const sidebar = document.getElementById("sidebar");
            const main = document.getElementById("main-content");
            if (toggleBtn && !toggleBtn.dataset.sellerSidebarBound) {
                toggleBtn.dataset.sellerSidebarBound = "1";
                toggleBtn.addEventListener("click", function (e) {
                    e.stopImmediatePropagation();
                    if (window.innerWidth < 768) {
                        sidebar?.classList.toggle("sidebar-open");
                    } else {
                        sidebar?.classList.toggle("sidebar-hidden");
                        main?.classList.toggle("main-expanded");
                    }
                }, true);
            }
            main?.addEventListener("click", function (e) {
                if (window.innerWidth < 768 && sidebar?.classList.contains("sidebar-open") && !e.target.closest("#toggle-sidebar")) {
                    sidebar.classList.remove("sidebar-open");
                }
            });
        })();
    </script>
</body>

</html>
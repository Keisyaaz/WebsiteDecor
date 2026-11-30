<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR Seller - Edit Voucher</title>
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
            #sidebar.sidebar-hidden { transform: translateX(-100%); }
            #main-content.main-expanded { margin-left: 0 !important; }
        }
    </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

    @include('seller.partials.sidebar')

    @php
        $discType = old('discount_type', $voucher->discount_type);
        $rawDiscVal = is_numeric(old('discount_value', $voucher->discount_value)) ? max(1, (int) round((float) old('discount_value', $voucher->discount_value))) : '';
        $fmtDiscVal = $rawDiscVal !== '' ? ($discType === 'fixed' ? number_format($rawDiscVal, 0, ',', '.') : (string) min(100, $rawDiscVal)) : '';

        $rawMaxDisc = old('max_discount', $voucher->max_discount);
        $rawMaxDisc = (is_numeric($rawMaxDisc) && (float) $rawMaxDisc > 0) ? (int) round((float) $rawMaxDisc) : '';
        $fmtMaxDisc = $rawMaxDisc !== '' ? number_format($rawMaxDisc, 0, ',', '.') : '';

        $rawMinPurch = old('min_purchase', $voucher->min_purchase);
        $rawMinPurch = is_numeric($rawMinPurch) ? max(0, (int) round((float) $rawMinPurch)) : 0;
        $fmtMinPurch = $rawMinPurch > 0 ? number_format($rawMinPurch, 0, ',', '.') : '';

        $rawQuota = is_numeric(old('quota', $voucher->quota)) ? max(1, (int) old('quota', $voucher->quota)) : '';
        $startVal = old('start_date', date('Y-m-d\TH:i', strtotime($voucher->start_date)));
        $endVal = old('end_date', date('Y-m-d\TH:i', strtotime($voucher->end_date)));
    @endphp

    <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition min-h-screen">
        @include('seller.partials.header', ['title' => 'Edit Voucher'])

        <form action="{{ route('seller.vouchers.update', $voucher->id) }}" method="POST" id="voucherForm" class="flex-1 flex flex-col">
            @csrf
            @method('PUT')

            <div class="p-4 sm:p-6 lg:p-8 flex-1 max-w-7xl w-full space-y-6">

                <!-- Header Bar -->
                <div class="flex items-center gap-3.5">
                    <a href="{{ route('seller.vouchers.index') }}" aria-label="Kembali ke Kelola Voucher" title="Kembali ke Kelola Voucher"
                        class="w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-500 hover:border-primary hover:text-primary inline-flex items-center justify-center transition-colors shrink-0 shadow-sm">
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                    </a>
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-0.5">Kelola Voucher</p>
                        <h2 class="text-xl font-bold tracking-tight text-gray-900 leading-tight truncate">Edit Voucher: {{ $voucher->name }}</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Perbarui kode, besaran potongan, kuota, dan masa berlaku voucher promo.</p>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-xs space-y-1">
                        <p class="font-bold">Periksa kembali data yang diisi:</p>
                        <ul class="list-disc list-inside space-y-0.5 font-medium">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-12 gap-6 items-start">

                    <!-- KOLOM KIRI (8 KOLOM) -->
                    <div class="col-span-12 lg:col-span-8 space-y-6">

                        <!-- Card 1: Informasi & Potongan -->
                        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
                            <div class="pb-4 border-b border-gray-100">
                                <h3 class="text-sm font-bold text-gray-900">Informasi &amp; Potongan Harga</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Atur nama promo, kode voucher, serta jenis dan nominal diskon.</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label for="voucher_name" class="block text-xs font-semibold text-gray-700">Nama Voucher</label>
                                    <input id="voucher_name" type="text" name="name" value="{{ old('name', $voucher->name) }}" required
                                        placeholder="Contoh: Diskon 10% Koleksi Sofa"
                                        class="w-full h-10 bg-white border border-gray-200 rounded-lg px-3.5 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                </div>

                                <div class="space-y-1.5">
                                    <label for="voucher_code" class="block text-xs font-semibold text-gray-700">Kode Voucher</label>
                                    <input id="voucher_code" type="text" name="code" value="{{ old('code', $voucher->code) }}" required
                                        placeholder="Contoh: DECOR25OFF"
                                        class="w-full h-10 bg-white border border-gray-200 rounded-lg px-3.5 text-xs font-bold uppercase tracking-wider text-gray-900 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="space-y-1.5">
                                    <label for="discount_type" class="block text-xs font-semibold text-gray-700">Jenis Diskon</label>
                                    <div class="relative">
                                        <select id="discount_type" name="discount_type" required
                                            class="appearance-none w-full h-10 bg-white border border-gray-200 rounded-lg pl-3.5 pr-8 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors cursor-pointer">
                                            <option value="fixed" {{ $discType == 'fixed' ? 'selected' : '' }}>Potongan Rupiah (Rp)</option>
                                            <option value="percentage" {{ $discType == 'percentage' ? 'selected' : '' }}>Potongan Persen (%)</option>
                                        </select>
                                        <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                    </div>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="discount_value_display" class="block text-xs font-semibold text-gray-700">Nilai Diskon</label>
                                    <div class="relative">
                                        <span id="disc_prefix" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400 {{ $discType === 'fixed' ? '' : 'hidden' }}">Rp</span>
                                        <input id="discount_value_display" type="text" inputmode="numeric" autocomplete="off" required value="{{ $fmtDiscVal }}"
                                            placeholder="{{ $discType === 'fixed' ? '50.000' : '10' }}"
                                            class="w-full h-10 bg-white border border-gray-200 rounded-lg {{ $discType === 'fixed' ? 'pl-10 pr-3.5' : 'pl-3.5 pr-9' }} text-xs font-bold text-gray-900 tabular-nums focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                        <span id="disc_suffix" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400 {{ $discType === 'percentage' ? '' : 'hidden' }}">%</span>
                                        <input id="discount_value" type="hidden" name="discount_value" value="{{ $rawDiscVal }}">
                                    </div>
                                    <p id="disc_hint" class="text-[11px] text-gray-400">{{ $discType === 'percentage' ? 'Rentang 1% – 100%.' : 'Minimal Rp 1.' }}</p>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="max_discount_display" class="block text-xs font-semibold text-gray-700">Maks. Potongan <span class="text-gray-400 font-normal">(Opsional)</span></label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">Rp</span>
                                        <input id="max_discount_display" type="text" inputmode="numeric" autocomplete="off" value="{{ $fmtMaxDisc }}" placeholder="200.000"
                                            class="w-full h-10 bg-white border border-gray-200 rounded-lg pl-10 pr-3.5 text-xs font-bold text-gray-900 tabular-nums focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                        <input id="max_discount" type="hidden" name="max_discount" value="{{ $rawMaxDisc }}">
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                                <div class="space-y-1.5">
                                    <label for="min_purchase_display" class="block text-xs font-semibold text-gray-700">Minimal Pembelian</label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">Rp</span>
                                        <input id="min_purchase_display" type="text" inputmode="numeric" autocomplete="off" value="{{ $fmtMinPurch }}" placeholder="0 (tanpa minimal)"
                                            class="w-full h-10 bg-white border border-gray-200 rounded-lg pl-10 pr-3.5 text-xs font-bold text-gray-900 tabular-nums focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                        <input id="min_purchase" type="hidden" name="min_purchase" value="{{ $rawMinPurch }}">
                                    </div>
                                    <p class="text-[11px] text-gray-400">Kosongkan jika berlaku tanpa minimal belanja.</p>
                                </div>

                                <div class="space-y-1.5">
                                    <label for="quota" class="block text-xs font-semibold text-gray-700">Kuota Voucher</label>
                                    <div class="relative">
                                        <input id="quota" type="text" inputmode="numeric" autocomplete="off" name="quota" required value="{{ $rawQuota }}" placeholder="20"
                                            class="w-full h-10 bg-white border border-gray-200 rounded-lg pl-3.5 pr-16 text-xs font-bold text-gray-900 tabular-nums focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-medium text-gray-400">voucher</span>
                                    </div>
                                    <p class="text-[11px] text-gray-400">Minimal 1 kuota pemakaian.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Masa Berlaku -->
                        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
                            <div class="pb-4 border-b border-gray-100">
                                <h3 class="text-sm font-bold text-gray-900">Masa Berlaku Voucher</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Tentukan tanggal dan waktu mulai serta berakhirnya promo.</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="space-y-1.5">
                                    <label for="start_date" class="block text-xs font-semibold text-gray-700">Tanggal &amp; Waktu Mulai</label>
                                    <input id="start_date" type="datetime-local" name="start_date" value="{{ $startVal }}" required
                                        class="w-full h-10 bg-white border border-gray-200 rounded-lg px-3.5 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                </div>

                                <div class="space-y-1.5">
                                    <label for="end_date" class="block text-xs font-semibold text-gray-700">Tanggal &amp; Waktu Berakhir</label>
                                    <input id="end_date" type="datetime-local" name="end_date" value="{{ $endVal }}" required
                                        class="w-full h-10 bg-white border border-gray-200 rounded-lg px-3.5 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- KOLOM KANAN STICKY (4 KOLOM: LIVE PREVIEW & AKSI) -->
                    <div class="col-span-12 lg:col-span-4 lg:sticky lg:top-24 space-y-6">

                        <!-- Card 1: Pratinjau Voucher -->
                        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
                            <div class="flex items-center justify-between">
                                <h3 class="text-sm font-bold text-gray-900">Pratinjau Voucher</h3>
                                <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border bg-amber-50 text-primary border-amber-200" id="preview_code">{{ strtoupper($voucher->code) }}</span>
                            </div>

                            <div class="rounded-xl border border-dashed border-primary/40 bg-[#FAF8F6] p-4 space-y-2.5">
                                <p class="text-xs font-semibold text-gray-600 truncate" id="preview_name">{{ $voucher->name }}</p>
                                <p class="text-2xl font-bold text-primary tracking-tight tabular-nums leading-none" id="preview_discount">
                                    {{ $discType === 'percentage' ? ($rawDiscVal . '% OFF') : ('Rp ' . number_format((int) $rawDiscVal, 0, ',', '.') . ' OFF') }}
                                </p>
                                <div class="pt-2 border-t border-gray-200/80 space-y-1 text-[11px] text-gray-500">
                                    <p id="preview_min">{{ $rawMinPurch > 0 ? 'Min. belanja Rp ' . number_format($rawMinPurch, 0, ',', '.') : 'Tanpa minimal belanja' }}</p>
                                    <p id="preview_quota">Kuota: <strong class="text-gray-700">{{ $rawQuota }} voucher</strong></p>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Simpan -->
                        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Simpan Perubahan</h3>
                                <p class="text-xs text-gray-500 mt-1">Perubahan voucher akan langsung berlaku untuk transaksi pelanggan berikutnya.</p>
                            </div>

                            <div class="space-y-2.5 pt-1">
                                <button type="submit"
                                    class="w-full h-10 bg-primary hover:bg-primary-dark text-white rounded-lg text-xs font-bold inline-flex items-center justify-center gap-2 transition-colors">
                                    <i class="fa-solid fa-check"></i>
                                    <span>Simpan Perubahan</span>
                                </button>
                                <a href="{{ route('seller.vouchers.index') }}"
                                    class="w-full h-10 border border-gray-200 hover:border-primary hover:text-primary text-gray-600 rounded-lg text-xs font-semibold inline-flex items-center justify-center transition-colors">
                                    Batal
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        @include('partials.footer')
    </main>

    <script>
        (function() {
            const nameInput = document.getElementById('voucher_name');
            const codeInput = document.getElementById('voucher_code');
            const typeSelect = document.getElementById('discount_type');
            const discDisplay = document.getElementById('discount_value_display');
            const discHidden = document.getElementById('discount_value');
            const discPrefix = document.getElementById('disc_prefix');
            const discSuffix = document.getElementById('disc_suffix');
            const discHint = document.getElementById('disc_hint');
            const maxDisplay = document.getElementById('max_discount_display');
            const maxHidden = document.getElementById('max_discount');
            const minDisplay = document.getElementById('min_purchase_display');
            const minHidden = document.getElementById('min_purchase');
            const quotaInput = document.getElementById('quota');

            const prevName = document.getElementById('preview_name');
            const prevCode = document.getElementById('preview_code');
            const prevDisc = document.getElementById('preview_discount');
            const prevMin = document.getElementById('preview_min');
            const prevQuota = document.getElementById('preview_quota');

            function fmt(digits) {
                return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            function syncPreview() {
                prevName.textContent = nameInput.value.trim() || 'Nama Voucher';
                prevCode.textContent = (codeInput.value.trim() || 'KODEVOUCHER').toUpperCase();
                const dVal = discHidden.value;
                if (typeSelect.value === 'percentage') {
                    prevDisc.textContent = (dVal || '0') + '% OFF';
                } else {
                    prevDisc.textContent = 'Rp ' + (dVal ? fmt(dVal) : '0') + ' OFF';
                }
                const mVal = parseInt(minHidden.value || '0', 10);
                prevMin.textContent = mVal > 0 ? ('Min. belanja Rp ' + fmt(String(mVal))) : 'Tanpa minimal belanja';
                prevQuota.innerHTML = 'Kuota: <strong class="text-gray-700">' + (quotaInput.value || '0') + ' voucher</strong>';
            }

            function applyDiscountTypeUI() {
                const isPct = typeSelect.value === 'percentage';
                discPrefix.classList.toggle('hidden', isPct);
                discSuffix.classList.toggle('hidden', !isPct);
                discDisplay.classList.toggle('pl-10', !isPct);
                discDisplay.classList.toggle('pr-3.5', !isPct);
                discDisplay.classList.toggle('pl-3.5', isPct);
                discDisplay.classList.toggle('pr-9', isPct);
                discDisplay.placeholder = isPct ? '10' : '50.000';
                discHint.textContent = isPct ? 'Rentang 1% – 100%.' : 'Minimal Rp 1.';

                let digits = discDisplay.value.replace(/\D/g, '').replace(/^0+/, '');
                if (isPct && digits && parseInt(digits, 10) > 100) digits = '100';
                discHidden.value = digits;
                discDisplay.value = digits ? (isPct ? digits : fmt(digits)) : '';
                syncPreview();
            }

            typeSelect.addEventListener('change', applyDiscountTypeUI);

            discDisplay.addEventListener('input', function() {
                const isPct = typeSelect.value === 'percentage';
                let digits = this.value.replace(/\D/g, '').replace(/^0+/, '');
                if (isPct && digits && parseInt(digits, 10) > 100) digits = '100';
                discHidden.value = digits;
                this.value = digits ? (isPct ? digits : fmt(digits)) : '';
                this.setCustomValidity('');
                syncPreview();
            });

            maxDisplay.addEventListener('input', function() {
                const digits = this.value.replace(/\D/g, '').replace(/^0+/, '');
                maxHidden.value = digits;
                this.value = digits ? fmt(digits) : '';
            });

            minDisplay.addEventListener('input', function() {
                const digits = this.value.replace(/\D/g, '').replace(/^0+/, '');
                minHidden.value = digits || '0';
                this.value = digits ? fmt(digits) : '';
                syncPreview();
            });

            quotaInput.addEventListener('input', function() {
                const digits = this.value.replace(/\D/g, '').replace(/^0+/, '');
                this.value = digits;
                this.setCustomValidity('');
                syncPreview();
            });

            nameInput.addEventListener('input', syncPreview);
            codeInput.addEventListener('input', function() {
                this.value = this.value.toUpperCase().replace(/\s+/g, '');
                syncPreview();
            });

            document.getElementById('voucherForm').addEventListener('submit', function(e) {
                const dVal = parseInt(discHidden.value || '0', 10);
                const qVal = parseInt(quotaInput.value || '0', 10);
                if (!dVal || dVal < 1) {
                    e.preventDefault();
                    discDisplay.setCustomValidity('Nilai diskon minimal 1.');
                    discDisplay.reportValidity();
                    return;
                }
                if (!qVal || qVal < 1) {
                    e.preventDefault();
                    quotaInput.setCustomValidity('Kuota voucher minimal 1.');
                    quotaInput.reportValidity();
                }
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

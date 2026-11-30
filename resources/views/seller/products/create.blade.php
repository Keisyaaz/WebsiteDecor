<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR Seller - Tambah Produk Baru</title>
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

    <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition min-h-screen">

        @include('seller.partials.header', ['title' => 'Tambah Produk'])

        <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col">
            @csrf

            <div class="p-4 sm:p-6 lg:p-8 flex-1 max-w-7xl w-full space-y-6">

                <!-- Header Bar -->
                <div class="flex items-center gap-3.5">
                    <a href="{{ route('seller.products.index') }}" aria-label="Kembali ke Kelola Produk" title="Kembali ke Kelola Produk"
                        class="w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-500 hover:border-primary hover:text-primary inline-flex items-center justify-center transition-colors shrink-0 shadow-sm">
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                    </a>
                    <div>
                        <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-0.5">Kelola Produk</p>
                        <h2 class="text-xl font-bold tracking-tight text-gray-900 leading-tight">Tambah Produk Baru</h2>
                        <p class="text-xs text-gray-500 mt-0.5">Lengkapi detail, harga, dan foto produk untuk ditambahkan ke katalog toko Anda.</p>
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

                    <!-- KOLOM KIRI (8 KOLOM: DETAIL & GALERI) -->
                    <div class="col-span-12 lg:col-span-8 space-y-6">

                        <!-- Card 1: Informasi Produk & Deskripsi -->
                        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
                            <div class="pb-4 border-b border-gray-100">
                                <h3 class="text-sm font-bold text-gray-900">Informasi Produk</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Detail utama yang tampil di halaman katalog pelanggan.</p>
                            </div>

                            <div class="space-y-4">
                                <div class="space-y-1.5">
                                    <label for="name" class="block text-xs font-semibold text-gray-700">Nama Produk</label>
                                    <input id="name" type="text" name="name" required value="{{ old('name') }}"
                                        placeholder="Contoh: Kursi Makan Kayu Oak Minimalis"
                                        class="w-full h-10 bg-white border border-gray-200 rounded-lg px-3.5 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div class="space-y-1.5">
                                        <label for="category_id" class="block text-xs font-semibold text-gray-700">Kategori</label>
                                        <div class="relative">
                                            <select id="category_id" name="category_id" required
                                                class="appearance-none w-full h-10 bg-white border border-gray-200 rounded-lg pl-3.5 pr-8 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors cursor-pointer">
                                                <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Pilih Kategori</option>
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                                @endforeach
                                            </select>
                                            <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                        </div>
                                    </div>

                                    <div class="space-y-1.5">
                                        <label for="style" class="block text-xs font-semibold text-gray-700">Gaya Desain</label>
                                        <div class="relative">
                                            <select id="style" name="style" required
                                                class="appearance-none w-full h-10 bg-white border border-gray-200 rounded-lg pl-3.5 pr-8 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors cursor-pointer">
                                                <option value="" disabled {{ old('style') ? '' : 'selected' }}>Pilih Gaya Desain</option>
                                                @foreach($styles as $style)
                                                    <option value="{{ $style }}" {{ old('style') == $style ? 'selected' : '' }}>{{ $style }}</option>
                                                @endforeach
                                            </select>
                                            <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                        </div>
                                        <p class="text-[11px] text-gray-400">Membantu pencocokan rekomendasi gaya.</p>
                                    </div>

                                    <div class="space-y-1.5">
                                        <label for="material" class="block text-xs font-semibold text-gray-700">Material Utama</label>
                                        <div class="relative">
                                            <select id="material" name="material" required
                                                class="appearance-none w-full h-10 bg-white border border-gray-200 rounded-lg pl-3.5 pr-8 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors cursor-pointer">
                                                <option value="" disabled {{ old('material') ? '' : 'selected' }}>Pilih Material</option>
                                                @foreach($materials as $material)
                                                    <option value="{{ $material }}" {{ old('material') == $material ? 'selected' : '' }}>{{ $material }}</option>
                                                @endforeach
                                            </select>
                                            <i class="fa-solid fa-chevron-down text-[10px] text-gray-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-1.5 pt-1">
                                    <label for="description" class="block text-xs font-semibold text-gray-700">Deskripsi Produk</label>
                                    <textarea id="description" name="description" rows="5" required
                                        placeholder="Jelaskan ukuran, keunggulan bahan, finishing, serta perawatan produk..."
                                        class="w-full bg-white border border-gray-200 rounded-lg p-3.5 text-xs font-medium text-gray-700 leading-relaxed focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">{{ old('description') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Galeri Foto Produk -->
                        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
                            <div class="pb-4 border-b border-gray-100">
                                <h3 class="text-sm font-bold text-gray-900">Galeri Foto Produk</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Unggah satu atau beberapa foto berkualitas baik (PNG/JPG). Foto pertama akan menjadi foto utama.</p>
                            </div>

                            <input type="file" name="images[]" id="file-upload" class="hidden" accept="image/png, image/jpeg, image/jpg" multiple onchange="previewImages(event)">

                            <div onclick="document.getElementById('file-upload').click()"
                                class="border-2 border-dashed border-gray-200 hover:border-primary bg-[#FAF8F6]/70 hover:bg-primary/5 rounded-xl p-8 text-center space-y-2.5 transition-colors cursor-pointer group">
                                <div class="w-11 h-11 rounded-xl bg-white border border-gray-100 text-primary flex items-center justify-center mx-auto shadow-sm">
                                    <i class="fa-solid fa-cloud-arrow-up text-base"></i>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-gray-800 group-hover:text-primary transition-colors">Klik untuk mengunggah foto produk</p>
                                    <p class="text-[11px] text-gray-400 mt-0.5">Format PNG atau JPG, bisa memilih beberapa foto sekaligus.</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5 hidden" id="preview-container"></div>
                        </div>
                    </div>

                    <!-- KOLOM KANAN (4 KOLOM STICKY: HARGA, STOK & AKSI) -->
                    <div class="col-span-12 lg:col-span-4 lg:sticky lg:top-24 space-y-6">

                        <!-- Card: Harga & Stok -->
                        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
                            <div class="pb-4 border-b border-gray-100">
                                <h3 class="text-sm font-bold text-gray-900">Harga &amp; Inventaris</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Atur harga jual dan jumlah stok awal.</p>
                            </div>

                            <div class="space-y-4">
                                @php
                                    $oldPrice = old('price');
                                    $rawPrice = is_numeric($oldPrice) && (int) $oldPrice >= 1 ? (int) $oldPrice : '';
                                    $formattedPrice = $rawPrice !== '' ? number_format($rawPrice, 0, ',', '.') : '';
                                    $oldStock = old('stock');
                                    $rawStock = is_numeric($oldStock) && (int) $oldStock >= 1 ? (int) $oldStock : '';
                                @endphp
                                <div class="space-y-1.5">
                                    <label for="price_display" class="block text-xs font-semibold text-gray-700">Harga Produk</label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-bold text-gray-400">Rp</span>
                                        <input id="price_display" type="text" inputmode="numeric" autocomplete="off" required value="{{ $formattedPrice }}" placeholder="150.000"
                                            class="w-full h-10 bg-white border @error('price') border-red-500 @else border-gray-200 @enderror rounded-lg pl-10 pr-3.5 text-xs font-bold text-gray-900 tabular-nums focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                        <input id="price" type="hidden" name="price" value="{{ $rawPrice }}">
                                    </div>
                                    <p class="text-[11px] text-gray-400">Minimal Rp 1, otomatis terformat dengan titik ribuan.</p>
                                    @error('price')
                                        <p class="text-red-500 text-xs font-medium mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="space-y-1.5">
                                    <label for="stock" class="block text-xs font-semibold text-gray-700">Stok Tersedia</label>
                                    <div class="relative">
                                        <input id="stock" type="text" inputmode="numeric" autocomplete="off" name="stock" required value="{{ $rawStock }}" placeholder="10"
                                            class="w-full h-10 bg-white border border-gray-200 rounded-lg pl-3.5 pr-12 text-xs font-bold text-gray-900 tabular-nums focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-medium text-gray-400">unit</span>
                                    </div>
                                    <p class="text-[11px] text-gray-400">Minimal 1 unit.</p>
                                </div>
                            </div>
                        </div>

                        <!-- Card: Publikasi -->
                        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Publikasi Produk</h3>
                                <p class="text-xs text-gray-500 mt-1">Produk akan diproses dan ditampilkan di katalog setelah diajukan.</p>
                            </div>

                            <div class="space-y-2.5 pt-1">
                                <button type="submit"
                                    class="w-full h-10 bg-primary hover:bg-primary-dark text-white rounded-lg text-xs font-bold inline-flex items-center justify-center gap-2 transition-colors">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    <span>Simpan &amp; Terbitkan</span>
                                </button>
                                <a href="{{ route('seller.products.index') }}"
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
        function previewImages(event) {
            const input = event.target;
            const container = document.getElementById('preview-container');
            container.innerHTML = '';

            if (input.files && input.files.length > 0) {
                container.classList.remove('hidden');
                Array.from(input.files).forEach((file, index) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        div.className = `aspect-square rounded-xl border ${index === 0 ? 'border-primary ring-2 ring-primary/15' : 'border-gray-200'} p-1 relative bg-white`;

                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'w-full h-full object-cover rounded-lg';
                        div.appendChild(img);

                        if (index === 0) {
                            const badge = document.createElement('span');
                            badge.className = 'absolute top-2 left-2 inline-flex items-center justify-center px-1.5 py-0.5 rounded text-[8.5px] font-bold uppercase tracking-wider leading-tight border bg-amber-50/95 text-primary border-amber-200 backdrop-blur-sm';
                            badge.innerText = 'UTAMA';
                            div.appendChild(badge);
                        }

                        container.appendChild(div);
                    };
                    reader.readAsDataURL(file);
                });
            } else {
                container.classList.add('hidden');
            }
        }

        (function() {
            const priceDisplay = document.getElementById('price_display');
            const priceHidden = document.getElementById('price');
            const stockInput = document.getElementById('stock');

            function formatRibuan(digits) {
                return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }

            if (priceDisplay && priceHidden) {
                priceDisplay.addEventListener('input', function() {
                    const digits = this.value.replace(/\D/g, '').replace(/^0+/, '');
                    priceHidden.value = digits;
                    this.value = digits ? formatRibuan(digits) : '';
                    this.setCustomValidity('');
                });
            }

            if (stockInput) {
                stockInput.addEventListener('input', function() {
                    const digits = this.value.replace(/\D/g, '').replace(/^0+/, '');
                    this.value = digits;
                    this.setCustomValidity('');
                });
            }

            const form = priceHidden?.closest('form');
            if (form) {
                form.addEventListener('submit', function(e) {
                    const pVal = parseInt(priceHidden?.value || '0', 10);
                    const sVal = parseInt(stockInput?.value || '0', 10);
                    if (!pVal || pVal < 1) {
                        e.preventDefault();
                        priceDisplay.setCustomValidity('Harga produk minimal Rp 1.');
                        priceDisplay.reportValidity();
                        return;
                    }
                    if (!sVal || sVal < 1) {
                        e.preventDefault();
                        stockInput.setCustomValidity('Stok tersedia minimal 1 unit.');
                        stockInput.reportValidity();
                    }
                });
            }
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

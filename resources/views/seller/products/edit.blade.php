<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR Seller - Edit Produk</title>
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
        $statusBadge = match($product->status) {
            'approved' => ['label' => 'APPROVED', 'class' => 'bg-green-50 text-green-600 border-green-200'],
            'rejected' => ['label' => 'REJECTED', 'class' => 'bg-red-50 text-red-600 border-red-200'],
            default => ['label' => 'PENDING', 'class' => 'bg-amber-50 text-amber-600 border-amber-200'],
        };
        $cleanPrice = old('price', $product->price);
        $rawPrice = is_numeric($cleanPrice) ? max(1, (int) round((float) $cleanPrice)) : '';
        $formattedPrice = $rawPrice !== '' ? number_format($rawPrice, 0, ',', '.') : '';
        $cleanStock = old('stock', $product->stock);
        $rawStock = is_numeric($cleanStock) ? max(1, (int) $cleanStock) : '';
    @endphp

    <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition min-h-screen">

        @include('seller.partials.header', ['title' => 'Edit Produk'])

        <form action="{{ route('seller.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col">
            @csrf
            @method('PUT')

            <div class="p-4 sm:p-6 lg:p-8 flex-1 max-w-7xl w-full space-y-6">

                <!-- Header Bar -->
                <div class="flex items-center gap-3.5">
                    <a href="{{ route('seller.products.index') }}" aria-label="Kembali ke Kelola Produk" title="Kembali ke Kelola Produk"
                        class="w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-500 hover:border-primary hover:text-primary inline-flex items-center justify-center transition-colors shrink-0 shadow-sm">
                        <i class="fa-solid fa-arrow-left text-xs"></i>
                    </a>
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-0.5">Kelola Produk</p>
                        <div class="flex flex-wrap items-center gap-2.5">
                            <h2 class="text-xl font-bold tracking-tight text-gray-900 leading-tight truncate">Edit Produk: {{ $product->name }}</h2>
                            <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $statusBadge['class'] }}">
                                {{ $statusBadge['label'] }}
                            </span>
                        </div>
                        <p class="text-xs text-gray-500 mt-0.5">Perbarui informasi, harga, stok, dan galeri foto produk toko Anda.</p>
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
                                    <input id="name" type="text" name="name" required value="{{ old('name', $product->name) }}"
                                        placeholder="Contoh: Sofa Minimalis Kayu Jati 3 Dudukan"
                                        class="w-full h-10 bg-white border border-gray-200 rounded-lg px-3.5 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div class="space-y-1.5">
                                        <label for="category_id" class="block text-xs font-semibold text-gray-700">Kategori</label>
                                        <div class="relative">
                                            <select id="category_id" name="category_id" required
                                                class="appearance-none w-full h-10 bg-white border border-gray-200 rounded-lg pl-3.5 pr-8 text-xs font-medium text-gray-800 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors cursor-pointer">
                                                @foreach($categories as $cat)
                                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                                        {{ $cat->name }}
                                                    </option>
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
                                                @foreach($styles as $style)
                                                    <option value="{{ $style }}" {{ old('style', $product->style) == $style ? 'selected' : '' }}>
                                                        {{ $style }}
                                                    </option>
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
                                                <option value="" disabled>Pilih Material</option>
                                                @foreach($materials as $material)
                                                    <option value="{{ $material }}" {{ old('material', $product->material) == $material ? 'selected' : '' }}>
                                                        {{ $material }}
                                                    </option>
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
                                        class="w-full bg-white border border-gray-200 rounded-lg p-3.5 text-xs font-medium text-gray-700 leading-relaxed focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-colors">{{ old('description', $product->description) }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Galeri Foto Produk -->
                        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
                            <div class="pb-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h3 class="text-sm font-bold text-gray-900">Galeri Foto Produk</h3>
                                    <p class="text-xs text-gray-500 mt-0.5">Format PNG atau JPG. Foto pertama otomatis menjadi foto utama.</p>
                                </div>
                                <button type="button" onclick="document.getElementById('file-upload').click()"
                                    class="h-9 px-3.5 rounded-lg border border-gray-200 text-xs font-semibold text-gray-700 hover:border-primary hover:text-primary inline-flex items-center gap-1.5 transition-colors">
                                    <i class="fa-solid fa-plus text-[10px]"></i>
                                    <span>Tambah Foto</span>
                                </button>
                            </div>

                            <input type="file" name="images[]" id="file-upload" class="hidden" accept="image/png, image/jpeg, image/jpg" multiple onchange="previewImages(event)">
                            <div id="deleted-images-container"></div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5" id="preview-container">
                                @foreach($product->images as $index => $image)
                                    <div class="aspect-square rounded-xl border {{ $index === 0 ? 'border-primary ring-2 ring-primary/15' : 'border-gray-200' }} p-1 relative bg-white server-preview" id="server-img-{{ $image->id }}">
                                        <img src="{{ asset($image->img_url) }}" alt="{{ $product->name }}" class="w-full h-full object-cover rounded-lg">
                                        @if($index === 0)
                                            <span class="absolute top-2 left-2 inline-flex items-center justify-center px-1.5 py-0.5 rounded text-[8.5px] font-bold uppercase tracking-wider leading-tight border bg-amber-50/95 text-primary border-amber-200 backdrop-blur-sm">UTAMA</span>
                                        @endif
                                        <button type="button" onclick="removeImage({{ $image->id }}, this)" aria-label="Hapus foto" title="Hapus foto"
                                            class="absolute top-2 right-2 w-6 h-6 rounded-lg bg-white/95 border border-red-200 text-red-600 hover:bg-red-600 hover:text-white inline-flex items-center justify-center text-[10px] transition-colors shadow-sm">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                @endforeach

                                <button type="button" onclick="document.getElementById('file-upload').click()" id="upload-button"
                                    class="aspect-square rounded-xl border-2 border-dashed border-gray-200 hover:border-primary bg-[#FAF8F6]/70 hover:bg-primary/5 flex flex-col items-center justify-center text-gray-400 hover:text-primary transition-colors cursor-pointer p-3 text-center">
                                    <i class="fa-solid fa-cloud-arrow-up text-lg mb-1.5"></i>
                                    <span class="text-xs font-semibold">Unggah Foto</span>
                                    <span class="text-[11px] text-gray-400 mt-0.5">PNG / JPG</span>
                                </button>
                            </div>

                            <p class="text-[11px] text-gray-400">Foto baru akan ditambahkan ke galeri setelah Anda menekan Simpan Perubahan. Klik ikon silang untuk menghapus foto lama.</p>
                        </div>
                    </div>

                    <!-- KOLOM KANAN (4 KOLOM STICKY: HARGA, STOK & AKSI) -->
                    <div class="col-span-12 lg:col-span-4 lg:sticky lg:top-24 space-y-6">

                        <!-- Card: Harga & Stok -->
                        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
                            <div class="pb-4 border-b border-gray-100">
                                <h3 class="text-sm font-bold text-gray-900">Harga &amp; Inventaris</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Atur harga jual dan ketersediaan stok.</p>
                            </div>

                            <div class="space-y-4">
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

                        <!-- Card: Simpan Perubahan -->
                        <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-4">
                            <div>
                                <h3 class="text-sm font-bold text-gray-900">Simpan Perubahan</h3>
                                <p class="text-xs text-gray-500 mt-1">Pastikan seluruh detail dan foto produk sudah sesuai sebelum menyimpan.</p>
                            </div>

                            <div class="space-y-2.5 pt-1">
                                <button type="submit"
                                    class="w-full h-10 bg-primary hover:bg-primary-dark text-white rounded-lg text-xs font-bold inline-flex items-center justify-center gap-2 transition-colors">
                                    <i class="fa-solid fa-check"></i>
                                    <span>Simpan Perubahan</span>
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
        function removeImage(id, btn) {
            if (confirm('Yakin ingin menghapus foto ini?')) {
                const imgContainer = document.getElementById('server-img-' + id);
                if (imgContainer) imgContainer.style.display = 'none';

                const container = document.getElementById('deleted-images-container');
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'delete_images[]';
                input.value = id;
                container.appendChild(input);
            }
        }

        function previewImages(event) {
            const input = event.target;
            const container = document.getElementById('preview-container');
            const uploadBtn = document.getElementById('upload-button');

            container.querySelectorAll('div.new-preview').forEach(el => el.remove());

            if (input.files && input.files.length > 0) {
                const hasMainBadge = Array.from(container.querySelectorAll('.server-preview'))
                    .some(el => el.style.display !== 'none' && el.innerHTML.includes('UTAMA'));

                Array.from(input.files).forEach((file, index) => {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const div = document.createElement('div');
                        const isMain = !hasMainBadge && index === 0;

                        div.className = `aspect-square rounded-xl border ${isMain ? 'border-primary ring-2 ring-primary/15' : 'border-gray-200'} p-1 relative bg-white new-preview`;

                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'w-full h-full object-cover rounded-lg';
                        div.appendChild(img);

                        if (isMain) {
                            const badge = document.createElement('span');
                            badge.className = 'absolute top-2 left-2 inline-flex items-center justify-center px-1.5 py-0.5 rounded text-[8.5px] font-bold uppercase tracking-wider leading-tight border bg-amber-50/95 text-primary border-amber-200 backdrop-blur-sm';
                            badge.innerText = 'UTAMA';
                            div.appendChild(badge);
                        }

                        container.insertBefore(div, uploadBtn);
                    };
                    reader.readAsDataURL(file);
                });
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

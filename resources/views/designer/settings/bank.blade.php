<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Decor Designer - Bank & Payout</title>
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
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { background-color: #F8F6F4; font-family: 'Plus Jakarta Sans', sans-serif; }

        .sidebar-transition { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }

        @media (max-width: 767px) {
            #sidebar { transform: translateX(-100%); }
            #sidebar.sidebar-open { transform: translateX(0); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.2); }
            #main-content { margin-left: 0 !important; }
        }
        @media (min-width: 768px) {
            #sidebar.sidebar-hidden, #sidebar.sidebar-closed { transform: translateX(-100%); }
            #main-content.main-expanded, #main-content.main-full { margin-left: 0 !important; }
        }

        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-thumb { background: #B5733A; border-radius: 10px; }

        .field-label { display: block; font-size: 0.75rem; line-height: 1rem; font-weight: 600; color: #374151; margin-bottom: 0.5rem; }
        .field-input { width: 100%; background: #fff; border: 1px solid #E5E7EB; border-radius: 0.75rem; padding: 0 1rem; height: 2.75rem; font-size: 0.875rem; font-weight: 500; color: #1F2937; outline: none; transition: border-color .2s; }
        .field-input:focus { border-color: #B5733A; box-shadow: 0 0 0 3px rgba(181, 115, 58, 0.12); }
        .field-input.has-error { border-color: #F87171; }
        .tab-link { display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 0.25rem; margin-right: 2rem; font-size: 0.75rem; font-weight: 700; letter-spacing: .05em; text-transform: uppercase; border-bottom: 2px solid transparent; color: #9CA3AF; }
        .tab-link:hover { color: #B5733A; }
        .tab-link.tab-active { color: #B5733A; border-bottom-color: #B5733A; }
    </style>
</head>
<body class="text-gray-800">

    @include('designer.partials.sidebar')

    <main id="main-content" class="ml-0 md:ml-64 flex flex-col min-h-screen sidebar-transition">
        <form id="bank-settings-form" action="{{ route('designer.settings.bank.update') }}" method="POST" enctype="multipart/form-data" class="flex-1 flex flex-col min-w-0">
            @csrf

            @include('designer.partials.header', [
                'title' => 'Settings',
                'extra_action' => '<button type="submit" form="bank-settings-form" class="bg-white text-primary h-9 px-4 sm:px-6 rounded-xl text-[10px] font-bold uppercase tracking-widest shadow-sm hover:bg-white/90 transition-all">Save Changes</button>',
            ])

            <div class="flex-1 p-4 sm:p-6 lg:p-8">
                <div class="max-w-6xl mx-auto space-y-6">

                    <!-- Judul Halaman -->
                    <div>
                        <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-0.5">Settings</p>
                        <h1 class="text-2xl font-bold text-gray-900 tracking-tight leading-tight">Bank &amp; Payout</h1>
                        <p class="text-xs text-gray-500 mt-1">Rekening penerimaan pembayaran dan tanda tangan untuk dokumen resmi.</p>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl text-xs">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl text-xs space-y-1">
                            @foreach($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <!-- TAB NAVIGATION -->
                    <div class="border-b border-gray-200">
                        <nav class="flex flex-wrap">
                            <a href="{{ route('designer.settings') }}" class="tab-link">Studio Info</a>
                            <a href="{{ route('designer.settings.bank') }}" class="tab-link tab-active">Bank &amp; Payout</a>
                        </nav>
                    </div>

                    <!-- BANK ACCOUNT -->
                    <section class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
                        <h2 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                            <i class="fa-solid fa-building-columns text-primary text-xs"></i> Primary Bank Account
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label for="bank_name" class="field-label">Bank Name</label>
                                <input type="text" id="bank_name" name="bank_name" value="{{ old('bank_name', $designer->bank_name) }}" placeholder="e.g. BCA, Mandiri, BNI" class="field-input @error('bank_name') has-error @enderror">
                                @error('bank_name') <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label for="account_number" class="field-label">Account Number <span class="text-red-500">*</span></label>
                                <input type="text" id="account_number" name="account_number" value="{{ old('account_number', $designer->account_number) }}" placeholder="e.g. 8820xxxxxx" class="field-input @error('account_number') has-error @enderror">
                                @error('account_number') <p class="text-[11px] text-red-500 font-medium mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </section>

                    <!-- SIGNATURE -->
                    <section class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm space-y-5">
                        <div>
                            <h2 class="text-sm font-bold text-gray-900 flex items-center gap-2">
                                <i class="fa-solid fa-signature text-primary text-xs"></i> Digital Signature
                            </h2>
                            <p class="text-[11px] text-gray-500 mt-1">Dipakai pada invoice dan dokumen resmi studio.</p>
                        </div>

                        <label class="h-48 border-2 border-dashed border-gray-200 rounded-xl flex flex-col items-center justify-center gap-4 hover:border-primary transition-all cursor-pointer group bg-gray-50/40 relative overflow-hidden">
                            <input type="file" name="digital_signature" class="hidden" accept="image/*" onchange="previewImage(this, 'signature-preview')">

                            <img id="signature-preview" src="{{ $designer->digital_signature ? asset('storage/' . $designer->digital_signature) : '' }}" class="h-full w-auto object-contain {{ $designer->digital_signature ? '' : 'hidden' }}" alt="Tanda tangan studio">

                            <div id="signature-placeholder" class="flex flex-col items-center justify-center gap-3 {{ $designer->digital_signature ? 'hidden' : '' }}">
                                <div class="w-12 h-12 bg-white rounded-xl border border-gray-100 flex items-center justify-center text-gray-400 group-hover:text-primary transition-all">
                                    <i class="fa-solid fa-signature text-lg"></i>
                                </div>
                                <div class="text-center">
                                    <p class="text-xs font-semibold text-gray-600">Unggah tanda tangan studio</p>
                                    <p class="text-[11px] text-gray-400 mt-0.5">PNG atau JPG, maksimal 2MB</p>
                                </div>
                            </div>
                        </label>
                    </section>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="h-10 px-5 bg-primary hover:bg-primary-dark text-white rounded-xl text-xs font-semibold shadow-sm transition-colors inline-flex items-center gap-2">
                            <i class="fa-solid fa-floppy-disk text-[11px]"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>

        @include('partials.footer')
    </main>

    <script>
        (function() {
            const sidebar = document.getElementById('sidebar');
            const main = document.getElementById('main-content');

            window.toggleSidebar = function() {
                if (!sidebar) return;
                if (window.innerWidth < 768) {
                    sidebar.classList.toggle('sidebar-open');
                } else {
                    sidebar.classList.toggle('sidebar-hidden');
                    main?.classList.toggle('main-expanded');
                }
            };

            const toggleBtn = document.getElementById('toggle-sidebar');
            if (toggleBtn && !toggleBtn.dataset.designerSidebarBound) {
                toggleBtn.dataset.designerSidebarBound = '1';
                toggleBtn.addEventListener('click', function(e) {
                    e.stopImmediatePropagation();
                    window.toggleSidebar();
                }, true);
            }

            main?.addEventListener('click', function(e) {
                if (window.innerWidth < 768 && sidebar?.classList.contains('sidebar-open') && !e.target.closest('#toggle-sidebar') && !e.target.closest('[onclick*=toggleSidebar]')) {
                    sidebar.classList.remove('sidebar-open');
                }
            });
        })();

        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    var preview = document.getElementById(previewId);
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');

                    var placeholder = document.getElementById('signature-placeholder');
                    if (placeholder) {
                        placeholder.classList.add('hidden');
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>

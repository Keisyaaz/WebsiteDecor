<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DECOR Seller - Chat dengan Admin</title>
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
        ::-webkit-scrollbar { width: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #E3DCD6; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #B5733A; }
    </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

    @include('seller.partials.sidebar')

    <main id="main-content" class="flex-1 flex flex-col ml-0 md:ml-64 sidebar-transition min-h-screen">
        @include('seller.partials.header', ['title' => 'Chat Admin'])

        <div class="p-4 sm:p-6 lg:p-8 flex-1 flex flex-col max-w-7xl w-full space-y-6">

            <!-- Header Bar -->
            <div class="flex items-center gap-3.5">
                <a href="{{ route('seller.support') }}" aria-label="Kembali ke Pusat Bantuan" title="Kembali ke Pusat Bantuan"
                    class="w-10 h-10 rounded-xl bg-white border border-gray-200 text-gray-500 hover:border-primary hover:text-primary inline-flex items-center justify-center transition-colors shrink-0 shadow-sm">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <div>
                    <p class="text-[10px] font-bold text-primary uppercase tracking-widest mb-0.5">Pusat Bantuan</p>
                    <h2 class="text-xl font-bold tracking-tight text-gray-900 leading-tight">Chat dengan Admin</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Hubungi langsung tim bantuan resmi DECOR untuk kendala toko Anda.</p>
                </div>
            </div>

            <!-- Chat Window -->
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm flex flex-1 flex-col overflow-hidden min-h-[520px]">

                <!-- Room Header -->
                <div class="px-6 py-4 border-b border-gray-100 bg-white flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-[#FAF1E8] border border-primary/15 flex items-center justify-center font-bold text-primary text-xs shrink-0">
                            AD
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-gray-900 leading-tight">Tim Bantuan Resmi DECOR</h3>
                            <p class="text-[11px] text-gray-500 mt-0.5">Siap membantu kendala akun, pesanan, dan validasi produk.</p>
                        </div>
                    </div>
                </div>

                <!-- Messages -->
                <div class="flex-1 overflow-y-auto p-6 space-y-5 bg-[#FCFBFB]" id="chatBox">
                    <div class="flex flex-col items-start max-w-[75%] sm:max-w-[65%]">
                        <div class="bg-white border border-gray-100 shadow-sm rounded-2xl rounded-tl-sm px-4 py-3 text-xs font-medium text-gray-700 leading-relaxed text-left">
                            Halo {{ explode(' ', Auth::user()->full_name ?? 'Seller')[0] }}! Ada yang bisa kami bantu terkait akun penjual atau produk kamu hari ini?
                        </div>
                        <span class="text-[10px] text-gray-400 mt-1.5 ml-1">Admin DECOR &bull; 09:15</span>
                    </div>

                    <div class="flex flex-col items-end max-w-[75%] sm:max-w-[65%] ml-auto">
                        <div class="bg-primary text-white shadow-sm rounded-2xl rounded-tr-sm px-4 py-3 text-xs font-medium leading-relaxed text-left">
                            Halo Admin! Saya ingin bertanya terkait proses validasi produk baru saya yang masih pending. Sudah 2 hari belum ada update.
                        </div>
                        <span class="text-[10px] text-gray-400 mt-1.5 mr-1">Anda &bull; 09:17</span>
                    </div>
                </div>

                <!-- Unified Composer -->
                <div class="p-4 sm:p-5 bg-white border-t border-gray-100">
                    <div class="flex items-center gap-2 bg-white border border-gray-200 focus-within:border-primary focus-within:ring-2 focus-within:ring-primary/10 rounded-xl px-3 py-2 transition-colors">
                        <button type="button" aria-label="Lampirkan file" title="Lampirkan file"
                            class="w-9 h-9 rounded-lg text-gray-400 hover:text-primary hover:bg-gray-50 inline-flex items-center justify-center transition-colors shrink-0">
                            <i class="fa-solid fa-paperclip text-sm"></i>
                        </button>
                        <input type="text" placeholder="Tulis pesan untuk Tim Bantuan DECOR..."
                            class="flex-1 bg-transparent text-[13px] font-normal text-gray-800 placeholder:text-xs placeholder:font-normal placeholder:text-gray-400/75 focus:outline-none px-1">
                        <button type="button" aria-label="Kirim pesan" title="Kirim pesan"
                            class="w-9 h-9 rounded-lg bg-primary hover:bg-primary-dark text-white inline-flex items-center justify-center transition-colors shrink-0">
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        @include('partials.footer')
    </main>

    <script>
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

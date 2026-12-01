<?php $site_name = "DECOR"; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About — <?= $site_name ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#B5733A',
                        secondary: '#E3DCD6',
                    }
                }
            }
        }
    </script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .content-container { max-width: 1200px; margin: 0 auto; }
        .editorial-text { line-height: 1.1; letter-spacing: -0.05em; }
    </style>
</head>
<body class="text-gray-800 bg-white">

    @include('customer.partials.navbar')

    <main>
        <section class="py-24 px-6 content-container overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,1fr)] gap-16 xl:gap-24 items-center">
                <div class="min-w-0">
                    <h1 class="text-6xl md:text-7xl xl:text-8xl font-bold editorial-text mb-8">
                        Elevating <br> <span class="text-primary italic">Atmosphere.</span>
                    </h1>
                    <p class="text-lg text-gray-500 leading-relaxed max-w-md">
                        DECOR presents a premium furniture collection that blends the art of interior design with future technology. We believe every corner of your home is a reflection of your identity.
                    </p>
                </div>
                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=800&q=80" class="w-full rounded-[3rem] shadow-2xl" alt="Interior DECOR">
                    <div class="absolute -bottom-10 -left-10 bg-primary text-white p-8 xl:p-10 rounded-3xl hidden md:block max-w-[240px] shadow-xl">
                        <p class="text-3xl font-bold italic">2026</p>
                        <p class="text-[10px] uppercase tracking-widest mt-2 leading-relaxed">The New Era of Curatorial Living</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="bg-gray-50 py-32 px-6">
            <div class="content-container">
                <div class="text-center max-w-3xl mx-auto mb-20">
                    <span class="text-primary text-[10px] font-black uppercase tracking-[0.4em]">Future Intelligence</span>
                    <h2 class="text-4xl font-bold mt-4 mb-6">Generative AI Assistance</h2>
                    <p class="text-gray-400 text-sm leading-relaxed">
                        Kami mengintegrasikan kecerdasan buatan untuk membantu Anda memvisualisasikan hunian impian secara instan.
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-white p-10 rounded-[2.5rem] border border-gray-100 hover:shadow-xl transition-all group">
                        <div class="w-12 h-12 bg-secondary/30 rounded-2xl flex items-center justify-center text-primary mb-8 group-hover:bg-primary group-hover:text-white transition-all">
                            <i class="fa-solid fa-wand-magic-sparkles text-xl"></i>
                        </div>
                        <h4 class="font-bold text-lg mb-4">Prompt to Design</h4>
                        <p class="text-xs text-gray-400 leading-relaxed">Ketikkan visi Anda, dan biarkan Generative AI kami menyusun moodboard furnitur yang paling sesuai dalam hitungan detik.</p>
                    </div>

                    <div class="bg-white p-10 rounded-[2.5rem] border border-gray-100 hover:shadow-xl transition-all group">
                        <div class="w-12 h-12 bg-secondary/30 rounded-2xl flex items-center justify-center text-primary mb-8 group-hover:bg-primary group-hover:text-white transition-all">
                            <i class="fa-solid fa-brain text-xl"></i>
                        </div>
                        <h4 class="font-bold text-lg mb-4">Smart Curation</h4>
                        <p class="text-xs text-gray-400 leading-relaxed">AI kami mempelajari preferensi material dan warna Anda untuk menyarankan furnitur dari katalog yang melengkapi koleksi Anda.</p>
                    </div>

                    <div class="bg-white p-10 rounded-[2.5rem] border border-gray-100 hover:shadow-xl transition-all group">
                        <div class="w-12 h-12 bg-secondary/30 rounded-2xl flex items-center justify-center text-primary mb-8 group-hover:bg-primary group-hover:text-white transition-all">
                            <i class="fa-solid fa-cube text-xl"></i>
                        </div>
                        <h4 class="font-bold text-lg mb-4">Virtual Staging</h4>
                        <p class="text-xs text-gray-400 leading-relaxed">Ubah floor plan Anda menjadi visualisasi yang nyata menggunakan teknologi yang kami sediakan.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="py-32 px-6 content-container text-center">
            <h2 class="text-[10px] font-black uppercase tracking-[0.5em] text-gray-300 mb-12">Our Core Mission</h2>
            <p class="text-3xl md:text-5xl font-medium tracking-tight italic text-gray-400 leading-tight">
                "Empowering every individual to be the  <span class="text-gray-900 not-italic font-bold underline decoration-primary decoration-4">creator</span> of their own home, supported by the best designers and the most advanced technology."
            </p>
        </section>
    </main>

    @include('customer.partials.footer')

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Seller - Kelola Produk</title>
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
 
 /* Active Link: Cokelat Pastel */
 .active-link { background-color: rgba(181, 115, 58, 0.1); color: #B5733A; border-right: 4px solid #B5733A; }
 
 /* Animasi Sidebar */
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
 
 @include('seller.partials.header', ['title' => 'Inventory Gallery'])

 <div class="p-8 space-y-8 flex-1">
 @if(session('success'))
 <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl relative text-sm font-medium" role="alert">
 <i class="fa-solid fa-circle-check mr-2"></i>
 <span class="block sm:inline">{{ session('success') }}</span>
 </div>
 @endif

 <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
 <div>
 <div class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Inventory Gallery</div>
 <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Kelola Produk</h2>
 <p class="text-xs text-gray-500 mt-1">Kelola, atur, dan pantau katalog produk toko Anda.</p>
 </div>
 <a href="{{ route('seller.products.create') }}" class="h-10 px-4 bg-primary text-white rounded-lg text-xs font-semibold inline-flex items-center gap-2 shadow-sm hover:bg-opacity-90 transition-all">
 <i class="fa-solid fa-plus"></i><span>Tambah Produk</span>
 </a>
 </div>

 <form action="{{ route('seller.products.index') }}" method="GET" class="flex items-center gap-2.5">
 <div class="flex-1 relative">
 <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
 <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..." class="w-full h-10 bg-white border border-gray-200 rounded-lg pl-9 pr-3 text-xs font-medium text-gray-700 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all">
 </div>
 <button type="submit" class="h-10 px-4 bg-primary text-white rounded-lg text-xs font-semibold hover:bg-opacity-90 transition-all">Cari</button>
 @if(request('search'))
 <a href="{{ route('seller.products.index') }}" class="h-10 px-3 inline-flex items-center justify-center border border-gray-200 text-gray-600 hover:border-primary hover:text-primary rounded-lg text-xs font-semibold transition-all">Reset</a>
 @endif
 </form>

 <div class="bg-white rounded-xl border border-gray-100 overflow-hidden shadow-sm">
 <table class="w-full table-auto text-left border-collapse min-w-[780px]">
 <thead class="bg-gray-50/80 border-b border-gray-100">
 <tr class="text-gray-500 font-semibold uppercase text-[10px] tracking-wider">
 <th class="pl-6 pr-4 py-3.5">Produk</th>
 <th class="px-4 py-3.5 whitespace-nowrap">SKU</th>
 <th class="px-4 py-3.5 whitespace-nowrap">Validasi</th>
 <th class="px-4 py-3.5 whitespace-nowrap">Harga</th>
 <th class="px-4 py-3.5 whitespace-nowrap">Stok</th>
 <th class="pl-4 pr-6 py-3.5 text-center whitespace-nowrap">Aksi</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-50 text-gray-800">
 @forelse($products as $p)
 <tr class="hover:bg-gray-50 transition-colors group">
 <td class="pl-6 pr-4 py-4 flex items-center space-x-4">
 <img src="{{ $p->images->first()->img_url ?? 'https://via.placeholder.com/100' }}" class="w-12 h-12 rounded-lg object-cover">
 <div>
 <h4 class="text-sm font-bold">{{ $p->name }}</h4>
 <p class="text-[10px] text-gray-400 font-medium">{{ $p->category->name ?? 'Uncategorized' }}</p>
 </div>
 </td>
 
 <td class="px-4 py-4 text-xs font-bold text-primary uppercase tracking-tight">
 {{ $p->style ?? 'N/A' }}
 </td>
 
 <td class="px-4 py-4">
 @php
 $statusMap = [
 'pending' => ['bg-amber-50 text-amber-600 border-amber-200', 'PENDING'],
 'approved' => ['bg-green-50 text-green-600 border-green-200', 'APPROVED'],
 'rejected' => ['bg-red-50 text-red-600 border-red-200', 'REJECTED'],
 ];
 $sData = $statusMap[$p->status] ?? ['bg-gray-50 text-gray-600 border-gray-200', strtoupper($p->status)];
 @endphp
 <span class="inline-flex items-center justify-center px-2 py-0.5 rounded-md text-[9px] font-bold uppercase tracking-wider leading-tight border whitespace-nowrap {{ $sData[0] }}">
 {{ $sData[1] }}
 </span>
 </td>

 <td class="px-4 py-4 text-sm font-bold text-primary whitespace-nowrap">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
 
 <td class="px-4 py-4 whitespace-nowrap">
 @php 
 if($p->stock > 10) {
 $stockText = 'text-gray-700';
 } elseif($p->stock > 0) {
 $stockText = 'text-amber-600';
 } else {
 $stockText = 'text-red-600';
 }
 @endphp
 <span class="text-xs font-bold tabular-nums {{ $stockText }}">
 {{ $p->stock }} unit
 </span>
 </td>

 <td class="pl-4 pr-6 py-4 text-center whitespace-nowrap">
 <div class="flex justify-center items-center space-x-2">
 <div class="relative group/action">
 <a href="{{ route('seller.products.edit', $p->id) }}" class="w-9 h-9 rounded-lg border border-gray-200 bg-gray-50 text-gray-500 hover:bg-primary hover:text-white inline-flex items-center justify-center transition-all" aria-label="Edit Produk" title="Edit Produk">
 <i class="fa-solid fa-pen-to-square text-xs"></i>
 </a>
 <span class="pointer-events-none absolute right-full top-1/2 -translate-y-1/2 mr-2 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1 text-[10px] font-semibold text-white opacity-0 transition-opacity group-hover/action:opacity-100 group-focus-within/action:opacity-100 z-20 shadow-sm">Edit Produk</span>
 </div>
 
 <form action="{{ route('seller.products.delete', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus {{ $p->name }}?');" class="relative group/action inline-block">
 @csrf
 @method('DELETE')
 <button type="submit" class="w-9 h-9 rounded-lg border border-red-200 bg-red-50 text-red-500 hover:bg-red-500 hover:text-white inline-flex items-center justify-center transition-all" aria-label="Hapus Produk" title="Hapus Produk">
 <i class="fa-solid fa-trash-can text-xs"></i>
 </button>
 <span class="pointer-events-none absolute right-full top-1/2 -translate-y-1/2 mr-2 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1 text-[10px] font-semibold text-white opacity-0 transition-opacity group-hover/action:opacity-100 group-focus-within/action:opacity-100 z-20 shadow-sm">Hapus Produk</span>
 </form>
 </div>
 </td>
 </tr>
 @empty
 <tr>
 <td colspan="6" class="px-6 py-8 text-center text-gray-400">
 Belum ada produk. Silakan tambah produk baru.
 </td>
 </tr>
 @endforelse
</tbody>
 </table>
 @include('partials.pagination', ['paginator' => $products, 'label' => 'produk'])
 </div>
 </div>
 
 @include('partials.footer')
 </main>

 <script>
 // ALERT ACTIONS
 function confirmAction(action, name) {
 return confirm(`Apakah Anda yakin ingin ${action} "${name}"?`);
 }

 function confirmDelete(name) {
 if (confirm(`⚠️ PERINGATAN: Apakah Anda yakin ingin menghapus "${name}"? Data yang sudah dihapus tidak dapat dikembalikan.`)) {
 alert(`Produk "${name}" telah berhasil dihapus dari galeri.`);
 }
 }

 // SIDEBAR TOGGLE
 const btn = document.getElementById('toggle-sidebar');
 const sidebar = document.getElementById('sidebar');
 const main = document.getElementById('main-content');
 btn.addEventListener('click', () => { 
 sidebar.classList.toggle('sidebar-hidden'); 
 main.classList.toggle('main-expanded'); 
 });
 </script>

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
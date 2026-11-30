<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Designer - Dashboard</title>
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
 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
 </style>
</head>
<body class="text-gray-800 bg-[#F8F6F4]">

 @include('designer.partials.sidebar')

 <main id="main-content" class="ml-0 md:ml-64 flex flex-col min-h-screen sidebar-transition">
 @include('designer.partials.header', ['title' => 'Overview'])

 <div class="p-4 sm:p-6 lg:p-8 space-y-6 sm:space-y-8 flex-1">
 <div>
 <div class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Designer Overview</div>
 <h2 class="text-2xl font-bold tracking-tight text-gray-900">Welcome back, {{ explode(' ', Auth::user()->full_name)[0] }}</h2>
 <p class="text-xs text-gray-500 mt-1">Ringkasan proyek desain dan konsultasi terbaru Anda.</p>
 </div>

 @if($designer->status === 'pending')
 <div class="bg-amber-50 border-l-4 border-amber-400 p-6 rounded-xl shadow-sm">
 <div class="flex items-center">
 <div class="flex-shrink-0">
 <i class="fa-solid fa-clock text-amber-400 text-xl"></i>
 </div>
 <div class="ml-4">
 <p class="text-sm font-bold text-amber-800 uppercase tracking-wider">Account Pending Approval</p>
 <p class="text-xs text-amber-700 mt-1">Profil desainer Anda sedang ditinjau. Portfolio Anda tidak akan tampil di halaman utama sampai akun disetujui Admin. Mohon tunggu 1-2 hari kerja.</p>
 </div>
 </div>
 </div>
 @elseif($designer->status === 'rejected')
 <div class="bg-red-50 border-l-4 border-red-400 p-6 rounded-xl shadow-sm">
 <div class="flex items-center">
 <div class="flex-shrink-0">
 <i class="fa-solid fa-circle-xmark text-red-400 text-xl"></i>
 </div>
 <div class="ml-4">
 <p class="text-sm font-bold text-red-800 uppercase tracking-wider">Account Activation Rejected</p>
 <p class="text-xs text-red-700 mt-1">Maaf, profil desainer Anda ditolak: <strong class="">{{ $designer->rejection_reason }}</strong>. Silakan perbarui info spesialisasi atau portfolio Anda.</p>
 </div>
 </div>
 </div>
 @endif

 <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-6">
 <div class="bg-white p-5 sm:p-6 rounded-xl border border-gray-100 shadow-sm relative overflow-hidden">
 <div class="absolute bottom-0 left-0 right-0 h-1 bg-blue-600"></div>
 <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center mb-4"><i class="fa-solid fa-palette"></i></div>
 <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Active Consultations</p>
 <h3 class="text-2xl font-bold mt-1">{{ $activeConsultations }}</h3>
 </div>
 <div class="bg-white p-5 sm:p-6 rounded-xl border border-gray-100 shadow-sm relative overflow-hidden">
 <div class="absolute bottom-0 left-0 right-0 h-1 bg-amber-600"></div>
 <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center mb-4"><i class="fa-solid fa-calendar-day"></i></div>
 <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Pending Requests</p>
 <h3 class="text-2xl font-bold mt-1">{{ $pendingRequests }}</h3>
 </div>
 <div class="bg-white p-5 sm:p-6 rounded-xl border border-gray-100 shadow-sm relative overflow-hidden">
 <div class="absolute bottom-0 left-0 right-0 h-1 bg-green-600"></div>
 <div class="w-10 h-10 rounded-lg bg-green-50 text-green-600 flex items-center justify-center mb-4"><i class="fa-solid fa-wallet"></i></div>
 <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Total Earnings</p>
 <h3 class="text-2xl font-bold mt-1">Rp {{ number_format($monthlyEarnings, 0, ',', '.') }}</h3>
 </div>
 <div class="bg-white p-5 sm:p-6 rounded-xl border border-gray-100 shadow-sm relative overflow-hidden">
 <div class="absolute bottom-0 left-0 right-0 h-1 bg-primary"></div>
 <div class="w-10 h-10 rounded-lg bg-orange-50 text-primary flex items-center justify-center mb-4"><i class="fa-solid fa-star"></i></div>
 <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider">Avg. Rating</p>
 <h3 class="text-2xl font-bold mt-1">{{ number_format($avgRating, 1) }}<span class="text-xs text-gray-300">/5</span></h3>
 </div>
 </div>

 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm">
 <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
 <div>
 <h3 class="text-lg font-bold text-gray-900 tracking-tight">Annual Revenue Overview</h3>
 <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1">Performance in {{ $selectedYear }}</p>
 </div>
 <div class="flex items-center space-x-3">
 <form action="{{ route('designer.dashboard') }}" method="GET" id="yearFilterForm" class="relative">
 <i class="fa-solid fa-filter absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
 <select name="year" onchange="document.getElementById('yearFilterForm').submit()" aria-label="Filter Tahun" class="h-9 appearance-none bg-white border border-gray-200 text-xs font-medium text-gray-600 pl-9 pr-9 rounded-lg focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 cursor-pointer">
 @foreach($availableYears as $year)
 <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>{{ $year }}</option>
 @endforeach
 </select>
 <i class="fa-solid fa-chevron-down absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 text-[10px] pointer-events-none"></i>
 </form>
 <span class="text-[10px] font-bold text-primary bg-amber-50 px-3 py-1 rounded-full uppercase tracking-widest">Live Data</span>
 </div>
 </div>
 <div class="h-80">
 <canvas id="revenueChart"></canvas>
 </div>
 </div>

 <!-- DETAILED TRANSACTION LOG -->
 <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
 <div class="p-6 sm:p-8 pb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100">
 <div>
 <h3 class="text-sm font-bold text-gray-900 tracking-tight">Recent Consultation Quotes</h3>
 <p class="text-xs text-gray-500 mt-0.5">Daftar penawaran konsultasi yang telah disetujui klien.</p>
 </div>
 <form method="GET" action="{{ route('designer.dashboard') }}" class="flex items-center gap-2 shrink-0">
 <input type="hidden" name="year" value="{{ $selectedYear }}">
 <div class="relative w-full sm:w-64">
 <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
 <input type="text" name="search" id="logSearch" value="{{ request('search') }}" placeholder="Cari nama klien atau #QT..." class="w-full h-10 bg-gray-50 border border-gray-200 rounded-lg pl-9 pr-3 text-xs font-medium text-gray-700 focus:outline-none focus:bg-white focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all" onkeyup="filterTransactions()">
 </div>
 <button type="submit" class="h-10 px-4 bg-primary text-white rounded-lg text-xs font-semibold hover:bg-opacity-90 transition-all whitespace-nowrap shrink-0">
 Cari
 </button>
 </form>
 </div>

 <div class="overflow-x-auto">
 <table class="w-full table-auto text-left border-collapse" id="transactionTable">
 <thead class="bg-gray-50/70 border-b border-gray-100">
 <tr>
 <th class="pl-6 pr-4 py-3.5 text-[10px] font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Tanggal</th>
 <th class="px-4 py-3.5 text-[10px] font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Quote ID</th>
 <th class="px-4 py-3.5 text-[10px] font-semibold text-gray-500 uppercase tracking-wider">Nama Klien</th>
 <th class="pl-4 pr-6 py-3.5 text-[10px] font-semibold text-gray-500 uppercase tracking-wider text-right whitespace-nowrap">Nominal</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-100">
 @forelse($recentTransactions as $tx)
 <tr class="group hover:bg-gray-50/60 transition-colors">
 <td class="pl-6 pr-4 py-4 text-xs text-gray-500 whitespace-nowrap">{{ $tx->created_at->format('d M Y') }}</td>
 <td class="px-4 py-4 text-xs font-semibold text-primary whitespace-nowrap">#QT-{{ str_pad($tx->id, 5, '0', STR_PAD_LEFT) }}</td>
 <td class="px-4 py-4 text-xs font-semibold text-gray-900">{{ $tx->consultation->customer->user->full_name }}</td>
 <td class="pl-4 pr-6 py-4 text-xs font-bold text-gray-900 text-right tabular-nums whitespace-nowrap">Rp {{ number_format($tx->amount, 0, ',', '.') }}</td>
 </tr>
 @empty
 <tr>
 <td colspan="4" class="px-6 py-10 text-center text-gray-400 text-xs font-medium">Belum ada transaksi quote yang disetujui.</td>
 </tr>
 @endforelse
 </tbody>
 </table>
 </div>
 @include('partials.pagination', ['paginator' => $recentTransactions, 'label' => 'transaksi'])
 </div>
 </div>

 @include('partials.footer')
 </main>

 <script>
 // SIDEBAR TOGGLE
 function toggleSidebar() {
 const sidebar = document.getElementById('sidebar');
 const mainContent = document.getElementById('main-content');
 sidebar.classList.toggle('sidebar-closed');
 mainContent.classList.toggle('main-full');
 }

 // SEARCH FILTER LOGIC
 function filterTransactions() {
 const input = document.getElementById("logSearch");
 const filter = input.value.toUpperCase();
 const table = document.getElementById("transactionTable");
 const tr = table.getElementsByTagName("tr");

 for (let i = 1; i < tr.length; i++) {
 let textContent = tr[i].textContent || tr[i].innerText;
 if (textContent.toUpperCase().indexOf(filter) > -1) {
 tr[i].style.display = "";
 } else {
 tr[i].style.display = "none";
 }
 }
 }

 // CHART LOGIC
 const ctx = document.getElementById('revenueChart').getContext('2d');
 const gradient = ctx.createLinearGradient(0, 0, 0, 400);
 gradient.addColorStop(0, 'rgba(181, 115, 58, 0.2)');
 gradient.addColorStop(1, 'rgba(181, 115, 58, 0)');

 new Chart(ctx, {
 type: 'line',
 data: {
 labels: @json($months),
 datasets: [{
 label: 'Revenue',
 data: @json($revenueData),
 borderColor: '#B5733A',
 borderWidth: 3,
 backgroundColor: gradient,
 fill: true,
 tension: 0.4,
 pointBackgroundColor: '#B5733A',
 pointBorderColor: '#fff',
 pointBorderWidth: 2,
 pointRadius: 4,
 pointHoverRadius: 6
 }]
 },
 options: {
 responsive: true,
 maintainAspectRatio: false,
 plugins: {
 legend: { display: false },
 tooltip: {
 backgroundColor: '#1f2937',
 padding: 12,
 titleFont: { size: 10, weight: 'bold' },
 bodyFont: { size: 12 },
 callbacks: {
 label: function(context) {
 let label = context.dataset.label || '';
 if (label) label += ': ';
 if (context.parsed.y !== null) {
 label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(context.parsed.y);
 }
 return label;
 }
 }
 }
 },
 scales: {
 y: {
 beginAtZero: true,
 grid: { color: '#f3f4f6' },
 ticks: {
 font: { size: 10 },
 callback: function(value) {
 return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
 }
 }
 },
 x: {
 grid: { display: false },
 ticks: { font: { size: 10, weight: 'bold' } }
 }
 }
 }
 });
 </script>


<script>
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
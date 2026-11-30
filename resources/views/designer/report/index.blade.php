<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <title>Decor Designer - Reports & Analytics</title>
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
 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
 <!-- HEADER -->
 @include('designer.partials.header', ['title' => 'Reports & Analytics'])

 <!-- CONTENT AREA -->
 <div class="p-6 sm:p-8 space-y-6 sm:space-y-8 flex-1">
 <div>
 <div class="text-[10px] font-bold text-primary uppercase tracking-widest mb-1">Reports &amp; Analytics</div>
 <h2 class="text-2xl font-bold text-gray-900 tracking-tight">Laporan Pendapatan</h2>
 <p class="text-xs text-gray-500 mt-1">Ringkasan pendapatan dan proyek konsultasi yang telah selesai.</p>
 </div>
 
 <!-- FILTER TOOLBAR -->
 <form method="GET" action="{{ route('designer.reports') }}" class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-4 bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
 <div class="flex flex-wrap items-end gap-3 w-full lg:w-auto">
 <div class="flex flex-col w-full sm:w-44 space-y-1">
 <label for="designerReportStartDate" class="text-[11px] font-semibold text-gray-500">Dari Tanggal</label>
 <input id="designerReportStartDate" type="date" name="start_date" value="{{ $startDate }}" max="{{ $endDate }}" class="h-10 bg-white border border-gray-200 rounded-lg px-3 text-xs font-medium text-gray-700 outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
 </div>
 <div class="flex flex-col w-full sm:w-44 space-y-1">
 <label for="designerReportEndDate" class="text-[11px] font-semibold text-gray-500">Sampai Tanggal</label>
 <input id="designerReportEndDate" type="date" name="end_date" value="{{ $endDate }}" min="{{ $startDate }}" class="h-10 bg-white border border-gray-200 rounded-lg px-3 text-xs font-medium text-gray-700 outline-none focus:border-primary focus:ring-2 focus:ring-primary/10">
 </div>
 <button type="submit" class="h-10 bg-primary text-white px-4 rounded-lg text-xs font-semibold hover:bg-opacity-90 transition-all whitespace-nowrap">Terapkan</button>
 </div>
 
 <a href="{{ route('designer.report.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="w-full lg:w-auto h-10 inline-flex items-center justify-center gap-2 bg-white border border-primary/40 text-primary hover:bg-primary hover:text-white px-4 rounded-lg text-xs font-semibold transition-all whitespace-nowrap">
 <i class="fa-solid fa-file-pdf"></i>
 <span>Download PDF</span>
 </a>
 </form>

 @if(session('warning'))
 <div class="bg-amber-50 border border-amber-100 text-amber-600 px-6 py-4 rounded-xl text-[10px] font-bold uppercase tracking-widest shadow-sm flex items-center">
 <i class="fa-solid fa-triangle-exclamation mr-3 text-lg"></i>
 {{ session('warning') }}
 </div>
 @endif

 <!-- ANALYTICS SUMMARY -->
 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm relative overflow-hidden">
 <div class="absolute bottom-0 left-0 right-0 h-1 bg-green-600"></div>
 <div class="w-10 h-10 rounded-lg bg-green-50 text-green-600 flex items-center justify-center mb-4"><i class="fa-solid fa-money-bill-wave"></i></div>
 <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Period Revenue</p>
 <h3 class="text-2xl font-bold text-gray-900 tracking-tight">Rp{{ number_format($periodRevenue, 0, ',', '.') }}</h3>
 <p class="text-[10px] text-green-500 font-bold mt-2"><i class="fa-solid fa-money-bill-wave mr-1"></i> Total paid projects</p>
 </div>
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm relative overflow-hidden">
 <div class="absolute bottom-0 left-0 right-0 h-1 bg-blue-600"></div>
 <div class="w-10 h-10 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center mb-4"><i class="fa-solid fa-circle-check"></i></div>
 <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Projects Completed</p>
 <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $projectsCompleted }}</h3>
 <p class="text-[10px] text-gray-400 font-bold mt-2 ">Finished in this period</p>
 </div>
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm relative overflow-hidden">
 <div class="absolute bottom-0 left-0 right-0 h-1 bg-primary"></div>
 <div class="w-10 h-10 rounded-lg bg-orange-50 text-primary flex items-center justify-center mb-4"><i class="fa-solid fa-chart-line"></i></div>
 <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Avg. Project Value</p>
 <h3 class="text-2xl font-bold text-gray-900 tracking-tight">Rp{{ number_format($avgProjectValue, 0, ',', '.') }}</h3>
 <p class="text-[10px] text-primary font-bold mt-2 uppercase tracking-tight ">Top Tier Designer</p>
 </div>
 <div class="bg-white p-6 rounded-xl border border-gray-100 shadow-sm relative overflow-hidden">
 <div class="absolute bottom-0 left-0 right-0 h-1 bg-amber-600"></div>
 <div class="w-10 h-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center mb-4"><i class="fa-solid fa-percent"></i></div>
 <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">Lead Conversion</p>
 <h3 class="text-2xl font-bold text-gray-900 tracking-tight">{{ $leadConversion }}%</h3>
 <p class="text-[10px] text-green-500 font-bold mt-2"><i class="fa-solid fa-circle-check mr-1"></i> Excellent Performance</p>
 </div>
 </div>


 <!-- UPDATED: DETAILED TRANSACTION LOG WITH SEARCH BAR -->
 <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
 <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
 <div>
 <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Detailed Transaction Log</h3>
 <p class="text-[11px] text-gray-400 font-medium mt-0.5">Periode {{ date('d M Y', strtotime($startDate)) }} – {{ date('d M Y', strtotime($endDate)) }}</p>
 </div>
 <div class="relative w-full sm:w-64">
 <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs pointer-events-none"></i>
 <input type="text" id="reportLogSearch" placeholder="Cari client atau ID..." class="w-full h-10 bg-white border border-gray-200 rounded-lg pl-9 pr-3 text-xs font-medium text-gray-700 focus:outline-none focus:border-primary focus:ring-2 focus:ring-primary/10 transition-all" onkeyup="filterReportTransactions()">
 </div>
 </div>
 <div class="overflow-x-auto">
 <table class="w-full table-auto text-left border-collapse" id="reportTransactionTable">
 <thead>
 <tr class="bg-gray-50/70 border-b border-gray-100">
 <th class="pl-6 pr-4 py-3.5 text-[10px] font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Tanggal</th>
 <th class="px-4 py-3.5 text-[10px] font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Project ID</th>
 <th class="px-4 py-3.5 text-[10px] font-semibold text-gray-500 uppercase tracking-wider">Nama Klien</th>
 <th class="px-4 py-3.5 text-[10px] font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Kategori</th>
 <th class="pl-4 pr-6 py-3.5 text-right text-[10px] font-semibold text-gray-500 uppercase tracking-wider whitespace-nowrap">Nominal</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-gray-100 text-xs font-medium text-gray-700">
 @forelse($consultations as $consult)
 <tr class="hover:bg-gray-50/60 transition-colors">
 <td class="pl-6 pr-4 py-4 whitespace-nowrap text-gray-500">{{ $consult->updated_at->format('d M Y') }}</td>
 <td class="px-4 py-4 whitespace-nowrap font-bold text-primary">#DEC-{{ str_pad($consult->id, 5, '0', STR_PAD_LEFT) }}</td>
 <td class="px-4 py-4 font-semibold text-gray-900">{{ $consult->customer->user->full_name ?? 'Client' }}</td>
 <td class="px-4 py-4 whitespace-nowrap">Consultation &amp; Quote</td>
 <td class="pl-4 pr-6 py-4 text-right font-bold text-gray-900 tabular-nums whitespace-nowrap">Rp {{ number_format($consult->quotes->first()->amount ?? 0, 0, ',', '.') }}</td>
 </tr>
 @empty
 <tr><td colspan="5" class="px-6 py-14 text-center text-sm font-medium text-gray-400">Tidak ada proyek selesai pada periode ini.</td></tr>
 @endforelse
 </tbody>
 </table>
 </div>
 @include('partials.pagination', ['paginator' => $consultations, 'label' => 'transaksi'])
 </div>
 </div>

 @include('partials.footer')
 </main>

 <script>
 function toggleSidebar() {
 document.getElementById('sidebar').classList.toggle('sidebar-closed');
 document.getElementById('main-content').classList.toggle('main-full');
 }

 // NEW: SEARCH FILTER LOGIC FOR REPORT
 function filterReportTransactions() {
 const input = document.getElementById("reportLogSearch");
 const filter = input.value.toUpperCase();
 const table = document.getElementById("reportTransactionTable");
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
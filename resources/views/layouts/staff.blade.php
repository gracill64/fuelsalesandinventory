<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>@yield('title', 'Staff Dashboard') — FuelFlow</title>
 <script src="https://cdn.tailwindcss.com"></script>
 <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
 <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
 <link rel="stylesheet" href="{{ asset('assets/css/staff-dashboard.css') }}">
 <script>
 tailwind.config = {
 theme: {
 extend: {
 fontFamily: {
 sans: ['"Plus Jakarta Sans"', 'sans-serif'],
 }
 }
 }
 }
 </script>
</head>
<body class="flex min-h-screen">
 <div id="sidebar-backdrop" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden lg:hidden transition-opacity duration-300 opacity-0"></div>
 <aside id="sidebar-drawer" class="w-64 bg-black border-r border-slate-800 p-6 flex flex-col justify-between h-screen fixed inset-y-0 left-0 z-50 transition-transform duration-300 -translate-x-full lg:translate-x-0 lg:sticky lg:top-0 shrink-0 overflow-hidden">
 <div>
 <div class="flex items-center justify-between mb-8 pl-1">
 <div class="flex items-center gap-3">
 <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-sky-500 shrink-0">
 <rect width="34" height="34" fill="#0284c7"/>
 <path d="M10 24L18 10M16 24L24 10" stroke="white" stroke-width="3" stroke-linecap="round"/>
 <circle cx="12" cy="12" r="2.5" fill="#38bdf8"/>
 <circle cx="22" cy="22" r="2.5" fill="#38bdf8"/>
 </svg>
 <div>
 <span class="text-lg font-bold text-slate-100 tracking-tight block">FuelFlow</span>
 <span class="block text-[10px] font-bold text-sky-400 uppercase tracking-widest -mt-1">Staff Portal</span>
 </div>
 </div>
 <button id="close-sidebar-btn" class="lg:hidden w-8 h-8 flex items-center justify-center text-slate-400 hover:text-white hover:bg-white/5 transition-colors">
 <i class="ti ti-x text-lg"></i>
 </button>
 </div>
 <div class="space-y-1.5">
 <p class="text-[10px] font-bold text-slate-500 uppercase tracking-widest pl-2 mb-3">MAIN</p>
 <a href="{{ url('/staff/dashboard') }}" class="flex items-center gap-3 py-2.5 px-3.5 @if(request()->is('staff/dashboard')) bg-sky-500/10 border border-sky-500/20 text-sky-400 font-bold @else text-slate-300 hover:text-sky-400 font-medium hover:bg-white/5 @endif text-sm transition-all">
 <i class="ti ti-layout-dashboard text-lg"></i> Dashboard
 </a>
 <a href="{{ url('/staff/point-of-sale') }}" class="flex items-center gap-3 py-2.5 px-3.5 @if(request()->is('staff/point-of-sale')) bg-sky-500/10 border border-sky-500/20 text-sky-400 font-bold @else text-slate-300 hover:text-sky-400 font-medium hover:bg-white/5 @endif text-sm transition-all">
 <i class="ti ti-plus text-lg"></i> New Sale
 </a>
<a href="{{ url('/staff/sales-history') }}" class="flex items-center gap-3 py-2.5 px-3.5 @if(request()->is('staff/sales-history')) bg-sky-500/10 border border-sky-500/20 text-sky-400 font-bold @else text-slate-300 hover:text-sky-400 font-medium hover:bg-white/5 @endif text-sm transition-all">
 <i class="ti ti-receipt text-lg"></i> Sales History
</a>
 <a href="{{ url('/staff/inventory') }}" class="flex items-center gap-3 py-2.5 px-3.5 @if(request()->is('staff/inventory')) bg-sky-500/10 border border-sky-500/20 text-sky-400 font-bold @else text-slate-300 hover:text-sky-400 font-medium hover:bg-white/5 @endif text-sm transition-all">
 <i class="ti ti-database text-lg"></i> Inventory
 </a>
 <a href="{{ url('/staff/profile') }}" class="flex items-center gap-3 py-2.5 px-3.5 @if(request()->is('staff/profile')) bg-sky-500/10 border border-sky-500/20 text-sky-400 font-bold @else text-slate-300 hover:text-sky-400 font-medium hover:bg-white/5 @endif text-sm transition-all">
 <i class="ti ti-user text-lg"></i> Profile
 </a>
 </div>
 </div>
 <div class="border-t border-slate-800 pt-4 mb-2">
 <form id="logoutForm" action="{{ url('/logout') }}" method="POST">
 @csrf
 <button type="submit" class="flex items-center gap-3 py-2.5 px-3.5 text-rose-400 hover:text-rose-500 font-medium text-sm transition-all hover:bg-rose-500/10 w-full">
 <i class="ti ti-logout text-lg"></i> Logout
 </button>
 </form>
 </div>
 </aside>
 <div class="flex-1 flex flex-col min-h-screen overflow-x-hidden">
 <header class="h-16 bg-white border-b border-slate-300 px-4 md:px-6 flex items-center justify-between sticky top-0 z-40 overflow-hidden shrink-0 flex-nowrap">
 <div class="flex items-center gap-2 min-w-0">
 <button id="toggle-sidebar-btn" class="lg:hidden w-10 h-10 flex items-center justify-center text-slate-600 hover:bg-slate-50 border border-slate-200 shrink-0">
 <i class="ti ti-menu-2 text-xl"></i>
 </button>
 <span class="text-sm font-bold text-slate-800 tracking-tight hidden sm:inline-block">FuelFlow Control Panel</span>
 </div>
 <div class="flex items-center gap-3 shrink-0">
 <span class="text-xs font-bold text-slate-700">{{ session('user_full_name', 'Staff') }}</span>
 <div class="w-8 h-8 bg-sky-100 border border-sky-200 flex items-center justify-center text-xs font-bold text-sky-600 shrink-0 avatar-circle">
 {{ strtoupper(substr(session('user_first_name', 'S'), 0, 1)) }}{{ strtoupper(substr(session('user_last_name', 'T'), 0, 1)) }}
 </div>
 </div>
 </header>
 <main class="flex-1 p-4 md:p-6 max-w-6xl w-full mx-auto space-y-6">
 @yield('content')
 </main>
 </div>
 <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
 <script src="{{ asset('assets/js/staff-dashboard.js') }}"></script>
 @yield('scripts')
</body>
</html>
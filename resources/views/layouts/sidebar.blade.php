<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'BOR-D-BOOK')</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        /* Scrollbar styling for sidebar */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background-color: rgba(255,255,255,0.2); border-radius: 20px; }
        .main-scrollbar::-webkit-scrollbar-thumb { background-color: rgba(0,0,0,0.1); }
    </style>
</head>
<body class="h-full flex overflow-hidden">

    <!-- Sidebar -->
    <aside class="flex-shrink-0 bg-orange-700 text-white flex flex-col h-full border-r border-orange-800 shadow-2xl transition-all duration-300 relative z-20" 
           x-data="{ open: true }" 
           :class="{'w-64': open, 'w-20': !open}">
        
        <!-- Toggle Button for Mobile/Desktop -->
        <button @click="open = !open" 
                class="absolute -right-3.5 top-20 bg-orange-800 text-white rounded-full p-1.5 shadow-md border border-orange-600 hover:bg-orange-600 transition-colors z-30"
                title="Toggle Sidebar">
            <svg x-show="open" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
            <svg x-show="!open" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
        </button>

        <!-- Sidebar Header -->
        <div class="h-16 flex items-center px-5 border-b border-orange-600/50 bg-orange-800/30">
            <div class="flex items-center gap-3 overflow-hidden whitespace-nowrap min-w-0">
                <div class="bg-orange-800/80 p-2 rounded-xl shadow-inner border border-orange-500/30 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                </div>
                <span x-show="open" x-transition.opacity.duration.300ms class="font-bold text-lg tracking-wide select-none">BOR-D-BOOK</span>
            </div>
        </div>

        <!-- User Profile Info -->
        <div class="px-5 py-6 border-b border-orange-600/50 flex items-center gap-3 overflow-hidden whitespace-nowrap bg-orange-800/10">
            <div class="w-10 h-10 rounded-full bg-orange-800 flex items-center justify-center font-bold text-lg shadow-inner border border-orange-500/50 flex-shrink-0">
                {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
            </div>
            <div x-show="open" x-transition.opacity.duration.300ms class="flex-1 min-w-0 flex flex-col justify-center">
                <p class="text-sm font-bold truncate">{{ auth()->user()->name ?? 'User Name' }}</p>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <span class="w-2 h-2 rounded-full {{ auth()->user()->role === 'admin' ? 'bg-amber-400' : 'bg-green-400' }}"></span>
                    <p class="text-xs text-orange-200 truncate font-semibold uppercase tracking-wider">{{ auth()->user()->role ?? 'Member' }}</p>
                </div>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 overflow-y-auto px-3 py-6 space-y-1.5 overflow-x-hidden">
            
            @php
                $role = auth()->user()->role ?? 'user';
                $dashRoute = route('dashboard.user');
                if($role === 'admin') $dashRoute = route('dashboard.admin');
                if($role === 'petugas') $dashRoute = route('dashboard.petugas');
            @endphp
            
            <!-- Dashboard Group -->
            <div x-show="open" class="text-xs font-bold text-orange-300 uppercase tracking-widest mb-2 px-3 pt-2">Menu Utama</div>

            <!-- Tooltips dynamically managed using title attribute for when sidebar is closed -->
            <a href="{{ $dashRoute }}" 
               title="Dashboard"
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all group {{ request()->routeIs('dashboard.admin') || request()->routeIs('dashboard.petugas') ? 'bg-orange-800 text-white shadow-inner font-semibold border-l-4 border-white' : 'text-orange-100 hover:bg-orange-600 hover:text-white font-medium border-l-4 border-transparent' }}">
                <svg class="w-5 h-5 flex-shrink-0 opacity-80 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span x-show="open" x-transition.opacity class="whitespace-nowrap">Dashboard</span>
            </a>

            @if(auth()->check() && auth()->user()->role === 'petugas')
            <a href="{{ route('dashboard.petugas.loans') }}" 
               title="Validasi Peminjaman"
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all group {{ request()->routeIs('dashboard.petugas.loans') ? 'bg-orange-800 text-white shadow-inner font-semibold border-l-4 border-white' : 'text-orange-100 hover:bg-orange-600 hover:text-white font-medium border-l-4 border-transparent' }}">
                <svg class="w-5 h-5 flex-shrink-0 opacity-80 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <span x-show="open" x-transition.opacity class="whitespace-nowrap flex-1">Approval</span>
                <!-- Optional notification badge could go here -->
            </a>
            @endif

            <div x-show="open" class="text-xs font-bold text-orange-300 uppercase tracking-widest mt-6 mb-2 px-3 pt-2">Manajemen Data</div>

            <a href="{{ route('categories.index') }}" 
               title="Categories"
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all group {{ request()->routeIs('categories.*') ? 'bg-orange-800 text-white shadow-inner font-semibold border-l-4 border-white' : 'text-orange-100 hover:bg-orange-600 hover:text-white font-medium border-l-4 border-transparent' }}">
                <svg class="w-5 h-5 flex-shrink-0 opacity-80 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                <span x-show="open" x-transition.opacity class="whitespace-nowrap">Kategori Buku</span>
            </a>

            <a href="{{ route('books.index') }}" 
               title="Books"
               class="flex items-center gap-3 px-3 py-3 rounded-xl transition-all group {{ request()->routeIs('books.*') ? 'bg-orange-800 text-white shadow-inner font-semibold border-l-4 border-white' : 'text-orange-100 hover:bg-orange-600 hover:text-white font-medium border-l-4 border-transparent' }}">
                <svg class="w-5 h-5 flex-shrink-0 opacity-80 group-hover:opacity-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span x-show="open" x-transition.opacity class="whitespace-nowrap">Daftar Buku</span>
            </a>

        </nav>

        <!-- Footer / Logout -->
        <div class="px-3 py-4 border-t border-orange-600/50 bg-orange-800/10">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" 
                        title="Sign Out"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-orange-100 hover:bg-red-600 hover:text-white font-medium transition-colors" 
                        :class="{'justify-center': !open}">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span x-show="open" x-transition.opacity class="whitespace-nowrap">Sign Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 bg-slate-50 relative z-10 transition-all">
        @hasSection('header')
            <header class="bg-white shadow-sm border-b border-slate-200 flex-shrink-0 w-full sticky top-0 z-10">
                @yield('header')
            </header>
        @endif

        <main class="flex-1 overflow-y-auto w-full main-scrollbar">
            @yield('content')
        </main>
    </div>

</body>
</html>

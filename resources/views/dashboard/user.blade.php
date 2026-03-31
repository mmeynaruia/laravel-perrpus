<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Member Dashboard - Discover Books</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;  
            overflow: hidden;
        }
    </style>
</head>
<body class="h-full selection:bg-orange-500 selection:text-white">
    <div class="min-h-full">
        <!-- Navigation -->
        <nav class="bg-orange-600 border-b border-orange-700 sticky top-0 z-50 shadow-sm">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="text-white font-bold text-xl flex items-center gap-2">
                            <div class="bg-orange-500/30 p-2 rounded-xl border border-orange-400/20 shadow-inner">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                            </div>
                            BOR-D-BOOK
                        </div>
                        <div class="hidden md:block ml-8">
                            <div class="flex items-baseline space-x-2">
                                <a href="{{ route('dashboard.user') }}" class="bg-orange-700 text-white rounded-xl px-4 py-2 text-sm font-semibold shadow-inner" aria-current="page">Browse Catalog</a>
                                <a href="{{ route('dashboard.user.books') }}" class="text-orange-100 hover:bg-orange-500 hover:text-white rounded-xl px-4 py-2 text-sm font-semibold transition-colors">My Books</a>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="flex items-center gap-4">
                            <div class="flex flex-col items-end">
                                <span class="text-sm text-orange-100 font-semibold">{{ auth()->user()->name }}</span>
                                <span class="text-xs text-amber-300 font-medium tracking-wide uppercase">{{ auth()->user()->role }}</span>
                            </div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-orange-800 hover:bg-orange-900 border border-orange-500/30 text-white text-sm font-semibold px-4 py-2 rounded-xl transition-all shadow-sm flex items-center gap-2 hover:shadow-orange-900/20">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Hero Section & Search -->
        <div class="bg-white border-b border-slate-200 shadow-sm relative overflow-hidden">
            <!-- Decorative Backgrounds -->
            <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-gradient-to-br from-orange-100 to-amber-50 opacity-50 blur-3xl pointer-events-none"></div>
            <div class="absolute bottom-0 left-0 -ml-20 -mb-20 w-72 h-72 rounded-full bg-gradient-to-tr from-amber-100 to-orange-50 opacity-40 blur-3xl pointer-events-none"></div>
            
            <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 relative z-10">
                <div class="text-center max-w-3xl mx-auto mb-10">
                    <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 mb-4 tracking-tight">Discover your next great read.</h1>
                    <p class="text-lg text-slate-500">Explore our vast collection of books spanning dozens of genres.</p>
                </div>
                
                <!-- Search and Filter Form -->
                <form action="{{ route('dashboard.user') }}" method="GET" class="max-w-4xl mx-auto">
                    <div class="flex flex-col md:flex-row gap-4 p-2 bg-white rounded-2xl shadow-xl shadow-indigo-100 border border-slate-100 relative z-20">
                        
                        <!-- Search Input -->
                        <div class="relative flex-grow group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-orange-500 transition-colors">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" class="block w-full pl-12 pr-4 py-4 md:py-3.5 bg-slate-50 border-0 text-slate-900 rounded-xl focus:bg-white focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6 transition-all font-medium placeholder:text-slate-400 placeholder:font-normal outline-none" placeholder="Search books by title, author...">
                        </div>
                        
                        <!-- Divider Line -->
                        <div class="hidden md:block w-px bg-slate-200 my-2"></div>

                        <!-- Category Filters -->
                        <div class="relative group min-w-[200px]">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 group-focus-within:text-orange-500 transition-colors">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                            </div>
                            <select name="category" class="block w-full pl-11 pr-10 py-4 md:py-3.5 bg-slate-50 border-0 text-slate-900 rounded-xl focus:bg-white focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6 transition-all font-medium appearance-none cursor-pointer outline-none">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none text-slate-400">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="bg-orange-600 hover:bg-orange-500 text-white font-semibold py-4 md:py-3.5 px-8 rounded-xl transition-all shadow-md shadow-indigo-600/20 hover:shadow-orange-600/40 hover:-translate-y-0.5 active:translate-y-0 m-0.5 whitespace-nowrap">
                            Search Library
                        </button>

                    </div>
                    
                    <!-- Search Active Indicators -->
                    @if(request('search') || request('category'))
                        <div class="mt-4 flex items-center justify-center gap-3">
                            <span class="text-sm font-medium text-slate-500">Showing results for:</span>
                            @if(request('search'))
                                <span class="inline-flex items-center gap-x-1.5 rounded-md bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-900 shadow-sm border border-slate-200">
                                    "{{ request('search') }}"
                                </span>
                            @endif
                            @if(request('category'))
                                <span class="inline-flex items-center gap-x-1.5 rounded-md bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-900 shadow-sm border border-slate-200">
                                    {{ $categories->find(request('category'))->name ?? 'Unknown Category' }}
                                </span>
                            @endif
                            <a href="{{ route('dashboard.user') }}" class="text-sm text-orange-600 hover:text-orange-800 font-medium ml-2 underline decoration-orange-300 underline-offset-2 transition-colors">Clear Filters</a>
                        </div>
                    @endif
                </form>
            </div>
        </div>

        <main>
            <div class="mx-auto max-w-7xl py-12 sm:px-6 lg:px-8">
                
                @if($books->isEmpty())
                    <!-- Empty State -->
                    <div class="text-center py-20 bg-white rounded-3xl border border-slate-200 shadow-sm">
                        <svg class="mx-auto h-16 w-16 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <h3 class="mt-4 text-lg font-bold text-slate-900">No books found</h3>
                        <p class="mt-2 text-sm text-slate-500 max-w-sm mx-auto">We couldn't find any books matching your current search criteria. Try adjusting your filters or search term.</p>
                        @if(request('search') || request('category'))
                            <div class="mt-6">
                                <a href="{{ route('dashboard.user') }}" class="inline-flex items-center rounded-xl bg-orange-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600 transition-all">
                                    Browse entire catalog
                                </a>
                            </div>
                        @endif
                    </div>
                @else
                    <!-- Book Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-x-6 gap-y-10">
                        @foreach ($books as $book)
                            <a href="{{ route('dashboard.books.show', $book) }}" class="group relative flex flex-col bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden hover:shadow-xl hover:shadow-indigo-50 transition-all duration-300 hover:-translate-y-1">
                                <!-- Image Container -->
                                <div class="aspect-[3/4] w-full overflow-hidden bg-slate-100 relative">
                                    @if($book->cover_image)
                                        <img src="{{ Storage::url($book->cover_image) }}" alt="Cover of {{ $book->title }}" class="h-full w-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <!-- Placeholder Pattern -->
                                        <div class="absolute inset-0 bg-gradient-to-br from-indigo-100 to-slate-100"></div>
                                        <div class="absolute inset-0 flex items-center justify-center opacity-30 group-hover:scale-105 transition-transform duration-500">
                                            <svg class="w-20 h-20 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                    @endif
                                    
                                    <!-- Stock Status Overlay -->
                                    @if($book->stock > 0)
                                        <div class="absolute top-3 left-3 px-2.5 py-1 bg-white/90 backdrop-blur-sm rounded-lg shadow-sm border border-white/20">
                                            <div class="flex items-center gap-1.5">
                                                <div class="w-1.5 h-1.5 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.8)]"></div>
                                                <span class="text-xs font-bold text-slate-700 tracking-wide">{{ $book->stock }} Available</span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="absolute top-3 left-3 px-2.5 py-1 bg-red-50/90 backdrop-blur-sm rounded-lg shadow-sm border border-red-100/50">
                                            <div class="flex items-center gap-1.5">
                                                <div class="w-1.5 h-1.5 rounded-full bg-red-500 shadow-[0_0_8px_rgba(239,68,68,0.8)] animate-pulse"></div>
                                                <span class="text-xs font-bold text-red-700 tracking-wide">Out of Stock</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Card Info Footer -->
                                <div class="p-5 flex flex-col flex-grow">
                                    <div class="mb-2">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-xs font-semibold bg-orange-50 text-orange-700 ring-1 ring-inset ring-orange-700/10">
                                            {{ $book->category->name }}
                                        </span>
                                    </div>
                                    <h3 class="text-lg font-bold text-slate-900 leading-tight mb-1 group-hover:text-orange-600 transition-colors line-clamp-2">{{ $book->title }}</h3>
                                    <p class="text-sm font-medium text-slate-500 mb-4">{{ $book->author }}</p>
                                    
                                    <div class="mt-auto flex items-center justify-between border-t border-slate-100 pt-4">
                                        <div class="text-xs font-medium text-slate-400">
                                            {{ $book->publisher }} &bull; {{ $book->year }}
                                        </div>
                                        <div class="w-8 h-8 rounded-full bg-slate-50 group-hover:bg-orange-50 flex items-center justify-center transition-colors">
                                            <svg class="w-4 h-4 text-slate-400 group-hover:text-orange-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
                
                <!-- Pagination -->
                @if($books->hasPages())
                    <div class="mt-12 bg-white px-6 py-4 rounded-2xl shadow-sm border border-slate-200">
                        {{ $books->links() }}
                    </div>
                @endif

            </div>
        </main>
    </div>
</body>
</html>

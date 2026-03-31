<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Books - BOR-D-BOOK</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Outfit', sans-serif; }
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
                                <a href="{{ route('dashboard.user') }}" class="text-orange-100 hover:bg-orange-500 hover:text-white rounded-xl px-4 py-2 text-sm font-semibold transition-colors">Browse Catalog</a>
                                <a href="{{ route('dashboard.user.books') }}" class="bg-orange-700 text-white rounded-xl px-4 py-2 text-sm font-semibold shadow-inner" aria-current="page">My Books</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <main class="py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                @if(session('success'))
                    <div class="mb-8 rounded-xl bg-green-50 p-4 border border-green-200">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-8 rounded-xl bg-red-50 p-4 border border-red-200">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" /></svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="sm:flex sm:items-center mb-8">
                    <div class="sm:flex-auto">
                        <h1 class="text-3xl font-bold font-semibold text-slate-900">My Books</h1>
                        <p class="mt-2 text-sm text-slate-500">A list of all the books you have requested, currently borrowed, or have returned.</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    @if($loans->isEmpty())
                        <div class="text-center py-20">
                            <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-semibold text-slate-900">No borrowing history</h3>
                            <p class="mt-1 text-sm text-slate-500">You haven't requested to borrow any books yet.</p>
                            <div class="mt-6">
                                <a href="{{ route('dashboard.user') }}" class="inline-flex items-center rounded-xl bg-orange-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 font-medium">
                                    Browse the Catalog
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-slate-200">
                                <thead class="bg-slate-50">
                                    <tr>
                                        <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Book</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Quantity</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Borrow Date</th>
                                        <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Return Date</th>
                                        <th scope="col" class="relative py-3.5 pl-3 pr-6">
                                            <span class="sr-only">Actions</span>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 bg-white">
                                    @foreach($loans as $loan)
                                        <tr>
                                            <td class="whitespace-nowrap py-4 pl-6 pr-3">
                                                <div class="flex items-center gap-4">
                                                    <div class="h-16 w-12 flex-shrink-0 bg-slate-100 rounded shadow-sm border border-slate-200 overflow-hidden">
                                                        @if($loan->book->cover_image)
                                                            <img class="h-full w-full object-cover" src="{{ Storage::url($loan->book->cover_image) }}" alt="">
                                                        @else
                                                            <div class="h-full w-full flex items-center justify-center">
                                                                <svg class="w-6 h-6 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div class="font-bold text-slate-900">{{ $loan->book->title }}</div>
                                                        <div class="text-sm text-slate-500 border-l border-slate-300 pl-2 mt-1">{{ $loan->book->author }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4">
                                                @if($loan->status === 'pending')
                                                    <span class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-800 ring-1 ring-inset ring-yellow-600/20">
                                                        Waitlist / Pending
                                                    </span>
                                                @elseif($loan->status === 'dipinjam')
                                                    <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-800 ring-1 ring-inset ring-blue-600/20">
                                                        Borrowed
                                                    </span>
                                                @elseif($loan->status === 'menunggu_pengembalian')
                                                    <span class="inline-flex items-center rounded-md bg-purple-50 px-2 py-1 text-xs font-medium text-purple-800 ring-1 ring-inset ring-purple-600/20">
                                                        Waiting Return
                                                    </span>
                                                @elseif($loan->status === 'dikembalikan')
                                                    <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                                        Returned
                                                    </span>
                                                @elseif($loan->status === 'ditolak')
                                                    <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">
                                                        Rejected
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-slate-700">
                                                {{ $loan->jumlah }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-600">
                                                {{ $loan->tanggal_pinjam ? \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') : 'Waiting approval' }}
                                            </td>
                                            <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-600">
                                                {{ $loan->tanggal_kembali ? \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d M Y') : '-' }}
                                            </td>
                                            <td class="relative whitespace-nowrap py-4 pl-3 pr-6 text-right text-sm font-medium">
                                                <div class="flex justify-end items-center gap-2">
                                                    @if(in_array($loan->status, ['dipinjam', 'menunggu_pengembalian', 'dikembalikan']))
                                                        <a href="{{ route('dashboard.loans.print_borrow', $loan) }}" target="_blank" class="inline-flex items-center justify-center p-2 bg-slate-100 text-slate-600 rounded-lg hover:bg-slate-200 transition-colors" title="Cetak Bukti Peminjaman">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                                        </a>
                                                    @endif

                                                    @if($loan->status === 'pending')
                                                        <form action="{{ route('dashboard.loans.cancel', $loan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan permintaan peminjaman ini?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="inline-flex items-center text-red-600 hover:text-red-900 transition-colors font-semibold py-1">Cancel</button>
                                                        </form>
                                                    @elseif($loan->status === 'dipinjam')
                                                        <form action="{{ route('dashboard.loans.request_return', $loan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengajukan pengembalian buku ini?');">
                                                            @csrf
                                                            <button type="submit" class="inline-flex items-center px-4 py-2 bg-orange-100 text-orange-700 font-bold rounded-xl hover:bg-orange-200 transition-colors text-xs uppercase tracking-wide">Ajukan Pengembalian</button>
                                                        </form>
                                                    @elseif($loan->status === 'dikembalikan')
                                                        <a href="{{ route('dashboard.loans.print_return', $loan) }}" target="_blank" class="inline-flex items-center justify-center p-2 bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition-colors" title="Cetak Bukti Pengembalian">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- Books I Liked Section -->
                <div class="mt-16 sm:flex sm:items-center mb-8 border-t border-slate-200 pt-16">
                    <div class="sm:flex-auto">
                        <h2 class="text-3xl font-bold font-semibold text-slate-900 flex items-center gap-3">
                            <svg class="w-8 h-8 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                            Books I Liked
                        </h2>
                        <p class="mt-2 text-sm text-slate-500">Your personal wishlist and beloved books collection.</p>
                    </div>
                </div>

                @if($likedBooks->isEmpty())
                    <div class="bg-slate-50 border border-slate-200 border-dashed rounded-3xl p-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-semibold text-slate-900">No favorite books yet</h3>
                        <p class="mt-1 text-sm text-slate-500">Start exploring the catalog and heart the books you love!</p>
                        <div class="mt-6">
                            <a href="{{ route('dashboard.user') }}" class="inline-flex items-center rounded-xl bg-orange-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 font-medium">Browse Catalog</a>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                        @foreach($likedBooks as $book)
                            <div class="bg-white rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-slate-100 flex flex-col overflow-hidden group">
                                <div class="relative aspect-[3/4] bg-slate-100 overflow-hidden">
                                    @if($book->cover_image)
                                        <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="h-full w-full object-cover object-center group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div class="absolute inset-0 bg-gradient-to-br from-indigo-100 to-slate-100"></div>
                                        <div class="absolute inset-0 flex items-center justify-center opacity-30">
                                            <svg class="w-16 h-16 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                        </div>
                                    @endif
                                    
                                    <div class="absolute top-4 right-4 z-10">
                                        <form action="{{ route('dashboard.books.like', $book) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-white/90 backdrop-blur-sm p-2 rounded-full shadow hover:bg-red-50 text-red-500 transition-colors" title="Batalkan Suka">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"></path></svg>
                                            </button>
                                        </form>
                                    </div>
                                    
                                    @if($book->stock > 0)
                                        <div class="absolute bottom-4 left-4 bg-emerald-500/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-sm">
                                            {{ $book->stock }} Available
                                        </div>
                                    @else
                                        <div class="absolute bottom-4 left-4 bg-red-500/90 backdrop-blur-sm text-white text-xs font-bold px-3 py-1.5 rounded-xl shadow-sm">
                                            Out of Stock
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="p-6 flex flex-col flex-grow">
                                    <div class="mb-2">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-xs font-medium bg-orange-50 text-orange-700 ring-1 ring-inset ring-orange-600/20">
                                            {{ $book->category->name }}
                                        </span>
                                    </div>
                                    <h3 class="text-xl font-bold text-slate-900 mb-1 line-clamp-1">{{ $book->title }}</h3>
                                    <p class="text-sm font-medium text-slate-500 mb-6 italic">{{ $book->author }}</p>
                                    
                                    <div class="mt-auto">
                                        <a href="{{ route('dashboard.books.show', $book) }}" class="block w-full text-center rounded-xl bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-900 ring-1 ring-inset ring-slate-200 hover:bg-orange-50 hover:text-orange-700 hover:ring-orange-200 transition-colors">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </main>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $book->title }} - BOR-D-BOOK</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
                                <a href="{{ route('dashboard.user') }}" class="text-orange-100 hover:bg-orange-500 hover:text-white rounded-xl px-4 py-2 text-sm font-semibold transition-colors" aria-current="page">Back to Catalog</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <main class="py-12">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Breadcrumbs -->
                <nav class="flex mb-8" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-2">
                        <li>
                            <a href="{{ route('dashboard.user') }}" class="text-slate-400 hover:text-orange-600 transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                            </a>
                        </li>
                        <li>
                            <span class="text-slate-300">/</span>
                        </li>
                        <li>
                            <a href="{{ route('dashboard.user', ['category' => $book->category_id]) }}" class="text-sm font-medium text-slate-500 hover:text-orange-600 transition-colors">{{ $book->category->name }}</a>
                        </li>
                        <li>
                            <span class="text-slate-300">/</span>
                        </li>
                        <li>
                            <span class="text-sm font-semibold text-slate-900" aria-current="page">Book Details</span>
                        </li>
                    </ol>
                </nav>

                <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden relative">
                    <!-- Background Accent -->
                    <div class="absolute top-0 right-0 -mr-20 -mt-20 w-96 h-96 rounded-full bg-gradient-to-br from-orange-50 to-amber-50 opacity-60 blur-3xl pointer-events-none"></div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-8 relative z-10 p-8 md:p-12">
                        <!-- Cover Image Column -->
                        <div class="md:col-span-4 lg:col-span-3">
                            <div class="bg-slate-100 rounded-2xl overflow-hidden shadow-lg border border-slate-200/50 relative aspect-[3/4]">
                                @if($book->cover_image)
                                    <img src="{{ Storage::url($book->cover_image) }}" alt="Cover of {{ $book->title }}" class="h-full w-full object-cover object-center">
                                @else
                                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-100 to-slate-100"></div>
                                    <div class="absolute inset-0 flex items-center justify-center opacity-30">
                                        <svg class="w-24 h-24 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                    </div>
                                @endif
                                
                                <!-- Stock Badge Over image -->
                                @if($book->stock > 0)
                                    <div class="absolute top-4 left-4 inline-flex items-center gap-2 rounded-xl bg-white/95 px-3 py-1.5 shadow-sm border border-slate-200/50 backdrop-blur-sm">
                                        <span class="relative flex h-2 w-2">
                                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                          <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                                        </span>
                                        <span class="text-xs font-bold text-slate-800 tracking-wide uppercase">{{ $book->stock }} Available</span>
                                    </div>
                                @else
                                    <div class="absolute top-4 left-4 inline-flex items-center gap-2 rounded-xl bg-red-50/95 px-3 py-1.5 shadow-sm border border-red-100/50 backdrop-blur-sm">
                                        <span class="relative flex h-2 w-2">
                                          <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                                        </span>
                                        <span class="text-xs font-bold text-red-700 tracking-wide uppercase">Out of Stock</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Details Column -->
                        <div class="md:col-span-8 lg:col-span-9 flex flex-col justify-center">
                            
                            <div class="mb-4">
                                <a href="{{ route('dashboard.user', ['category' => $book->category_id]) }}" class="inline-flex items-center px-3 py-1 rounded-lg text-sm font-bold bg-orange-50 text-orange-600 ring-1 ring-inset ring-orange-600/20 hover:bg-amber-100 transition-colors">
                                    {{ $book->category->name }}
                                </a>
                            </div>

                            <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight mb-2">{{ $book->title }}</h1>
                            <p class="text-2xl font-medium text-slate-500 mb-8 font-serif italic">{{ $book->author }}</p>

                            @if($book->description)
                            <div class="mb-8">
                                <h3 class="text-lg font-bold text-slate-900 mb-3 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                                    Synopsis
                                </h3>
                                <p class="text-slate-600 leading-relaxed text-left whitespace-pre-wrap">{!! nl2br(e($book->description)) !!}</p>
                            </div>
                            @endif

                            <div class="bg-slate-50 rounded-2xl p-6 md:p-8 border border-slate-200/60 shadow-inner mb-8">
                                <h3 class="text-lg font-bold text-slate-900 mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Publishing Information
                                </h3>
                                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-6">
                                    <div class="flex flex-col border-l-2 border-slate-200 pl-4">
                                        <dt class="text-sm font-medium text-slate-500 mb-1">Publisher</dt>
                                        <dd class="text-base font-semibold text-slate-900">{{ $book->publisher }}</dd>
                                    </div>
                                    <div class="flex flex-col border-l-2 border-slate-200 pl-4">
                                        <dt class="text-sm font-medium text-slate-500 mb-1">Publication Year</dt>
                                        <dd class="text-base font-semibold text-slate-900">{{ $book->year }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <!-- Action Area: Borrow & Like -->
                            <div class="mt-auto flex flex-col sm:flex-row items-start sm:items-end gap-4">
                                <form action="{{ route('dashboard.borrow', $book) }}" method="POST" class="flex flex-col sm:flex-row items-center gap-4 flex-grow">
                                    @csrf
                                    
                                    @if($book->stock > 0)
                                        <div class="w-full sm:w-1/3 relative">
                                            <label for="jumlah" class="block text-sm font-semibold text-slate-700 mb-1">Quantity</label>
                                            <div class="relative flex items-center max-w-[8rem]">
                                                <button type="button" id="decrement-button" data-input-counter-decrement="jumlah" class="bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 dark:border-gray-600 hover:bg-gray-200 border border-gray-300 rounded-s-lg p-3 h-11 focus:ring-gray-100 dark:focus:ring-gray-700 focus:ring-2 focus:outline-none">
                                                    <svg class="w-3 h-3 text-gray-900 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 2">
                                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h16"/>
                                                    </svg>
                                                </button>
                                                <input type="number" name="jumlah" id="jumlah" min="1" max="{{ $book->stock }}" data-input-counter aria-describedby="helper-text-explanation" class="bg-gray-50 border-x-0 border-gray-300 h-11 text-center text-gray-900 text-sm focus:ring-blue-500 focus:border-blue-500 block w-full py-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" value="1" required />
                                                <button type="button" id="increment-button" data-input-counter-increment="jumlah" class="bg-gray-100 dark:bg-gray-700 dark:hover:bg-gray-600 dark:border-gray-600 hover:bg-gray-200 border border-gray-300 rounded-e-lg p-3 h-11 focus:ring-gray-100 dark:focus:ring-gray-700 focus:ring-2 focus:outline-none">
                                                    <svg class="w-3 h-3 text-gray-900 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 18 18">
                                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 1v16M1 9h16"/>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>

                                        <button type="submit" class="w-full sm:w-auto mt-6 inline-flex justify-center items-center gap-2 rounded-xl bg-orange-600 px-8 py-3.5 text-base font-bold text-white shadow-lg shadow-orange-600/30 hover:bg-orange-500 hover:shadow-orange-600/40 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600 transition-all hover:-translate-y-0.5">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                                            Request Borrow
                                        </button>
                                    @else
                                        <button type="button" disabled class="w-full sm:w-auto inline-flex justify-center items-center gap-2 rounded-xl bg-slate-200 px-8 py-4 text-base font-bold text-slate-400 cursor-not-allowed">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                            Out of Stock
                                        </button>
                                    @endif
                                </form>
                                
                                <form action="{{ route('dashboard.books.like', $book) }}" method="POST" class="mt-6 sm:mt-0 flex-shrink-0">
                                    @csrf
                                    <button type="submit" class="inline-flex justify-center items-center h-[52px] w-[52px] rounded-xl border {{ $isLiked ? 'bg-red-50 text-red-500 border-red-200 hover:bg-red-100' : 'bg-white text-slate-400 border-slate-200 hover:bg-slate-50 hover:text-red-400' }} shadow-sm transition-all hover:-translate-y-0.5" title="{{ $isLiked ? 'Batalkan Suka' : 'Suka Buku Ini' }}">
                                        <svg class="w-6 h-6" fill="{{ $isLiked ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                                    </button>
                                </form>
                            </div>
                                @error('jumlah')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <script>
                                document.getElementById('decrement-button')?.addEventListener('click', function() {
                                    let input = document.getElementById('jumlah');
                                    let value = parseInt(input.value, 10);
                                    if (value > 1) input.value = value - 1;
                                });
                                document.getElementById('increment-button')?.addEventListener('click', function() {
                                    let input = document.getElementById('jumlah');
                                    let value = parseInt(input.value, 10);
                                    let max = parseInt(input.max, 10);
                                    if (value < max) input.value = value + 1;
                                });
                            </script>

                        </div>
                    </div>
                </div>

                <!-- Reviews & Comments Section -->
                <div class="mt-12 bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="p-8 md:p-12">
                        <h2 class="text-2xl font-bold text-slate-900 mb-8 flex items-center gap-3">
                            <svg class="w-6 h-6 text-orange-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            Ratings & Comments
                            <span class="bg-orange-100 text-orange-700 text-sm py-1 px-3 rounded-full font-semibold">{{ $reviews->count() }}</span>
                        </h2>

                        @if($hasReturned)
                            <div class="bg-slate-50 rounded-2xl p-6 border border-slate-200 mb-10">
                                <h3 class="text-lg font-bold text-slate-800 mb-2">{{ $userReview ? 'Edit Your Review' : 'Write a Review' }}</h3>
                                <p class="text-sm text-slate-500 mb-6">You've successfully borrowed and returned this book. Share your thoughts!</p>
                                
                                <form action="{{ route('dashboard.review.store', $book) }}" method="POST">
                                    @csrf
                                    
                                    <div class="mb-5">
                                        <label class="block text-sm font-semibold text-slate-700 mb-2">Rating</label>
                                        <div class="flex items-center gap-2 flex-row-reverse justify-end" x-data="{ rating: {{ $userReview->rating ?? 0 }}, hover: 0 }">
                                            @for($i = 5; $i >= 1; $i--)
                                                <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" class="hidden" {{ ($userReview->rating ?? 0) == $i ? 'checked' : '' }} required />
                                                <label for="star{{ $i }}" 
                                                       @mouseover="hover = {{ $i }}" 
                                                       @mouseleave="hover = 0"
                                                       @click="rating = {{ $i }}"
                                                       class="cursor-pointer text-3xl transition-colors"
                                                       :class="hover >= {{ $i }} || rating >= {{ $i }} ? 'text-amber-400' : 'text-slate-300'">
                                                    ★
                                                </label>
                                            @endfor
                                        </div>
                                    </div>

                                    <div class="mb-5">
                                        <label for="comment" class="block text-sm font-semibold text-slate-700 mb-2">Comment <span class="text-slate-400 font-normal">(Optional)</span></label>
                                        <textarea name="comment" id="comment" rows="3" class="w-full rounded-xl border-slate-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 text-sm p-4 placeholder-slate-400" placeholder="What did you think about the pacing, characters, or plot?">{{ $userReview->comment ?? '' }}</textarea>
                                    </div>

                                    <button type="submit" class="inline-flex items-center gap-2 bg-orange-600 hover:bg-orange-700 text-white font-bold py-2.5 px-6 rounded-xl transition-colors">
                                        {{ $userReview ? 'Update Review' : 'Submit Review' }}
                                    </button>
                                </form>
                            </div>
                        @endif

                        <div class="space-y-6">
                            @forelse($reviews as $review)
                                <div class="pb-6 border-b border-slate-100 last:border-0">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-700 flex items-center justify-center font-bold text-lg border border-orange-200">
                                                {{ substr($review->user->name, 0, 1) }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-900 text-sm">{{ $review->user->name }}</div>
                                                <div class="text-xs text-slate-400">{{ $review->updated_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                        <div class="flex items-center">
                                            @for($i = 1; $i <= 5; $i++)
                                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-amber-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                            @endfor
                                        </div>
                                    </div>
                                    @if($review->comment)
                                        <p class="text-slate-600 text-sm ml-13 pl-1 leading-relaxed mt-2" style="margin-left: 3.25rem;">
                                            {{ $review->comment }}
                                        </p>
                                    @endif
                                </div>
                            @empty
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-slate-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                    <p class="text-slate-500 text-sm font-medium">No reviews yet for this book.</p>
                                    <p class="text-slate-400 text-xs mt-1">Be the first to share your thoughts after returning it!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>

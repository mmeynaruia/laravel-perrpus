@extends('layouts.sidebar')

@section('title', 'Add Book - BOR-D-BOOK')

@section('header')
<div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 flex items-center gap-4">
                <a href="{{ route('books.index') }}" class="p-2 rounded-full hover:bg-slate-100 text-slate-500 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Add New Book</h1>
            </div>
@endsection

@section('content')
<div class="mx-auto max-w-3xl py-8 sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="p-8">
                        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            <div class="space-y-6">
                                <!-- Title -->
                                <div>
                                    <label for="title" class="block text-sm font-medium leading-6 text-slate-900 mb-2">Book Title</label>
                                    <input type="text" name="title" id="title" value="{{ old('title') }}" required class="block w-full rounded-xl border-0 py-3 px-4 text-slate-900 ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm transition-all shadow-sm">
                                    @error('title') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Author -->
                                    <div>
                                        <label for="author" class="block text-sm font-medium leading-6 text-slate-900 mb-2">Author Name</label>
                                        <input type="text" name="author" id="author" value="{{ old('author') }}" required class="block w-full rounded-xl border-0 py-3 px-4 text-slate-900 ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm transition-all shadow-sm">
                                        @error('author') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                                    </div>
                                    
                                    <!-- Category -->
                                    <div x-data="{ isNewCategory: false }">
                                        <div class="flex justify-between items-center mb-2">
                                            <label for="category_id" class="block text-sm font-medium leading-6 text-slate-900">Category</label>
                                            <button type="button" @click="isNewCategory = !isNewCategory" class="text-xs text-orange-600 hover:text-orange-800 font-medium transition-colors" x-text="isNewCategory ? 'Choose existing category' : '+ Add new category'"></button>
                                        </div>
                                        
                                        <!-- Choose Existing -->
                                        <div x-show="!isNewCategory">
                                            <select name="category_id" id="category_id" :required="!isNewCategory" class="block w-full rounded-xl border-0 py-3 px-4 text-slate-900 ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm transition-all shadow-sm bg-white">
                                                <option value="" disabled selected>Select a category...</option>
                                                @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('category_id') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                                        </div>

                                        <!-- Add New -->
                                        <div x-show="isNewCategory" style="display: none;">
                                            <input type="text" name="new_category_name" id="new_category_name" value="{{ old('new_category_name') }}" placeholder="Enter new category name..." :required="isNewCategory" class="block w-full rounded-xl border-0 py-3 px-4 text-slate-900 ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm transition-all shadow-sm bg-orange-50/50">
                                            @error('new_category_name') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                                    <!-- Publisher -->
                                    <div class="sm:col-span-2">
                                        <label for="publisher" class="block text-sm font-medium leading-6 text-slate-900 mb-2">Publisher</label>
                                        <input type="text" name="publisher" id="publisher" value="{{ old('publisher') }}" required class="block w-full rounded-xl border-0 py-3 px-4 text-slate-900 ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm transition-all shadow-sm">
                                        @error('publisher') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                                    </div>

                                    <!-- Year -->
                                    <div>
                                        <label for="year" class="block text-sm font-medium leading-6 text-slate-900 mb-2">Publication Year</label>
                                        <input type="number" name="year" id="year" value="{{ old('year', date('Y')) }}" min="1900" max="{{ date('Y') }}" required class="block w-full rounded-xl border-0 py-3 px-4 text-slate-900 ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm transition-all shadow-sm">
                                        @error('year') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Stock -->
                                    <div>
                                        <label for="stock" class="block text-sm font-medium leading-6 text-slate-900 mb-2">Initial Stock</label>
                                        <input type="number" name="stock" id="stock" value="{{ old('stock', 1) }}" min="0" required class="block w-full rounded-xl border-0 py-3 px-4 text-slate-900 ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm transition-all shadow-sm">
                                        @error('stock') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                                    </div>

                                    <!-- Cover Image -->
                                    <div>
                                        <label for="cover_image" class="block text-sm font-medium leading-6 text-slate-900 mb-2">Cover Image <span class="text-slate-400 font-normal">(Optional)</span></label>
                                        <input type="file" name="cover_image" id="cover_image" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-amber-100 transition-all cursor-pointer">
                                        @error('cover_image') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                
                                <!-- Synopsis / Description -->
                                <div>
                                    <label for="description" class="block text-sm font-medium leading-6 text-slate-900 mb-2">Synopsis <span class="text-slate-400 font-normal">(Optional)</span></label>
                                    <textarea name="description" id="description" rows="5" class="block w-full rounded-xl border-0 py-3 px-4 text-slate-900 ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm transition-all shadow-sm" placeholder="Write a brief synopsis about the book...">{{ old('description') }}</textarea>
                                    @error('description') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                                </div>
                            </div>

                            <div class="mt-8 flex items-center justify-end gap-x-4 border-t border-slate-100 pt-6">
                                <a href="{{ route('books.index') }}" class="text-sm font-semibold leading-6 text-slate-900 hover:text-slate-700 transition-colors">Cancel</a>
                                <button type="submit" class="rounded-xl bg-orange-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600 transition-all">Add Book to Catalog</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
@endsection

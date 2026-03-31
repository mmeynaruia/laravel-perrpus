@extends('layouts.sidebar')

@section('title', 'Create Category - BOR-D-BOOK')

@section('header')
<div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8 flex items-center gap-4">
                <a href="{{ route('categories.index') }}" class="p-2 rounded-full hover:bg-slate-100 text-slate-500 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </a>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Create New Category</h1>
            </div>
@endsection

@section('content')
<div class="mx-auto max-w-3xl py-8 sm:px-6 lg:px-8">
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="p-8">
                        <form action="{{ route('categories.store') }}" method="POST">
                            @csrf
                            
                            <div class="space-y-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium leading-6 text-slate-900 mb-2">Category Name</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                        </div>
                                        <input type="text" name="name" id="name" value="{{ old('name') }}" class="block w-full rounded-xl border-0 py-3 pl-10 text-slate-900 ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-orange-600 sm:text-sm sm:leading-6 transition-all shadow-sm" placeholder="e.g. Science Fiction">
                                    </div>
                                    @error('name')
                                        <p class="mt-2 text-sm text-red-500" id="name-error">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-2 text-sm text-slate-500">The name must be unique across all categories.</p>
                                </div>
                            </div>

                            <div class="mt-8 flex items-center justify-end gap-x-4 border-t border-slate-100 pt-6">
                                <a href="{{ route('categories.index') }}" class="text-sm font-semibold leading-6 text-slate-900 hover:text-slate-700 transition-colors">Cancel</a>
                                <button type="submit" class="rounded-xl bg-orange-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-orange-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-orange-600 transition-all">Save Category</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
@endsection

@extends('layouts.sidebar')

@section('title', 'Loan Management - Petugas')

@section('header')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 mb-2">Loan Management</h1>
                <p class="text-slate-500">Approve new borrowing requests, manage returns, and track all loan history.</p>
            </div>
@endsection

@section('content')
<div class="mx-auto max-w-7xl py-10 sm:px-6 lg:px-8">
                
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

                <!-- Filter Controls -->
                <div class="mb-6 flex items-center justify-between">
                    <form action="{{ route('dashboard.petugas.loans') }}" method="GET" class="flex items-center gap-4">
                        <label for="status" class="text-sm font-bold text-slate-700">Filter Status:</label>
                        <select name="status" id="status" onchange="this.form.submit()" class="block w-48 rounded-md border-0 py-1.5 pl-3 pr-10 text-slate-900 ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-orange-600 sm:text-sm sm:leading-6">
                            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending (Perlu Persetujuan)</option>
                            <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam (Active)</option>
                            <option value="menunggu_pengembalian" {{ request('status') == 'menunggu_pengembalian' ? 'selected' : '' }}>Menunggu Pengembalian</option>
                            <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </form>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Member</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Book</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Qty</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Loan Period (7 Days)</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-6 text-right text-xs font-semibold text-slate-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 bg-white">
                                @forelse($loans as $loan)
                                    <tr>
                                        <td class="whitespace-nowrap py-4 pl-6 pr-3">
                                            <div class="text-sm font-bold text-slate-900">{{ $loan->user->name }}</div>
                                            <div class="text-xs text-slate-500">{{ $loan->user->email }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4">
                                            <div class="text-sm font-bold text-slate-900">{{ $loan->book->title }}</div>
                                            <div class="text-xs text-slate-500">{{ $loan->book->author }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm font-semibold text-slate-700">
                                            {{ $loan->jumlah }}
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4">
                                            @if($loan->status === 'pending')
                                                <span class="text-sm text-slate-500 italic">Waiting Approval</span>
                                            @else
                                                <div class="text-sm text-slate-900">{{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}</div>
                                                <div class="text-xs text-red-600 font-semibold text-slate-500 pb-1">Due: {{ \Carbon\Carbon::parse($loan->tanggal_kembali)->format('d M Y') }}</div>
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4">
                                            @if($loan->status === 'pending')
                                                <span class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-800 ring-1 ring-inset ring-yellow-600/20">
                                                    Pending
                                                </span>
                                            @elseif($loan->status === 'dipinjam')
                                                <span class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-800 ring-1 ring-inset ring-blue-600/20">
                                                    Dipinjam
                                                </span>
                                            @elseif($loan->status === 'menunggu_pengembalian')
                                                <span class="inline-flex items-center rounded-md bg-purple-50 px-2 py-1 text-xs font-medium text-purple-800 ring-1 ring-inset ring-purple-600/20">
                                                    Menunggu Pengembalian
                                                </span>
                                            @elseif($loan->status === 'dikembalikan')
                                                <span class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">
                                                    Dikembalikan
                                                </span>
                                            @elseif($loan->status === 'ditolak')
                                                <span class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">
                                                    Ditolak
                                                </span>
                                            @endif
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-6 text-right text-sm font-medium">
                                            @if($loan->status === 'pending')
                                                <div class="flex items-center justify-end gap-2">
                                                    <form action="{{ route('dashboard.petugas.loans.approve', $loan) }}" method="POST">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                                                            Setujui
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('dashboard.petugas.loans.reject', $loan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak permintaan ini?');">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                                            Tolak
                                                        </button>
                                                    </form>
                                                </div>
                                            @elseif($loan->status === 'dipinjam' || $loan->status === 'menunggu_pengembalian')
                                                <form action="{{ route('dashboard.petugas.loans.return', $loan) }}" method="POST" onsubmit="return confirm('Apakah buku sudah dikembalikan secara fisik?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    @if($loan->status === 'menunggu_pengembalian')
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-purple-600 hover:bg-purple-700 animate-pulse">
                                                            Setujui Pengembalian
                                                        </button>
                                                    @else
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700">
                                                            Paksa Pengembalian
                                                        </button>
                                                    @endif
                                                </form>
                                            @else
                                                <span class="text-slate-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                            Tidak ada data peminjaman yang ditemukan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Pagination -->
                @if($loans->hasPages())
                    <div class="mt-6">
                        {{ $loans->links() }}
                    </div>
                @endif
                
            </div>
@endsection

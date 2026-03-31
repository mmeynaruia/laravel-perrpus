@extends('layouts.sidebar')

@section('title', 'Petugas Dashboard - Library Management')

@section('header')
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <h1 class="text-3xl font-extrabold tracking-tight text-slate-900 mb-2">Petugas Dashboard</h1>
                <p class="text-slate-500">Welcome back, {{ auth()->user()->name }}. Manage your library loans and track activity here.</p>
            </div>
@endsection

@section('content')
<div class="mx-auto max-w-7xl py-10 sm:px-6 lg:px-8 space-y-10">
                
                <!-- Statistics Grid -->
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <!-- Total Books -->
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-all">
                        <div class="absolute -right-4 -top-4 bg-orange-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                        <div class="relative">
                            <dt class="text-sm font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2 mb-4">
                                <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                                Total Books
                            </dt>
                            <dd class="text-4xl font-black text-slate-900">{{ $stats['total_books'] }}</dd>
                        </div>
                    </div>

                    <!-- Total Active Members -->
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-all">
                        <div class="absolute -right-4 -top-4 bg-amber-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                        <div class="relative">
                            <dt class="text-sm font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2 mb-4">
                                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                                Active Members
                            </dt>
                            <dd class="text-4xl font-black text-slate-900">{{ $stats['total_users'] }}</dd>
                        </div>
                    </div>

                    <!-- Loans This Month -->
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-all">
                        <div class="absolute -right-4 -top-4 bg-red-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                        <div class="relative">
                            <dt class="text-sm font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2 mb-4">
                                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Loans (Feb)
                            </dt>
                            <dd class="text-4xl font-black text-slate-900">{{ $stats['loans_this_month'] }}</dd>
                        </div>
                    </div>

                    <!-- Currently Loaned -->
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 relative overflow-hidden group hover:shadow-md transition-all">
                        <div class="absolute -right-4 -top-4 bg-orange-50 w-24 h-24 rounded-full opacity-50 group-hover:scale-110 transition-transform"></div>
                        <div class="relative">
                            <dt class="text-sm font-bold text-slate-500 uppercase tracking-widest flex items-center gap-2 mb-4">
                                <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                Active Loans
                            </dt>
                            <dd class="text-4xl font-black text-slate-900">{{ $stats['active_loans'] }}</dd>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    
                    <!-- Active Loans Table (Left 2/3) -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                            <div class="bg-slate-50 px-8 py-5 border-b border-slate-200 flex justify-between items-center">
                                <h3 class="text-lg font-bold text-slate-900">Recent Active Loans</h3>
                                <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2 py-1 rounded-full uppercase tracking-wider">LATEST 10</span>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-slate-200">
                                    <thead class="bg-slate-50/50">
                                        <tr>
                                            <th class="px-8 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">User / Member</th>
                                            <th class="px-8 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Borrowed Book</th>
                                            <th class="px-8 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Loan Date</th>
                                            <th class="px-8 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-widest">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-200 bg-white">
                                        @forelse($activeLoans as $loan)
                                            <tr class="hover:bg-slate-50 transition-colors">
                                                <td class="px-8 py-5 whitespace-nowrap">
                                                    <div class="flex items-center gap-3">
                                                        <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-700 font-bold text-xs">
                                                            {{ substr($loan->user->name, 0, 1) }}
                                                        </div>
                                                        <div class="text-sm font-bold text-slate-900">{{ $loan->user->name }}</div>
                                                    </div>
                                                </td>
                                                <td class="px-8 py-5 whitespace-nowrap text-sm text-slate-600 font-medium">
                                                    {{ $loan->book->title }}
                                                </td>
                                                <td class="px-8 py-5 whitespace-nowrap text-sm text-slate-500 italic">
                                                    {{ \Carbon\Carbon::parse($loan->tanggal_pinjam)->format('d M Y') }}
                                                </td>
                                                <td class="px-8 py-5 whitespace-nowrap text-right">
                                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-700/20">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                        DIPINJAM
                                                    </span>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-8 py-12 text-center text-slate-400 italic">No active loans found. Everything is returned!</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Monthly Report (Right 1/3) -->
                    <div class="lg:col-span-1">
                        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden">
                            <div class="bg-slate-50 px-8 py-5 border-b border-slate-200">
                                <h3 class="text-lg font-bold text-slate-900">Monthly Usage Report</h3>
                            </div>
                            <div class="p-8">
                                <ul class="space-y-6">
                                    @forelse($monthlyReport as $report)
                                        <li class="flex items-center justify-between">
                                            <div class="flex items-center gap-3">
                                                <div class="p-2 rounded-xl bg-orange-50 text-orange-600 font-bold text-xs uppercase">{{ substr($report->month_name, 0, 3) }}</div>
                                                <span class="text-sm font-bold text-slate-700">{{ $report->month_name }}</span>
                                            </div>
                                            <div class="flex items-baseline gap-2">
                                                <span class="text-lg font-black text-slate-900">{{ $report->total_loans }}</span>
                                                <span class="text-xs text-slate-400 uppercase font-bold tracking-tighter">Loans</span>
                                            </div>
                                        </li>
                                    @empty
                                        <li class="text-center text-slate-400 italic py-5">No monthly data available yet.</li>
                                    @endforelse
                                </ul>

                                <div class="mt-8 pt-8 border-t border-slate-100">
                                    <div class="bg-gradient-to-br from-orange-600 to-red-600 rounded-2xl p-6 text-white text-center">
                                        <h4 class="text-sm font-bold uppercase tracking-widest opacity-80 mb-2">Pro Tip</h4>
                                        <p class="text-xs font-medium leading-relaxed mb-4">Regularly monitor active loans to ensure books are returned on time!</p>
                                        <a href="{{ route('dashboard.petugas.report') }}" target="_blank" class="inline-flex w-full items-center justify-center gap-2 px-4 py-2 bg-white text-orange-600 font-bold text-sm rounded-xl shadow hover:bg-orange-50 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                            Cetak Laporan PDF
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
@endsection

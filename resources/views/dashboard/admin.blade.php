@extends('layouts.sidebar')

@section('title', 'Admin Dashboard - BOR-D-BOOK')

@section('header')
<div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-amber-100 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold tracking-tight text-slate-900">System Administration</h1>
                        <p class="text-sm text-slate-500 mt-1">Manage library staff and registered members</p>
                    </div>
                </div>
            </div>
@endsection

@section('content')
<div class="mx-auto max-w-7xl py-8 sm:px-6 lg:px-8 space-y-8">
                <!-- Alerts -->
                @if (session('success'))
                    <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-lg shadow-sm">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif
                
                @if ($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg shadow-sm">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" /></svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-red-800">{{ $errors->first() }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Petugas Table -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/50 flex justify-between items-center">
                        <h2 class="text-base font-semibold leading-6 text-slate-900 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            Librarians (Petugas)
                        </h2>
                        <span class="inline-flex items-center rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-medium text-red-700 ring-1 ring-inset ring-orange-700/10">{{ isset($users['petugas']) ? count($users['petugas']) : 0 }} accounts</span>
                    </div>
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-white">
                            <tr>
                                <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-sm font-semibold text-slate-900">Name</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Email Address</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Joined Date</th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-6 w-28"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @if(isset($users['petugas']) && count($users['petugas']) > 0)
                                @foreach ($users['petugas'] as $petugas)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-medium text-slate-900">{{ $petugas->name }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $petugas->email }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $petugas->created_at->format('M d, Y') }}</td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-6 text-right text-sm font-medium">
                                            <div class="flex justify-end gap-2">
                                                <form action="{{ route('dashboard.admin.users.updateRole', $petugas) }}" method="POST" onsubmit="return confirm('Are you sure you want to demote this librarian to a regular member?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="role" value="user">
                                                    <button type="submit" class="text-orange-600 hover:text-orange-800 transition-colors bg-orange-50 hover:bg-orange-100 px-3 py-1.5 rounded-lg border border-orange-100">Demote to Member</button>
                                                </form>
                                                <form action="{{ route('dashboard.admin.users.destroy', $petugas) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this librarian account?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 transition-colors bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg border border-red-100">Remove</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500">No librarians found in the system.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- Users Table -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mt-8">
                    <div class="px-6 py-5 border-b border-slate-200 bg-slate-50/50 flex justify-between items-center">
                        <h2 class="text-base font-semibold leading-6 text-slate-900 flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Members (User)
                        </h2>
                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-700 ring-1 ring-inset ring-emerald-600/20">{{ isset($users['user']) ? count($users['user']) : 0 }} accounts</span>
                    </div>
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-white">
                            <tr>
                                <th scope="col" class="py-3.5 pl-6 pr-3 text-left text-sm font-semibold text-slate-900">Name</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Email Address</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Joined Date</th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-6 w-28"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @if(isset($users['user']) && count($users['user']) > 0)
                                @foreach ($users['user'] as $user)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="whitespace-nowrap py-4 pl-6 pr-3 text-sm font-medium text-slate-900">{{ $user->name }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $user->email }}</td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-500">{{ $user->created_at->format('M d, Y') }}</td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-6 text-right text-sm font-medium">
                                            <div class="flex justify-end gap-2">
                                                <form action="{{ route('dashboard.admin.users.updateRole', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to promote this member to a librarian?');">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="role" value="petugas">
                                                    <button type="submit" class="text-emerald-600 hover:text-emerald-800 transition-colors bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-lg border border-emerald-100">Promote to Librarian</button>
                                                </form>
                                                <form action="{{ route('dashboard.admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this member account?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 transition-colors bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg border border-red-100">Remove</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500">No members found in the system.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

            </div>
@endsection

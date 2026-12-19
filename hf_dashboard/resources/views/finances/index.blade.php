@extends('layouts.app')

@section('header_title', 'Finances Dashboard')

@section('content')
    <div class="max-w-4xl mx-auto pb-12">
        <!-- Premium Header Section -->
        <div
            class="relative bg-gradient-to-r from-slate-900 via-indigo-900 to-slate-900 rounded-3xl p-8 sm:p-10 mb-8 overflow-hidden shadow-2xl shadow-indigo-900/20">
            <!-- Abstract Background Effects -->
            <div
                class="absolute top-0 right-0 -mr-20 -mt-20 w-72 h-72 rounded-full bg-indigo-500/20 blur-3xl mix-blend-screen">
            </div>
            <div
                class="absolute bottom-0 left-0 -ml-20 -mb-20 w-80 h-80 rounded-full bg-accent/20 blur-3xl mix-blend-screen">
            </div>
            <svg class="absolute inset-0 w-full h-full opacity-10 pointer-events-none" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                        <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="0.5" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#grid)" />
            </svg>

            <div class="relative z-10">
                <div
                    class="inline-flex items-center space-x-2 bg-white/10 backdrop-blur-md px-3 py-1 rounded-full text-white/90 text-[10px] font-black uppercase tracking-widest mb-4 border border-white/10 shadow-inner">
                    <svg class="w-3 h-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Financial Management</span>
                </div>
                <h2 class="text-3xl md:text-5xl font-black text-white tracking-tight mb-3 drop-shadow-md">
                    Finances Hub
                </h2>
                <p class="text-indigo-100/80 font-medium text-sm md:text-base leading-relaxed max-w-2xl">
                    Access all financial modules and organizational accounting from a centralized location. Select a module
                    below to view detailed records and analytics.
                </p>
            </div>
        </div>

        <!-- Settings Style Directory -->
        <div
            class="bg-white dark:bg-slate-900/60 backdrop-blur-xl rounded-3xl border border-slate-200/50 dark:border-white/5 shadow-xl overflow-hidden">

            <div class="px-8 py-5 border-b border-slate-100 dark:border-white/5 bg-slate-50/50 dark:bg-white/5">
                <h3 class="text-xs font-black uppercase tracking-widest text-slate-500 dark:text-slate-400">Available
                    Modules</h3>
            </div>

            <div class="divide-y divide-slate-100 dark:divide-white/5">

                <!-- Camp Records Option -->
                @if(auth()->user()->hasPermission('finances.view_camp_records'))
                    <a href="{{ route('camp_records.index') }}"
                        class="group flex items-center justify-between p-6 sm:px-8 hover:bg-slate-50 dark:hover:bg-white/5 transition-all duration-300">
                        <div class="flex items-center space-x-5">
                            <div
                                class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-50 to-blue-50 dark:from-indigo-500/10 dark:to-blue-500/10 flex items-center justify-center border border-indigo-100 dark:border-indigo-500/20 shadow-sm text-indigo-500 transform group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300 shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>
                            <div>
                                <h4
                                    class="text-lg font-bold text-slate-800 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                                    Camp Records</h4>
                                <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-0.5 max-w-lg">Track
                                    expenses, revenue, and patients for all health camps globally.</p>
                            </div>
                        </div>
                        <!-- Right Chev -->
                        <div
                            class="text-slate-300 dark:text-slate-600 group-hover:text-indigo-500 dark:group-hover:text-indigo-400 group-hover:translate-x-1 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </a>
                @endif

                <!-- Expense Tracker Option -->
                @if(auth()->user()->hasPermission('finances.view_expense'))
                    <a href="{{ route('expenses.index') }}"
                    class="group flex items-center justify-between p-6 sm:px-8 hover:bg-slate-50 dark:hover:bg-white/5 transition-all duration-300">
                    <div class="flex items-center space-x-5">
                        <div
                            class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 dark:from-emerald-500/10 dark:to-teal-500/10 flex items-center justify-center border border-emerald-100 dark:border-emerald-500/20 shadow-sm text-emerald-500 transform group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2zM10 8.5a.5.5 0 11-1 0 .5.5 0 011 0zm5 5a.5.5 0 11-1 0 .5.5 0 011 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4
                                class="text-lg font-bold text-slate-800 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition-colors">
                                Expense Tracker</h4>
                            <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-0.5 max-w-lg">Record,
                                categorize, and analyze all organizational expenses.</p>
                        </div>
                    </div>
                    <!-- Right Chev -->
                    <div
                        class="text-slate-300 dark:text-slate-600 group-hover:text-emerald-500 dark:group-hover:text-emerald-400 group-hover:translate-x-1 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </a>
                @endif

                <!-- Payments Ledger Option -->
                @if(auth()->user()->hasPermission('finances.view'))
                    <a href="{{ route('payments.index') }}"
                        class="group flex items-center justify-between p-6 sm:px-8 hover:bg-slate-50 dark:hover:bg-white/5 transition-all duration-300">
                        <div class="flex items-center space-x-5">
                            <div
                                class="w-14 h-14 rounded-2xl bg-gradient-to-br from-violet-50 to-indigo-50 dark:from-violet-500/10 dark:to-indigo-500/10 flex items-center justify-center border border-violet-100 dark:border-violet-500/20 shadow-sm text-violet-500 transform group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300 shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                </svg>
                            </div>
                            <div>
                                <h4
                                    class="text-lg font-bold text-slate-800 dark:text-white group-hover:text-violet-600 dark:group-hover:text-violet-400 transition-colors">
                                    Payments Ledger</h4>
                                <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-0.5 max-w-lg">All payment points in one view — membership, joining donation, medicines, pathology and Razorpay orders.</p>
                            </div>
                        </div>
                        <div
                            class="text-slate-300 dark:text-slate-600 group-hover:text-violet-500 dark:group-hover:text-violet-400 group-hover:translate-x-1 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </a>
                @endif

                <!-- Donations Option -->
                @if(auth()->user()->hasPermission('finances.view'))
                    <a href="{{ route('donations.index') }}"
                        class="group flex items-center justify-between p-6 sm:px-8 hover:bg-slate-50 dark:hover:bg-white/5 transition-all duration-300">
                        <div class="flex items-center space-x-5">
                            <div
                                class="w-14 h-14 rounded-2xl bg-gradient-to-br from-rose-50 to-pink-50 dark:from-rose-500/10 dark:to-pink-500/10 flex items-center justify-center border border-rose-100 dark:border-rose-500/20 shadow-sm text-rose-500 transform group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300 shrink-0">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                </svg>
                            </div>
                            <div>
                                <h4
                                    class="text-lg font-bold text-slate-800 dark:text-white group-hover:text-rose-600 dark:group-hover:text-rose-400 transition-colors">
                                    Donations</h4>
                                <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-0.5 max-w-lg">Track online and offline donors, pending payments and 80G receipts.</p>
                            </div>
                        </div>
                        <div
                            class="text-slate-300 dark:text-slate-600 group-hover:text-rose-500 dark:group-hover:text-rose-400 group-hover:translate-x-1 transition-all">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </div>
                    </a>
                @endif

                <!-- Income Tracker Option -->
                @if(auth()->user()->hasPermission('finances.view_income'))
                    <a href="{{ route('incomes.index') }}"
                    class="group flex items-center justify-between p-6 sm:px-8 hover:bg-slate-50 dark:hover:bg-white/5 transition-all duration-300">
                    <div class="flex items-center space-x-5">
                        <div
                            class="w-14 h-14 rounded-2xl bg-gradient-to-br from-teal-50 to-cyan-50 dark:from-teal-500/10 dark:to-cyan-500/10 flex items-center justify-center border border-teal-100 dark:border-teal-500/20 shadow-sm text-teal-500 transform group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4
                                class="text-lg font-bold text-slate-800 dark:text-white group-hover:text-teal-600 dark:group-hover:text-teal-400 transition-colors">
                                Income Tracker</h4>
                            <p class="text-sm text-slate-500 dark:text-slate-400 font-medium mt-0.5 max-w-lg">Record,
                                categorize, and analyze all incoming funds and revenue.</p>
                        </div>
                    </div>
                    <!-- Right Chev -->
                    <div
                        class="text-slate-300 dark:text-slate-600 group-hover:text-teal-500 dark:group-hover:text-teal-400 group-hover:translate-x-1 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </div>
                </a>
                @endif

            </div>
        </div>
    </div>
@endsection
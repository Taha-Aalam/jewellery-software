<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JewelERP — Jewellery shop management')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
@php
    $navGroups = [
        'Overview' => [
            ['dashboard', 'Dashboard', 'dashboard'],
            ['rates.index', 'Metal rates', 'rates.*'],
        ],
        'Billing & exchange' => [
            ['pos.index', 'Jewellery POS', 'pos.index'],
            ['pos.invoices', 'Invoices & returns', ['pos.invoices', 'pos.invoice']],
            ['old_gold.index', 'Old gold exchange', 'old_gold.*'],
        ],
        'Catalog & vault' => [
            ['products.index', 'Product master', 'products.*'],
            ['inventory.index', 'Inventory & stock', 'inventory.index'],
            ['inventory.labels', 'Barcode & tags', 'inventory.labels'],
            ['stones.hallmark', 'Diamonds & HUID', 'stones.hallmark'],
        ],
        'Operations' => [
            ['crm.index', 'CRM, loyalty & ads', 'crm.*'],
            ['schemes.index', 'Gold savings schemes', 'schemes.*'],
            ['workshop.index', 'Karigar, custom & repair', 'workshop.*'],
            ['purchases.index', 'Suppliers & purchases', 'purchases.*'],
        ],
        'Finance & admin' => [
            ['finance.index', 'Accounts & finance', 'finance.*'],
            ['admin.staff', 'Staff & attendance', 'admin.staff'],
            ['admin.branches', 'Multi-branch', 'admin.branches'],
            ['admin.security', 'Approvals & audit', 'admin.security'],
            ['admin.reports', 'Reports', 'admin.reports'],
            ['settings.index', 'Showroom settings', 'settings.*'],
        ],
    ];
@endphp
<div class="min-h-screen flex" x-data="{ navOpen: false }">
    <div x-show="navOpen" x-cloak x-on:click="navOpen = false"
         class="fixed inset-0 z-30 bg-slate-950/50 md:hidden" aria-hidden="true"></div>

    <!-- Sidebar -->
    <aside x-cloak
           :class="navOpen ? 'translate-x-0' : '-translate-x-full'"
           class="no-print fixed inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-200 flex flex-col border-r border-slate-800 transform transition-transform duration-200 ease-out md:static md:translate-x-0 md:z-auto">
        <div class="px-5 py-4 border-b border-slate-800 flex items-center gap-3">
            <div class="w-9 h-9 rounded-md bg-amber-500 flex items-center justify-center text-slate-950 font-bold text-lg">
                J
            </div>
            <div class="min-w-0">
                <div class="font-semibold text-white tracking-tight truncate max-w-[150px]" title="{{ $businessName }}">{{ $businessName }}</div>
                <div class="text-[11px] text-slate-400 truncate max-w-[150px]" title="{{ $businessTagline }}">{{ $businessTagline }}</div>
            </div>
            <button type="button" x-on:click="navOpen = false" class="ml-auto md:hidden text-slate-400 hover:text-white p-2 -mr-1" aria-label="Close navigation">✕</button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5 text-sm" aria-label="Sections">
            @foreach($navGroups as $group => $links)
                <div>
                    <div class="px-3 mb-1 text-[11px] font-medium text-slate-400">{{ $group }}</div>
                    @foreach($links as [$routeName, $label, $activePatterns])
                        <a href="{{ route($routeName) }}"
                           @if(request()->routeIs($activePatterns)) aria-current="page" @endif
                           class="flex items-center px-3 py-2.5 rounded-md {{ request()->routeIs($activePatterns) ? 'bg-slate-800 text-amber-300 font-medium' : 'hover:bg-slate-800/70' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>

        <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
            <div class="font-medium text-slate-200">{{ auth()->user()->name }}</div>
            <div class="capitalize">{{ auth()->user()->role }} · {{ auth()->user()->branch->code ?? 'HQ' }}</div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Header -->
        <header class="no-print bg-white border-b border-slate-200 px-4 md:px-6 py-3 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 min-w-0">
                <button type="button" x-on:click="navOpen = true" x-bind:aria-expanded="navOpen"
                        class="md:hidden -ml-1 p-2 rounded-md text-slate-600 hover:bg-slate-100" aria-label="Open navigation">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                        <path d="M2 4.5h14M2 9h14M2 13.5h14" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                </button>
                <h1 class="text-lg font-semibold text-slate-800 truncate">@yield('header', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-2 md:gap-4 text-xs flex-shrink-0">
                <div class="hidden lg:flex items-center gap-3 text-slate-600 tabular-nums">
                    <span><span class="text-slate-500">24K</span> ₹{{ number_format(\App\Models\MetalRate::latestRate('Gold', '24K'), 0) }}<span class="text-slate-500">/g</span></span>
                    <span class="text-slate-300">·</span>
                    <span><span class="text-slate-500">22K</span> ₹{{ number_format(\App\Models\MetalRate::latestRate('Gold', '22K'), 0) }}<span class="text-slate-500">/g</span></span>
                    <span class="text-slate-300">·</span>
                    <span><span class="text-slate-500">Silver</span> ₹{{ number_format(\App\Models\MetalRate::latestRate('Silver', '999'), 0) }}<span class="text-slate-500">/g</span></span>
                </div>
                <a href="{{ route('pos.index') }}" class="bg-amber-600 hover:bg-amber-700 text-white px-3.5 py-2 rounded-md font-medium transition whitespace-nowrap">New bill</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-slate-500 hover:text-slate-800 font-medium px-1 py-2">Log out</button>
                </form>
            </div>
        </header>

        <!-- Alerts -->
        <div class="px-4 md:px-6 pt-4 no-print">
            @if(session('success'))
                <div class="mb-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-2.5 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-3 bg-rose-50 border border-rose-200 text-rose-800 px-4 py-2.5 rounded-md text-sm">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Page Body -->
        <main class="flex-1 px-4 md:px-6 pb-8 pt-2 overflow-x-auto">
            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>

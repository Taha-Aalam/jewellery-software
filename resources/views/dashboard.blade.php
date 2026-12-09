@extends('layouts.app')

@section('header', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Branch Filter -->
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex items-center gap-2">
            <label for="branch_id" class="text-sm text-slate-500">Branch</label>
            <select aria-label="Branch" id="branch_id" name="branch_id" onchange="this.form.submit()" class="border border-slate-300 rounded-md px-3 py-1.5 text-sm bg-white">
                <option value="">All branches (consolidated)</option>
                @foreach($branches as $b)
                    <option value="{{ $b->id }}" {{ $branchId == $b->id ? 'selected' : '' }}>{{ $b->name }} ({{ $b->code }})</option>
                @endforeach
            </select>
        </form>
        <div class="flex items-center gap-4 text-xs">
            @if($pendingApprovals > 0)
                <a href="{{ route('admin.security') }}" class="text-amber-800 hover:underline underline-offset-2">
                    {{ $pendingApprovals }} {{ Str::plural('approval', $pendingApprovals) }} pending
                </a>
            @endif
            @if($lowConsumables > 0)
                <a href="{{ route('inventory.index') }}" class="text-rose-700 hover:underline underline-offset-2">
                    {{ $lowConsumables }} {{ Str::plural('consumable', $lowConsumables) }} low
                </a>
            @endif
        </div>
    </div>

    <!-- Primary KPIs -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg border border-slate-200 p-4">
            <div class="text-xs text-slate-500">Sales today</div>
            <div class="text-2xl font-semibold text-slate-900 mt-1 tabular-nums">₹{{ number_format($todaySales, 0) }}</div>
            <div class="text-xs text-slate-500 mt-1">Est. profit ₹{{ number_format($todayProfitEstimate, 0) }}</div>
        </div>
        <div class="bg-white rounded-lg border border-slate-200 p-4">
            <div class="text-xs text-slate-500">Stock valuation</div>
            <div class="text-2xl font-semibold text-slate-900 mt-1 tabular-nums">₹{{ number_format($stockValuation, 0) }}</div>
            <div class="text-xs text-slate-500 mt-1">{{ $availableItems->count() }} pieces in vault</div>
        </div>
        <div class="bg-white rounded-lg border border-slate-200 p-4">
            <div class="text-xs text-slate-500">Metal in vault</div>
            <div class="text-2xl font-semibold text-slate-900 mt-1 tabular-nums">{{ number_format($goldWeight, 2) }}g</div>
            <div class="text-xs text-slate-500 mt-1">Gold · {{ number_format($silverWeight, 1) }}g silver · {{ number_format($diamondCarats, 2) }} ct diamond</div>
        </div>
        <div class="bg-white rounded-lg border border-slate-200 p-4">
            <div class="text-xs text-slate-500">Receivables</div>
            <div class="text-2xl font-semibold text-slate-900 mt-1 tabular-nums">₹{{ number_format($outstandingCustomer, 0) }}</div>
            <div class="text-xs text-slate-500 mt-1">Supplier due ₹{{ number_format($supplierOutstanding, 0) }}</div>
        </div>
    </div>

    <!-- Secondary KPIs -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        <div class="bg-white rounded-lg border border-slate-200 p-3">
            <div class="text-xs text-slate-500">Gold sales</div>
            <div class="text-base font-semibold text-slate-800 tabular-nums">₹{{ number_format($metalSales['Gold']->total ?? 0, 0) }}</div>
        </div>
        <div class="bg-white rounded-lg border border-slate-200 p-3">
            <div class="text-xs text-slate-500">Silver sales</div>
            <div class="text-base font-semibold text-slate-800 tabular-nums">₹{{ number_format($metalSales['Silver']->total ?? 0, 0) }}</div>
        </div>
        <div class="bg-white rounded-lg border border-slate-200 p-3">
            <div class="text-xs text-slate-500">Diamond sales</div>
            <div class="text-base font-semibold text-slate-800 tabular-nums">₹{{ number_format($diamondSales, 0) }}</div>
        </div>
        <div class="bg-white rounded-lg border border-slate-200 p-3">
            <div class="text-xs text-slate-500">Purchases</div>
            <div class="text-base font-semibold text-slate-800 tabular-nums">₹{{ number_format($totalPurchaseValue, 0) }}</div>
        </div>
        <div class="bg-white rounded-lg border border-slate-200 p-3">
            <div class="text-xs text-slate-500">Old gold exchange</div>
            <div class="text-base font-semibold text-slate-800 tabular-nums">{{ $oldGoldCount }} gr · ₹{{ number_format($oldGoldValue, 0) }}</div>
        </div>
        <div class="bg-white rounded-lg border border-slate-200 p-3">
            <div class="text-xs text-slate-500">Orders / repairs pending</div>
            <div class="text-base font-semibold text-slate-800 tabular-nums">{{ $pendingOrders }} / {{ $pendingRepairs }}</div>
        </div>
    </div>

    <!-- Charts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-800 mb-3">24K gold rate, ₹ per gram</h2>
            <canvas id="rateChart" height="140"></canvas>
        </div>
        <div class="bg-white rounded-lg border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-800 mb-3">Sales, purchases and old gold</h2>
            <canvas id="salesPurchaseChart" height="140"></canvas>
        </div>
    </div>

    <!-- Branch & Staff Sales + Recent Invoices -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg border border-slate-200 p-5">
            <h2 class="text-sm font-semibold text-slate-800 mb-3">Sales by branch</h2>
            <div class="space-y-3">
                @foreach($branchSales as $b)
                    <div class="flex items-center justify-between text-sm border-b border-slate-100 pb-2">
                        <div>
                            <div class="font-medium text-slate-800">{{ $b->name }}</div>
                            <div class="text-xs text-slate-500">{{ $b->code }}</div>
                        </div>
                        <div class="font-medium text-slate-900 tabular-nums">₹{{ number_format($b->total_sales ?? 0, 0) }}</div>
                    </div>
                @endforeach
            </div>
            <h2 class="text-sm font-semibold text-slate-800 mt-5 mb-3">Salespersons</h2>
            <div class="space-y-2">
                @foreach($staffSales as $s)
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-700">{{ $s->name }}</span>
                        <span class="font-medium text-slate-900 tabular-nums">₹{{ number_format($s->total_sales ?? 0, 0) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="lg:col-span-2 bg-white rounded-lg border border-slate-200 p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-semibold text-slate-800">Recent invoices</h2>
                <a href="{{ route('pos.invoices') }}" class="text-xs text-amber-700 hover:underline underline-offset-2">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-xs text-slate-500 bg-slate-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-medium">Invoice</th>
                            <th class="px-3 py-2 text-left font-medium">Customer</th>
                            <th class="px-3 py-2 text-left font-medium">Branch</th>
                            <th class="px-3 py-2 text-right font-medium">Amount</th>
                            <th class="px-3 py-2 text-left font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentInvoices as $inv)
                            <tr class="hover:bg-slate-50">
                                <td class="px-3 py-2"><a href="{{ route('pos.invoice', $inv) }}" class="text-amber-700 hover:underline underline-offset-2">{{ $inv->invoice_no }}</a></td>
                                <td class="px-3 py-2">{{ $inv->customer->name ?? 'Walk-in' }}</td>
                                <td class="px-3 py-2 text-slate-500">{{ $inv->branch->code ?? '' }}</td>
                                <td class="px-3 py-2 text-right tabular-nums">₹{{ number_format($inv->grand_total, 0) }}</td>
                                <td class="px-3 py-2">
                                    <span class="inline-flex items-center gap-1.5 text-xs text-slate-600">
                                        <span class="w-1.5 h-1.5 rounded-full @if($inv->status === 'paid') bg-emerald-600 @elseif($inv->status === 'partial') bg-amber-600 @elseif(in_array($inv->status, ['credit', 'unpaid'])) bg-rose-600 @else bg-slate-400 @endif"></span>
                                        <span class="capitalize">{{ $inv->status }}</span>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-3 py-4 text-center text-slate-500">No invoices yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const rateCtx = document.getElementById('rateChart');
    if (rateCtx && window.Chart) {
        new window.Chart(rateCtx, {
            type: 'line',
            data: {
                labels: @json($rateHistory->map(fn($r) => $r->effective_at->format('d M'))),
                datasets: [{
                    label: '24K gold (₹/g)',
                    data: @json($rateHistory->pluck('rate_per_gram')),
                    borderColor: '#b45309',
                    backgroundColor: 'rgba(180, 83, 9, 0.08)',
                    borderWidth: 1.5,
                    pointRadius: 0,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: { plugins: { legend: { display: false } } }
        });
    }

    const spCtx = document.getElementById('salesPurchaseChart');
    if (spCtx && window.Chart) {
        new window.Chart(spCtx, {
            type: 'bar',
            data: {
                labels: ['Sales', 'Purchases', 'Old gold'],
                datasets: [{
                    label: 'Value (₹)',
                    data: [{{ $totalSales }}, {{ $totalPurchaseValue }}, {{ $oldGoldValue }}],
                    backgroundColor: ['#0f172a', '#b45309', '#94a3b8'],
                    borderRadius: 4
                }]
            },
            options: { plugins: { legend: { display: false } } }
        });
    }
});
</script>
@endpush

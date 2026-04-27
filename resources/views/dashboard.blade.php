<x-app-layout>
    <!-- Welcome Banner -->
    <div class="mb-8 p-8 rounded-2xl bg-slate-800/80 backdrop-blur-md border border-slate-700/50 shadow-2xl shadow-indigo-500/5 relative overflow-hidden group">
        <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/10 to-cyan-500/10 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative z-10 flex flex-col md:flex-row items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400 tracking-tight mb-2">
                    Dashboard Overview
                </h2>
                <p class="text-slate-400 text-sm max-w-xl">
                    System status and inventory summary for <span class="font-semibold text-slate-200">{{ Auth::user()->name }}</span>.
                </p>
            </div>
            <div class="mt-4 md:mt-0 hidden md:block">
                <div class="px-4 py-2 bg-slate-900/50 rounded-lg border border-slate-700/50 text-slate-300">
                    <p class="text-xs text-slate-500 mb-0.5 font-medium uppercase tracking-wider">Current Date</p>
                    <p class="text-sm font-semibold">{{ now()->format('d M Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Stat Card 1: Total Barang -->
        <div class="glass-card p-6 border-l-4 border-indigo-500 shadow-xl shadow-indigo-500/5 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Total Items</p>
                    <h3 class="text-3xl font-bold text-slate-100 group-hover:text-indigo-400 transition-colors">{{ number_format($totalProducts) }}</h3>
                </div>
                <div class="p-3 bg-gradient-to-br from-indigo-500/20 to-indigo-500/5 rounded-xl text-indigo-400 shadow-[0_0_15px_rgba(99,102,241,0.2)]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>
        </div>

        <!-- Stat Card 2: Total Stok -->
        <div class="glass-card p-6 border-l-4 border-emerald-500 shadow-xl shadow-emerald-500/5 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Total Stock</p>
                    <h3 class="text-3xl font-bold text-slate-100 group-hover:text-emerald-400 transition-colors">{{ number_format($totalStock) }}</h3>
                </div>
                <div class="p-3 bg-gradient-to-br from-emerald-500/20 to-emerald-500/5 rounded-xl text-emerald-400 shadow-[0_0_15px_rgba(16,185,129,0.2)]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
            </div>
        </div>

        <!-- Stat Card 3: Stok Menipis -->
        <div class="glass-card p-6 border-l-4 border-rose-500 shadow-xl shadow-rose-500/5 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Low Stock (≤ 5)</p>
                    <h3 class="text-3xl font-bold text-rose-400 drop-shadow-[0_0_8px_rgba(244,63,94,0.5)]">{{ $lowStockProducts->count() }}</h3>
                </div>
                <div class="p-3 bg-gradient-to-br from-rose-500/20 to-rose-500/5 rounded-xl text-rose-400 shadow-[0_0_15px_rgba(244,63,94,0.2)]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
            </div>
        </div>
        
        <!-- Stat Card 4: Transaksi -->
        <div class="glass-card p-6 border-l-4 border-amber-500 shadow-xl shadow-amber-500/5 hover:-translate-y-1 transition-all duration-300">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-1">Recent Tx</p>
                    <h3 class="text-3xl font-bold text-slate-100 group-hover:text-amber-400 transition-colors">{{ $recentTransactions->count() }}</h3>
                </div>
                <div class="p-3 bg-gradient-to-br from-amber-500/20 to-amber-500/5 rounded-xl text-amber-400 shadow-[0_0_15px_rgba(245,158,11,0.2)]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Tables Grid -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 pb-8">
        <!-- Low Stock Table -->
        <div class="glass-card rounded-xl overflow-hidden flex flex-col h-full">
            <div class="p-5 border-b border-slate-700/50 bg-slate-800/50 flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-200 flex items-center gap-2">
                    <div class="p-1.5 bg-rose-500/20 rounded text-rose-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    Low Stock Alerts
                </h3>
                <a href="{{ route('products.index') }}" class="text-xs font-medium text-indigo-400 hover:text-indigo-300">View All</a>
            </div>
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="py-3 px-5 text-xs font-semibold text-slate-500 border-b border-slate-700">Code</th>
                            <th class="py-3 px-5 text-xs font-semibold text-slate-500 border-b border-slate-700">Item</th>
                            <th class="py-3 px-5 text-xs font-semibold text-slate-500 border-b border-slate-700 text-right">Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStockProducts as $product)
                        <tr class="hover:bg-slate-800/50">
                            <td class="py-3 px-5 text-sm font-mono text-slate-400">{{ $product->sku }}</td>
                            <td class="py-3 px-5 text-sm text-slate-200">{{ $product->name }}</td>
                            <td class="py-3 px-5 text-sm text-right">
                                <span class="px-2 py-0.5 rounded text-xs font-medium bg-rose-500/20 text-rose-400 border border-rose-500/30">
                                    {{ $product->stock }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-sm text-slate-500">
                                No low stock alerts.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Recent Transactions Table -->
        <div class="glass-card rounded-xl overflow-hidden flex flex-col h-full">
            <div class="p-5 border-b border-slate-700/50 bg-slate-800/50 flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-200 flex items-center gap-2">
                    <div class="p-1.5 bg-indigo-500/20 rounded text-indigo-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    Recent Transactions
                </h3>
                <a href="{{ route('transactions.index') }}" class="text-xs font-medium text-indigo-400 hover:text-indigo-300">View All</a>
            </div>
            <div class="overflow-x-auto flex-1">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="py-3 px-5 text-xs font-semibold text-slate-500 border-b border-slate-700">Item</th>
                            <th class="py-3 px-5 text-xs font-semibold text-slate-500 border-b border-slate-700">Type</th>
                            <th class="py-3 px-5 text-xs font-semibold text-slate-500 border-b border-slate-700 text-right">Qty</th>
                            <th class="py-3 px-5 text-xs font-semibold text-slate-500 border-b border-slate-700 text-right">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentTransactions as $transaction)
                        <tr class="hover:bg-slate-800/50">
                            <td class="py-3 px-5 text-sm text-slate-200">
                                <div class="truncate max-w-[120px]">{{ $transaction->product->name ?? '-' }}</div>
                            </td>
                            <td class="py-3 px-5">
                                @if($transaction->type === 'in')
                                    <span class="text-xs font-medium text-emerald-400">Inbound</span>
                                @else
                                    <span class="text-xs font-medium text-rose-400">Outbound</span>
                                @endif
                            </td>
                            <td class="py-3 px-5 text-sm text-right text-slate-300">{{ $transaction->quantity }}</td>
                            <td class="py-3 px-5 text-xs text-right text-slate-500 whitespace-nowrap">{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('M d') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-sm text-slate-500">
                                No recent transactions.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

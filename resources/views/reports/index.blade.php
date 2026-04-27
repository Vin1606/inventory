<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col items-start gap-4 w-full">
            <div>
                <h2 class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400 tracking-tight">
                    {{ __('Laporan Inventory') }}
                </h2>
                <p class="text-slate-400 text-sm mt-1">Export dan analisa data pergerakan barang</p>
            </div>
            <a href="{{ route('reports.export', request()->all()) }}" target="_blank" class="px-5 py-2.5 bg-gradient-to-r from-emerald-500 to-teal-500 hover:from-emerald-400 hover:to-teal-400 text-white rounded-xl text-sm font-semibold transition-all duration-300 shadow-[0_0_15px_rgba(16,185,129,0.3)] hover:shadow-[0_0_25px_rgba(16,185,129,0.5)] transform hover:-translate-y-0.5 inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export Data (CSV)
            </a>
        </div>
    </x-slot>

    <div class="glass-card p-6 mb-8 border-t-4 border-indigo-500 shadow-xl shadow-indigo-500/5">
        <form action="{{ route('reports.index') }}" method="GET" class="flex flex-col md:flex-row items-end gap-4">
            <div class="w-full md:w-1/3">
                <label for="start_date" class="block text-sm font-medium text-slate-300 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="w-full rounded-lg border-slate-600 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm bg-slate-900/50 backdrop-blur-sm">
            </div>
            <div class="w-full md:w-1/3">
                <label for="end_date" class="block text-sm font-medium text-slate-300 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="w-full rounded-lg border-slate-600 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm bg-slate-900/50 backdrop-blur-sm">
            </div>
            <div class="w-full md:w-auto flex gap-3">
                <button type="submit" class="px-6 py-2 bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white rounded-lg text-sm font-semibold transition-all shadow-[0_0_15px_rgba(79,70,229,0.3)] hover:shadow-[0_0_25px_rgba(79,70,229,0.5)] transform hover:-translate-y-0.5 w-full md:w-auto">
                    Filter Data
                </button>
                @if(request()->has('start_date'))
                <a href="{{ route('reports.index') }}" class="px-6 py-2 bg-slate-800 hover:bg-slate-700 text-slate-200 rounded-lg text-sm font-semibold transition-colors border border-slate-700/50 text-center w-full md:w-auto">
                    Reset
                </a>
                @endif
            </div>
        </form>
    </div>

    <div class="glass-card p-0 overflow-hidden shadow-2xl shadow-indigo-500/10">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/80 backdrop-blur-md border-b border-slate-700/80">
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">ID Transaksi</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Jenis</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Barang</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Jumlah</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Admin/Staff</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-slate-800/40 transition-all duration-200 group">
                        <td class="py-4 px-6 text-sm font-mono text-slate-500 group-hover:text-indigo-300 transition-colors">#TRX-{{ str_pad($transaction->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td class="py-4 px-6 text-sm text-slate-400 whitespace-nowrap">{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}</td>
                        <td class="py-4 px-6 text-sm">
                            @if($transaction->type === 'in')
                                <span class="px-2.5 py-1 bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 rounded-md text-xs font-bold">Masuk</span>
                            @else
                                <span class="px-2.5 py-1 bg-rose-500/10 text-rose-400 border border-rose-500/30 rounded-md text-xs font-bold">Keluar</span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            <div class="text-sm font-medium text-slate-200">{{ $transaction->product->name ?? 'Barang Dihapus' }}</div>
                            <div class="text-xs text-slate-500 font-mono">{{ $transaction->product->sku ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-6 text-sm font-bold text-center {{ $transaction->type === 'in' ? 'text-emerald-500' : 'text-rose-400' }}">
                            {{ $transaction->quantity }}
                        </td>
                        <td class="py-4 px-6 text-sm text-slate-400">{{ $transaction->user->name ?? 'User Dihapus' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                <p class="text-lg font-medium text-slate-400">Data tidak ditemukan</p>
                                <p class="text-sm mt-1">Belum ada laporan transaksi untuk filter ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-6 py-4 border-t border-slate-700/50 bg-slate-800/30">
            {{ $transactions->links() }}
        </div>
    </div>
</x-app-layout>

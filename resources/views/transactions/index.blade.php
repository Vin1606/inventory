<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col items-start gap-4 w-full">
            <div>
                <h2 class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400 tracking-tight">
                    {{ __('Riwayat Transaksi') }}
                </h2>
                <p class="text-slate-400 text-sm mt-1">Pantau pergerakan barang masuk dan keluar</p>
            </div>
            <a href="{{ route('transactions.create') }}" class="px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white rounded-xl text-sm font-semibold transition-all duration-300 shadow-[0_0_15px_rgba(79,70,229,0.3)] hover:shadow-[0_0_25px_rgba(79,70,229,0.5)] transform hover:-translate-y-0.5 inline-flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Catat Transaksi Baru
            </a>
        </div>
    </x-slot>

    <div class="glass-card p-0 overflow-hidden shadow-2xl shadow-indigo-500/10">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/80 backdrop-blur-md border-b border-slate-700/80">
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Tanggal</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Jenis Transaksi</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Barang</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center">Jumlah</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Petugas</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($transactions as $transaction)
                    <tr class="hover:bg-slate-800/40 transition-all duration-200 group">
                        <td class="py-4 px-6 text-sm text-slate-400 whitespace-nowrap">{{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}</td>
                        <td class="py-4 px-6 text-sm">
                            @if($transaction->type === 'in')
                                <span class="px-3 py-1 bg-emerald-500/20 text-emerald-400 rounded-full text-xs font-bold inline-flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>
                                    MASUK
                                </span>
                            @else
                                <span class="px-3 py-1 bg-rose-500/20 text-rose-400 rounded-full text-xs font-bold inline-flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>
                                    KELUAR
                                </span>
                            @endif
                        </td>
                        <td class="py-4 px-6">
                            <div class="text-sm font-medium text-slate-200 group-hover:text-indigo-300 transition-colors">{{ $transaction->product->name ?? 'Barang Dihapus' }}</div>
                            <div class="text-xs text-slate-500 font-mono">{{ $transaction->product->sku ?? '-' }}</div>
                        </td>
                        <td class="py-4 px-6 text-sm font-bold text-center {{ $transaction->type === 'in' ? 'text-emerald-500' : 'text-rose-400' }}">
                            {{ $transaction->type === 'in' ? '+' : '-' }}{{ $transaction->quantity }}
                        </td>
                        <td class="py-4 px-6 text-sm text-slate-400">{{ $transaction->user->name ?? 'User Dihapus' }}</td>
                        <td class="py-4 px-6 text-sm text-slate-500 italic">{{ $transaction->notes ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-slate-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-slate-600 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                                <p class="text-lg font-medium text-slate-400">Belum ada riwayat transaksi</p>
                                <p class="text-sm mt-1">Catat transaksi masuk dan keluar barang di sini.</p>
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

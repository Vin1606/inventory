<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400 tracking-tight">
                {{ __('Catat Transaksi Baru') }}
            </h2>
            <p class="text-slate-400 text-sm">Tambahkan catatan barang masuk atau keluar</p>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <div class="glass-card p-8 shadow-2xl shadow-indigo-500/10 border-t-4 border-indigo-500">
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="type" class="block text-sm font-semibold text-slate-300 mb-2">Jenis Transaksi</label>
                        <select name="type" id="type" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-900/50 backdrop-blur-sm transition-all text-slate-200" required>
                            <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Masuk (Penambahan Stok)</option>
                            <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Keluar (Pengurangan Stok)</option>
                        </select>
                    </div>
                    <div>
                        <label for="transaction_date" class="block text-sm font-semibold text-slate-300 mb-2">Tanggal Transaksi</label>
                        <input type="date" name="transaction_date" id="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-900/50 backdrop-blur-sm transition-all text-slate-200" required>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="product_id" class="block text-sm font-semibold text-slate-300 mb-2">Pilih Barang</label>
                    <select name="product_id" id="product_id" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-900/50 backdrop-blur-sm transition-all text-slate-200" required>
                        <option value="">-- Pilih Barang --</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                [{{ $product->sku }}] {{ $product->name }} (Stok: {{ $product->stock }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-6">
                    <label for="quantity" class="block text-sm font-semibold text-slate-300 mb-2">Jumlah</label>
                    <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}" min="1" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-900/50 backdrop-blur-sm transition-all text-slate-200" required>
                </div>

                <div class="mb-8">
                    <label for="notes" class="block text-sm font-semibold text-slate-300 mb-2">Keterangan (Opsional)</label>
                    <textarea name="notes" id="notes" rows="4" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-900/50 backdrop-blur-sm transition-all text-slate-200" placeholder="Misal: Pembelian dari Supplier A / Barang rusak">{{ old('notes') }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-700/50">
                    <a href="{{ route('transactions.index') }}" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white rounded-xl text-sm font-semibold transition-all border border-slate-700">Batal</a>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white rounded-xl text-sm font-semibold transition-all shadow-[0_0_15px_rgba(79,70,229,0.3)] hover:shadow-[0_0_25px_rgba(79,70,229,0.5)] transform hover:-translate-y-0.5 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Simpan Transaksi
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400 tracking-tight">
                {{ __('Edit Barang') }}
            </h2>
            <p class="text-slate-400 text-sm">Perbarui data inventaris barang</p>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <div class="glass-card p-8 shadow-2xl shadow-indigo-500/10 border-t-4 border-indigo-500">
            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="sku" class="block text-sm font-semibold text-slate-300 mb-2">Kode Barang (SKU)</label>
                        <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-800 text-slate-400 cursor-not-allowed font-mono" readonly>
                        <p class="text-xs text-rose-400 mt-2 flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg> Kode barang tidak dapat diubah.</p>
                    </div>
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-slate-300 mb-2">Kategori</label>
                        <select name="category_id" id="category_id" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-900/50 backdrop-blur-sm transition-all text-slate-200" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-6">
                    <label for="name" class="block text-sm font-semibold text-slate-300 mb-2">Nama Barang</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-900/50 backdrop-blur-sm transition-all text-slate-200" required>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="price" class="block text-sm font-semibold text-slate-300 mb-2">Harga Satuan (Rp)</label>
                        <input type="number" name="price" id="price" value="{{ old('price', rtrim(rtrim(number_format($product->price, 2, '.', ''), '0'), '.')) }}" min="0" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-900/50 backdrop-blur-sm transition-all text-slate-200" required>
                    </div>
                    <div>
                        <label for="stock" class="block text-sm font-semibold text-slate-300 mb-2">Stok Saat Ini</label>
                        <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" min="0" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-900/50 backdrop-blur-sm transition-all text-slate-200" required>
                        <p class="text-xs text-amber-400/80 mt-2 flex items-center gap-1"><svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path></svg> Disarankan menggunakan menu Transaksi untuk mengubah stok.</p>
                    </div>
                </div>

                <div class="mb-8">
                    <label for="description" class="block text-sm font-semibold text-slate-300 mb-2">Deskripsi (Opsional)</label>
                    <textarea name="description" id="description" rows="4" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-900/50 backdrop-blur-sm transition-all text-slate-200">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-700/50">
                    <a href="{{ route('products.index') }}" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white rounded-xl text-sm font-semibold transition-all border border-slate-700">Batal</a>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white rounded-xl text-sm font-semibold transition-all shadow-[0_0_15px_rgba(79,70,229,0.3)] hover:shadow-[0_0_25px_rgba(79,70,229,0.5)] transform hover:-translate-y-0.5 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Update Barang
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

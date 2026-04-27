<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400 tracking-tight">
                {{ __('Edit Kategori') }}
            </h2>
            <p class="text-slate-400 text-sm">Perbarui informasi kategori barang</p>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="glass-card p-8 shadow-2xl shadow-indigo-500/10 border-t-4 border-indigo-500">
            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-5">
                    <label for="name" class="block text-sm font-semibold text-slate-300 mb-2">Nama Kategori</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-900/50 backdrop-blur-sm transition-all text-slate-200" placeholder="Masukkan nama kategori..." required>
                </div>
                
                <div class="mb-8">
                    <label for="description" class="block text-sm font-semibold text-slate-300 mb-2">Deskripsi (Opsional)</label>
                    <textarea name="description" id="description" rows="4" class="w-full rounded-xl border-slate-600/50 focus:border-indigo-500 focus:ring-indigo-500/50 shadow-inner bg-slate-900/50 backdrop-blur-sm transition-all text-slate-200" placeholder="Berikan deskripsi singkat...">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-4 pt-4 border-t border-slate-700/50">
                    <a href="{{ route('categories.index') }}" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white rounded-xl text-sm font-semibold transition-all border border-slate-700">Batal</a>
                    <button type="submit" class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white rounded-xl text-sm font-semibold transition-all shadow-[0_0_15px_rgba(79,70,229,0.3)] hover:shadow-[0_0_25px_rgba(79,70,229,0.5)] transform hover:-translate-y-0.5 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        Update Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

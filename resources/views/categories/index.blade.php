<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col items-start gap-4 w-full">
            <div>
                <h2
                    class="text-2xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-cyan-400 tracking-tight">
                    {{ __('Manajemen Kategori') }}
                </h2>
                <p class="text-slate-400 text-sm mt-1">Kelola dan organisir kategori barang dalam sistem Anda</p>
            </div>
            @if(Auth::user()->isAdmin())
                <a href="{{ route('categories.create') }}"
                    class="px-5 py-2.5 bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white rounded-xl text-sm font-semibold transition-all duration-300 shadow-[0_0_15px_rgba(79,70,229,0.3)] hover:shadow-[0_0_25px_rgba(79,70,229,0.5)] transform hover:-translate-y-0.5 inline-flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Kategori Baru
                </a>
            @endif
        </div>
    </x-slot>

    <div class="glass-card p-0 overflow-hidden shadow-2xl shadow-indigo-500/10">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-800/80 backdrop-blur-md border-b border-slate-700/80">
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider w-16">No</th>
                        <th class="py-4 px-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-center w-16">Ikon</th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Nama Kategori
                        </th>
                        <th class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider">Deskripsi</th>
                        @if(Auth::user()->isAdmin())
                            <th
                                class="py-4 px-6 text-xs font-bold text-slate-400 uppercase tracking-wider text-center w-32">
                                Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/50">
                    @forelse($categories as $key => $category)
                        <tr class="hover:bg-slate-800/40 transition-all duration-200 group">
                            <td class="py-4 px-6 text-sm text-slate-500">{{ $categories->firstItem() + $key }}</td>
                            <td class="py-4 px-4 text-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($category->name) }}&background=random&color=fff&rounded=true&bold=true&size=128" alt="Icon" class="w-10 h-10 mx-auto shadow-sm ring-2 ring-slate-700/50 hover:scale-110 transition-transform duration-300">
                            </td>
                            <td
                                class="py-4 px-6 text-sm font-semibold text-slate-200 group-hover:text-indigo-300 transition-colors">
                                {{ $category->name }}</td>
                            <td class="py-4 px-6 text-sm text-slate-400">{{ $category->description ?? '-' }}</td>
                            @if(Auth::user()->isAdmin())
                                <td class="py-4 px-6 text-sm text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="{{ route('categories.edit', $category->id) }}"
                                            class="p-2 text-indigo-400 bg-indigo-500/10 hover:bg-indigo-500 hover:text-white rounded-lg transition-all duration-300 hover:shadow-[0_0_15px_rgba(99,102,241,0.5)] transform hover:-translate-y-0.5"
                                            title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </a>
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?');"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="p-2 text-rose-400 bg-rose-500/10 hover:bg-rose-500 hover:text-white rounded-lg transition-all duration-300 hover:shadow-[0_0_15px_rgba(244,63,94,0.5)] transform hover:-translate-y-0.5"
                                                title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-500">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-slate-600 mb-4" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    <p class="text-lg font-medium text-slate-400">Belum ada data kategori</p>
                                    <p class="text-sm mt-1">Silahkan tambah kategori baru untuk mulai mengelola.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-700/50 bg-slate-800/30">
            {{ $categories->links() }}
        </div>
    </div>
</x-app-layout>
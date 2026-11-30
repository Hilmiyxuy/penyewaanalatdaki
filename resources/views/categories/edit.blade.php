<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2 text-xs text-slate-400 mb-1">
                    <a href="{{ route('categories.index') }}" class="hover:text-emerald-400 transition">Kategori</a>
                    <span>/</span>
                    <span class="text-slate-300">Edit Kategori</span>
                </div>
                <h2 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                    Edit Kategori: {{ $category->name }}
                </h2>
            </div>
            <a href="{{ route('categories.index') }}"
               class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-300 bg-slate-800 hover:bg-slate-700 transition">
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="max-w-2xl mx-auto">
        <div class="p-6 sm:p-8 rounded-2xl bg-slate-900 border border-slate-800 shadow-sm">
            <form method="POST" action="{{ route('categories.update', $category) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                        Nama Kategori <span class="text-rose-400">*</span>
                    </label>
                    <input type="text"
                           id="name"
                           name="name"
                           value="{{ old('name', $category->name) }}"
                           required
                           class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                </div>

                <div>
                    <label for="description" class="block text-xs uppercase font-semibold tracking-wider text-slate-300 mb-1.5">
                        Deskripsi
                    </label>
                    <textarea id="description"
                              name="description"
                              rows="4"
                              class="w-full px-4 py-2.5 bg-slate-800 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">{{ old('description', $category->description) }}</textarea>
                </div>

                <div class="flex items-center justify-between pt-6 border-t border-slate-800">
                    <span class="text-xs text-slate-500">
                        Kategori ini saat ini digunakan oleh {{ $category->items()->count() }} alat pendakian.
                    </span>
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('categories.index') }}"
                           class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-400 hover:text-white hover:bg-slate-800 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-500 active:bg-emerald-700 shadow-lg shadow-emerald-900/30 transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

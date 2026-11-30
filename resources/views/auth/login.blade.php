<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-xl font-bold text-white tracking-tight">Masuk ke Sistem</h2>
        <p class="text-xs text-slate-400 mt-1">Masukkan email dan kata sandi petugas konter atau admin</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <div x-data="{
        fillCredentials(email, role) {
            $refs.emailInput.value = email;
            $refs.passwordInput.value = 'password';
        }
    }">
        <!-- Demo Accounts Quick Fill Pill Buttons -->
        <div class="mb-5 p-3 rounded-xl bg-slate-900/80 border border-slate-700/60">
            <span class="block text-xs font-semibold text-slate-300 mb-2 uppercase tracking-wider text-center">Pintasan Akun Demo (Bagian 10)</span>
            <div class="grid grid-cols-3 gap-2">
                <button type="button"
                        @click="fillCredentials('admin@demo.test', 'admin')"
                        class="px-2 py-2 text-xs font-medium rounded-lg bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-300 border border-emerald-500/30 transition flex flex-col items-center">
                    <span class="font-bold">Admin Demo</span>
                    <span class="text-[9px] text-emerald-400/80 truncate">admin@demo.test</span>
                </button>
                <button type="button"
                        @click="fillCredentials('staf@demo.test', 'staff')"
                        class="px-2 py-2 text-xs font-medium rounded-lg bg-teal-600/20 hover:bg-teal-600/30 text-teal-300 border border-teal-500/30 transition flex flex-col items-center">
                    <span class="font-bold">Staf Demo</span>
                    <span class="text-[9px] text-teal-400/80 truncate">staf@demo.test</span>
                </button>
                <button type="button"
                        @click="fillCredentials('customer@demo.test', 'customer')"
                        class="px-2 py-2 text-xs font-medium rounded-lg bg-indigo-600/20 hover:bg-indigo-600/30 text-indigo-300 border border-indigo-500/30 transition flex flex-col items-center">
                    <span class="font-bold">Customer</span>
                    <span class="text-[9px] text-indigo-400/80 truncate">customer@demo.test</span>
                </button>
            </div>
            <div class="text-[11px] text-slate-400 text-center mt-2">Kata sandi default: <code class="text-amber-300 bg-slate-800 px-1 py-0.5 rounded">password</code></div>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider mb-1">Alamat Email</label>
                <input id="email"
                       x-ref="emailInput"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       autocomplete="username"
                       placeholder="nama@demo.test"
                       class="w-full px-3.5 py-2.5 rounded-lg bg-white dark:bg-slate-900/90 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition text-sm" />
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label for="password" class="block text-xs font-semibold text-slate-700 dark:text-slate-300 uppercase tracking-wider">Kata Sandi</label>
                </div>
                <input id="password"
                       x-ref="passwordInput"
                       type="password"
                       name="password"
                       required
                       autocomplete="current-password"
                       placeholder="••••••••"
                       class="w-full px-3.5 py-2.5 rounded-lg bg-white dark:bg-slate-900/90 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition text-sm" />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between text-xs">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me"
                           type="checkbox"
                           class="rounded bg-slate-900 border-slate-700 text-emerald-600 focus:ring-emerald-500 focus:ring-offset-slate-900"
                           name="remember">
                    <span class="ms-2 text-slate-400">Ingat sesi saya</span>
                </label>
            </div>

            <div class="pt-2">
                <button type="submit"
                        class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition duration-150">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Masuk ke Sistem
                </button>
            </div>

            <!-- Link Daftar Akun Pelanggan -->
            <div class="mt-4 pt-4 border-t border-slate-700/60 text-center text-xs text-slate-400">
                Belum punya akun pelanggan?
                <a href="{{ route('register') }}" class="font-semibold text-emerald-400 hover:text-emerald-300 underline ms-1">
                    Daftar di sini
                </a>
            </div>
        </form>
    </div>
</x-guest-layout>

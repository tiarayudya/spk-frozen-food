<div id="login-view" class="min-h-screen flex items-center justify-center bg-[#F4F7FB] p-6 text-[#0F172A] zoom-in">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl border border-slate-200/80 overflow-hidden">
        <div class="bg-gradient-to-br from-[#1E293B] to-[#0284C7] p-8 text-center text-white">
            <div class="flex justify-center mb-3">
                @include('partials.logo', ['size' => 'w-16 h-16', 'variant' => 'login'])
            </div>
            <h1 id="login-store-name" class="text-2xl tracking-tight">Istana Frozen Food</h1>
            <p class="text-white/80 text-sm mt-1">Sistem Penunjang Keputusan Stok</p>
        </div>
        <form id="login-form" class="p-7 space-y-5">
            <div id="login-error" class="hidden bg-red-50 text-[#EF4444] border border-red-200 p-3 rounded-xl text-xs text-center"></div>

            <div class="space-y-1.5">
                <label class="text-xs text-[#0284C7] uppercase tracking-wider ml-1 block">Username</label>
                <div class="relative">
                    <i data-lucide="user" class="absolute left-4 top-1/2 -translate-y-1/2 text-[#0284C7] w-[18px]"></i>
                    <input type="text" id="login-username" placeholder="Masukkan username" class="w-full pl-11 pr-4 py-3 bg-[#F4F7FB] border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] transition-all" required>
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs text-[#0284C7] uppercase tracking-wider ml-1 block">Password</label>
                <div class="relative">
                    <i data-lucide="lock" class="absolute left-4 top-1/2 -translate-y-1/2 text-[#0284C7] w-[18px]"></i>
                    <input type="password" id="login-password" placeholder="Masukkan password" class="w-full pl-11 pr-12 py-3 bg-[#F4F7FB] border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] transition-all" required>
                    <button type="button" onclick="togglePassword('login-password', 'login-eye-icon')" class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 hover:text-[#0284C7] transition-colors">
                        <i id="login-eye-icon" data-lucide="eye" class="w-[18px]"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="w-full py-3.5 bg-[#0284C7] text-white rounded-xl hover:bg-[#0369A1] transition-all shadow-md shadow-[#0284C7]/20 uppercase tracking-wider text-xs mt-2">Masuk</button>
        </form>
    </div>
</div>

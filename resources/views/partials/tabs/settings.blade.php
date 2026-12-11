<div id="tab-settings" class="tab-content slide-in-bottom">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm h-fit">
            <h3 class="text-xl mb-6 flex items-center gap-3 text-[#0F172A]"><i data-lucide="package" class="text-[#0284C7] w-6 h-6"></i> Identitas Sistem</h3>
            <form id="form-settings-store" class="space-y-5">
                <div class="space-y-1.5">
                    <label class="text-xs text-slate-500 uppercase tracking-wider ml-1 block">Nama Toko</label>
                    <input type="text" id="set-store-name" class="w-full px-5 py-3.5 bg-[#F4F7FB] border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] transition-all text-[#0F172A]" required>
                </div>
                <button type="submit" class="w-full py-3.5 bg-[#0284C7] text-white rounded-xl flex items-center justify-center gap-2 hover:bg-[#0369A1] transition-all shadow-md shadow-[#0284C7]/20 uppercase tracking-wider text-xs">Perbarui Identitas</button>
            </form>
        </div>
        <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm h-fit">
            <h3 class="text-xl mb-6 flex items-center gap-3 text-[#0F172A]"><i data-lucide="user" class="text-[#0284C7] w-6 h-6"></i> Akun Admin</h3>
            <form id="form-settings-auth" class="space-y-5">
                <div class="space-y-1.5">
                    <label class="text-xs text-slate-500 uppercase tracking-wider ml-1 block">Username</label>
                    <input type="text" id="set-username" class="w-full px-5 py-3.5 bg-[#F4F7FB] border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] transition-all text-[#0F172A]" required>
                </div>
                <div class="space-y-1.5 relative">
                    <label class="text-xs text-slate-500 uppercase tracking-wider ml-1 block">Password</label>
                    <input type="password" id="set-password" class="w-full px-5 py-3.5 bg-[#F4F7FB] border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] transition-all text-[#0F172A]" required>
                    <button type="button" onclick="togglePassword('set-password', 'set-eye-icon')" class="absolute right-4 bottom-3.5 text-slate-400 hover:text-[#0284C7]">
                        <i id="set-eye-icon" data-lucide="eye" class="w-[18px]"></i>
                    </button>
                </div>
                <button type="submit" class="w-full py-3.5 bg-[#1E293B] text-white rounded-xl hover:bg-slate-800 transition-all shadow-md shadow-slate-900/15 uppercase tracking-wider text-xs">Simpan Akun</button>
            </form>
        </div>
    </div>
</div>

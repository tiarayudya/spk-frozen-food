<div id="tab-categories" class="tab-content slide-in-bottom">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm h-fit">
            <h3 class="text-xl mb-6 flex items-center gap-3 text-[#0F172A]"><i data-lucide="tags" class="text-[#0284C7] w-6 h-6"></i> <span id="category-form-title">Tambah Kategori</span></h3>
            <form id="form-category" class="space-y-5">
                <input type="hidden" id="category-id">
                <div class="space-y-1.5">
                    <label class="text-xs text-[#0284C7] uppercase tracking-wider ml-1 block">Nama Kategori</label>
                    <input type="text" id="input-category" placeholder="Masukkan nama kategori..." class="w-full px-5 py-3.5 bg-[#F4F7FB] border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] transition-all text-[#0F172A]" required>
                </div>
                <div class="flex gap-3">
                    <button type="button" id="btn-cancel-category" class="hidden flex-1 py-3.5 bg-[#F4F7FB] text-slate-500 border border-slate-200 rounded-xl hover:bg-slate-200/70 transition-all uppercase tracking-wider text-xs">Batal</button>
                    <button type="submit" id="btn-submit-category" class="flex-1 py-3.5 bg-[#0284C7] text-white rounded-xl flex items-center justify-center gap-2 hover:bg-[#0369A1] transition-all shadow-md shadow-[#0284C7]/20 uppercase tracking-wider text-xs">Simpan Kategori</button>
                </div>
            </form>
        </div>
        <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
            <h3 class="text-xl mb-6 flex items-center gap-3 text-[#0F172A]"><i data-lucide="star" class="text-[#F59E0B] w-6 h-6"></i> Daftar Kategori Terdaftar</h3>
            <div id="list-categories" class="space-y-2.5 max-h-[420px] overflow-y-auto pr-2 scrollbar-thin"></div>
        </div>
    </div>
</div>

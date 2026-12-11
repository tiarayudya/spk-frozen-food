<div id="tab-weights" class="tab-content slide-in-bottom">
    <div class="max-w-4xl bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm h-fit">
        <div class="flex flex-wrap justify-between items-start gap-4 mb-7">
            <div>
                <h3 class="text-2xl mb-1.5 flex items-center gap-3 text-[#0F172A]"><i data-lucide="sliders" class="text-[#0284C7] w-6 h-6"></i> Kriteria Penilaian SAW</h3>
                <p class="text-slate-500 text-sm">Tentukan bobot kepentingan kriteria (Total harus 100%).</p>
            </div>
            <div class="bg-[#F4F7FB] px-5 py-3 rounded-2xl border border-slate-200/80 text-center min-w-[120px]">
                <p class="text-xs text-[#0284C7] uppercase tracking-wider mb-0.5">Total Bobot</p>
                <p id="weight-total-display" class="text-2xl text-[#0284C7]">100%</p>
            </div>
        </div>

        <form id="form-weights" class="space-y-7">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2.5 bg-[#F4F7FB]/70 p-4 rounded-2xl border border-slate-100">
                    <div class="flex justify-between items-center px-1">
                        <label class="text-xs text-slate-600 uppercase tracking-wider">C1: Jumlah Stok (Cost)</label>
                        <span id="val-w-stock" class="text-sm text-[#0284C7]">30%</span>
                    </div>
                    <input type="range" id="w-stock" min="0" max="100" value="30" oninput="updateWeightVal('stock')" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#0284C7]">
                </div>
                <div class="space-y-2.5 bg-[#F4F7FB]/70 p-4 rounded-2xl border border-slate-100">
                    <div class="flex justify-between items-center px-1">
                        <label class="text-xs text-slate-600 uppercase tracking-wider">C2: Kecepatan Jual (Benefit)</label>
                        <span id="val-w-speed" class="text-sm text-[#0284C7]">35%</span>
                    </div>
                    <input type="range" id="w-speed" min="0" max="100" value="35" oninput="updateWeightVal('speed')" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#0284C7]">
                </div>
                <div class="space-y-2.5 bg-[#F4F7FB]/70 p-4 rounded-2xl border border-slate-100">
                    <div class="flex justify-between items-center px-1">
                        <label class="text-xs text-slate-600 uppercase tracking-wider">C3: Masa Simpan (Benefit)</label>
                        <span id="val-w-life" class="text-sm text-[#0284C7]">20%</span>
                    </div>
                    <input type="range" id="w-life" min="0" max="100" value="20" oninput="updateWeightVal('life')" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#0284C7]">
                </div>
                <div class="space-y-2.5 bg-[#F4F7FB]/70 p-4 rounded-2xl border border-slate-100">
                    <div class="flex justify-between items-center px-1">
                        <label class="text-xs text-slate-600 uppercase tracking-wider">C4: Harga Produk (Cost)</label>
                        <span id="val-w-price" class="text-sm text-[#0284C7]">15%</span>
                    </div>
                    <input type="range" id="w-price" min="0" max="100" value="15" oninput="updateWeightVal('price')" class="w-full h-2 bg-slate-200 rounded-lg appearance-none cursor-pointer accent-[#0284C7]">
                </div>
            </div>

            <div class="pt-5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-slate-500 text-xs italic">
                    <i data-lucide="info" class="w-4 h-4 text-[#0284C7]"></i> Perubahan bobot akan segera mengubah urutan prioritas di dashboard.
                </div>
                <button type="submit" class="px-8 py-3.5 bg-[#0284C7] text-white rounded-xl hover:bg-[#0369A1] transition-all shadow-md shadow-[#0284C7]/20 uppercase tracking-wider text-xs">Simpan Bobot</button>
            </div>
        </form>
    </div>
</div>

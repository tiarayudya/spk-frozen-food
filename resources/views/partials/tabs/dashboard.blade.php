<div id="tab-dashboard" class="tab-content active slide-in-bottom">
    <div class="space-y-6">
        <div class="bg-gradient-to-r from-[#1E293B] to-[#0284C7] text-white p-6 rounded-3xl shadow-md flex justify-between items-center relative overflow-hidden">
            <div class="relative z-10">
                <h3 class="text-xl mb-1">Status Gudang Hari Ini</h3>
                <p class="text-white/85 text-sm">Sistem mendeteksi <span id="dash-warning-count">0</span> produk prioritas restok.</p>
            </div>
            <div class="bg-white/15 p-4 rounded-2xl relative z-10 backdrop-blur-sm"><i data-lucide="bell" class="animate-bounce w-6 h-6"></i></div>
            <div class="absolute top-0 right-0 w-72 h-72 bg-white/5 rounded-full -mr-20 -mt-20"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm transition-all hover:shadow-md group">
                <div class="text-[#0284C7] w-10 h-10 rounded-xl flex items-center justify-center mb-3 transition-transform group-hover:scale-105 bg-[#0284C7]/10"><i data-lucide="package" class="w-5 h-5"></i></div>
                <p class="text-xs text-slate-400 uppercase tracking-wider">Total Produk</p>
                <p id="stat-total" class="text-3xl mt-1 text-[#0284C7]">0</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm transition-all hover:shadow-md group">
                <div class="text-[#EF4444] w-10 h-10 rounded-xl flex items-center justify-center mb-3 transition-transform group-hover:scale-105 bg-[#EF4444]/10"><i data-lucide="alert-triangle" class="w-5 h-5"></i></div>
                <p class="text-xs text-slate-400 uppercase tracking-wider">Stok Kritis</p>
                <p id="stat-kritis" class="text-3xl mt-1 text-[#EF4444]">0</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm transition-all hover:shadow-md group">
                <div class="text-[#F59E0B] w-10 h-10 rounded-xl flex items-center justify-center mb-3 transition-transform group-hover:scale-105 bg-[#F59E0B]/10"><i data-lucide="trending-down" class="w-5 h-5"></i></div>
                <p class="text-xs text-slate-400 uppercase tracking-wider">Peringatan</p>
                <p id="stat-peringatan" class="text-3xl mt-1 text-[#D97706]">0</p>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm transition-all hover:shadow-md group">
                <div class="text-[#0D9488] w-10 h-10 rounded-xl flex items-center justify-center mb-3 transition-transform group-hover:scale-105 bg-[#0D9488]/10"><i data-lucide="check-circle" class="w-5 h-5"></i></div>
                <p class="text-xs text-slate-400 uppercase tracking-wider">Stok Aman</p>
                <p id="stat-aman" class="text-3xl mt-1 text-[#0D9488]">0</p>
            </div>
        </div>

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 bg-[#F4F7FB]/80 border-b border-slate-200/80 flex justify-between items-center">
                <h4 class="text-lg text-[#0F172A]">Hasil Prioritas SPK <span id="dash-filter-text" class="text-[#0284C7] hidden"></span></h4>
                <div class="flex items-center gap-2 text-xs text-[#0284C7] bg-[#0284C7]/10 px-3.5 py-1.5 rounded-full uppercase tracking-wide">
                    <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i> Ranking Global
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-[#F4F7FB]/60 text-xs uppercase text-slate-500 tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-3.5">Peringkat</th>
                            <th class="px-6 py-3.5">Produk</th>
                            <th class="px-6 py-3.5">Stok Gudang</th>
                            <th class="px-6 py-3.5 text-right">Skor Analisis</th>
                            <th class="px-6 py-3.5 text-center">Aksi Keputusan</th>
                        </tr>
                    </thead>
                    <tbody id="table-dashboard" class="divide-y divide-slate-100"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

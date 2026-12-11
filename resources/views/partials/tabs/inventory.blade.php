<div id="tab-inventory" class="tab-content slide-in-bottom">
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-5 flex flex-wrap justify-between items-center gap-3 border-b border-slate-200/80">
            <h3 class="text-xl text-[#0F172A]">Database Inventori</h3>
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" id="btn-download-template" class="bg-[#F4F7FB] text-slate-600 border border-slate-200 px-4 py-2.5 rounded-xl flex items-center gap-2 hover:bg-slate-200/70 transition-all uppercase tracking-wider text-xs" title="Unduh contoh format CSV">
                    <i data-lucide="download" class="w-4 h-4"></i> Template CSV
                </button>
                <button type="button" id="btn-import-csv" class="bg-[#0D9488] text-white px-4 py-2.5 rounded-xl flex items-center gap-2 hover:bg-[#0F766E] transition-all shadow-md shadow-[#0D9488]/20 uppercase tracking-wider text-xs">
                    <i data-lucide="upload" class="w-4 h-4"></i> Import CSV
                </button>
                <input type="file" id="csv-file-input" accept=".csv,text/csv" class="hidden">
                <button type="button" onclick="openProductModal()" class="bg-[#0284C7] text-white px-5 py-2.5 rounded-xl flex items-center gap-2 hover:bg-[#0369A1] transition-all shadow-md shadow-[#0284C7]/20 uppercase tracking-wider text-xs">
                    <i data-lucide="plus" class="w-[18px]"></i> Tambah Produk
                </button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-[#F4F7FB]/60 text-xs uppercase text-slate-500 tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4">Foto</th>
                        <th class="px-6 py-4">Produk</th>
                        <th class="px-6 py-4">Kategori</th>
                        <th class="px-6 py-4 text-center">Stok</th>
                        <th class="px-6 py-4">Harga Satuan</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="table-inventory" class="divide-y divide-slate-100"></tbody>
            </table>
        </div>
    </div>
</div>

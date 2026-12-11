<div id="modal-product" class="hidden fixed inset-0 z-[100] flex items-center justify-center p-4 bg-[#0F172A]/60 backdrop-blur-sm">
    <div class="bg-white rounded-3xl w-full max-w-xl shadow-2xl flex flex-col max-h-[90vh] overflow-hidden zoom-in">
        <div class="px-7 py-5 bg-gradient-to-r from-[#1E293B] to-[#0284C7] text-white flex justify-between items-center shrink-0">
            <h3 id="modal-title" class="text-xl uppercase tracking-tight">Tambah Baru</h3>
            <button type="button" onclick="closeProductModal()" class="bg-white/15 hover:bg-white/25 p-2 rounded-xl transition-all"><i data-lucide="plus" class="rotate-45 w-5 h-5"></i></button>
        </div>

        <form id="form-product" class="p-7 overflow-y-auto grid grid-cols-2 gap-5 scrollbar-thin">
            <input type="hidden" id="prod-id">

            <div class="col-span-2 flex flex-col items-center justify-center border-2 border-dashed border-slate-300 rounded-2xl p-5 bg-[#F4F7FB] hover:border-[#0284C7]/50 transition-all group relative overflow-hidden h-40 shrink-0">
                <div id="photo-preview-container" class="hidden w-full h-full absolute inset-0">
                    <img id="photo-preview" src="" class="w-full h-full object-cover opacity-85" alt="Preview">
                    <div class="absolute inset-0 flex items-center justify-center z-10 pointer-events-none">
                        <div class="bg-white/95 px-4 py-2.5 rounded-xl shadow-lg flex items-center gap-2.5">
                            <i data-lucide="check-circle" class="text-[#0D9488] w-4 h-4"></i>
                            <span class="text-xs text-[#0F172A] uppercase tracking-wider">Foto Siap</span>
                        </div>
                    </div>
                </div>

                <div id="photo-placeholder" class="flex flex-col items-center justify-center">
                    <div class="bg-white p-3.5 rounded-2xl shadow-sm text-[#0284C7] mb-2.5 group-hover:scale-105 transition-transform"><i data-lucide="upload" class="w-6 h-6"></i></div>
                    <p class="text-xs text-slate-400 uppercase tracking-wider">Pilih Foto Produk</p>
                </div>

                <input type="file" id="prod-photo" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer z-20">
                <input type="hidden" id="prod-photo-base64">
            </div>

            <div class="col-span-2 space-y-1.5">
                <label class="text-xs text-[#0284C7] uppercase tracking-wider ml-1 block">Nama Produk</label>
                <input required type="text" id="prod-name" class="w-full px-4 py-3 bg-[#F4F7FB] border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] text-[#0F172A]">
            </div>

            <div class="space-y-1.5">
                <label class="text-xs text-[#0284C7] uppercase tracking-wider ml-1 block">Kategori</label>
                <select required id="prod-category" class="w-full px-4 py-3 bg-[#F4F7FB] border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] text-[#0F172A]"></select>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs text-[#0284C7] uppercase tracking-wider ml-1 block">Stok</label>
                <input required type="number" min="0" id="prod-stock" class="w-full px-4 py-3 bg-[#F4F7FB] border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] text-[#0F172A]">
            </div>

            <div class="space-y-1.5">
                <label class="text-xs text-[#0284C7] uppercase tracking-wider ml-1 block">Laju Jual</label>
                <select id="prod-speed" class="w-full px-4 py-3 bg-[#F4F7FB] border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] text-[#0F172A]">
                    <option value="Sangat Lambat">Sangat Lambat</option>
                    <option value="Lambat">Lambat</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Cepat">Cepat</option>
                    <option value="Sangat Cepat">Sangat Cepat</option>
                </select>
            </div>

            <div class="space-y-1.5">
                <label class="text-xs text-[#0284C7] uppercase tracking-wider ml-1 block">Masa Simpan</label>
                <select id="prod-life" class="w-full px-4 py-3 bg-[#F4F7FB] border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] text-[#0F172A]">
                    <option value="< 3 bulan">&lt; 3 bulan</option>
                    <option value="3-6 bulan">3-6 bulan</option>
                    <option value="6-9 bulan">6-9 bulan</option>
                    <option value="9-12 bulan">9-12 bulan</option>
                    <option value="12-24 bulan">12-24 bulan</option>
                </select>
            </div>

            <div class="col-span-2 space-y-1.5">
                <label class="text-xs text-[#0284C7] uppercase tracking-wider ml-1 block">Harga (Rp)</label>
                <input required type="number" min="0" id="prod-price" class="w-full px-4 py-3 bg-[#F4F7FB] border border-slate-200 rounded-xl outline-none focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] text-[#0F172A]">
            </div>

            <div class="col-span-2 pt-3 flex gap-3">
                <button type="button" onclick="closeProductModal()" class="flex-1 py-3.5 text-slate-500 hover:bg-slate-200/70 uppercase tracking-wider bg-[#F4F7FB] rounded-xl text-xs transition-all">Batal</button>
                <button type="submit" class="flex-1 py-3.5 bg-[#0284C7] hover:bg-[#0369A1] text-white rounded-xl uppercase tracking-wider text-xs shadow-md shadow-[#0284C7]/20 transition-all">Simpan</button>
            </div>
        </form>
    </div>
</div>

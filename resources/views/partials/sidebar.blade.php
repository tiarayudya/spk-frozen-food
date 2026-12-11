<aside class="w-64 bg-[#1E293B] text-white flex flex-col shadow-xl shrink-0 h-full">
    <div class="px-6 py-6 flex items-center gap-3 border-b border-slate-700/60">
        @include('partials.logo', ['size' => 'w-10 h-10', 'variant' => 'sidebar'])
        <h1 id="sidebar-store-name" class="text-lg tracking-tight truncate">Istana Frozen Food</h1>
    </div>
    <nav class="flex-1 px-3 py-4 space-y-1.5 overflow-y-auto">
        <button type="button" onclick="switchTab('dashboard')" id="nav-dashboard" class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all bg-[#0284C7] text-white"><i data-lucide="layout-dashboard" class="w-[18px]"></i> Dashboard</button>
        <button type="button" onclick="switchTab('inventory')" id="nav-inventory" class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all hover:bg-[#0284C7]/15 text-slate-300"><i data-lucide="package" class="w-[18px]"></i> Inventori Produk</button>
        <button type="button" onclick="switchTab('categories')" id="nav-categories" class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all hover:bg-[#0284C7]/15 text-slate-300"><i data-lucide="tags" class="w-[18px]"></i> Kelola Kategori</button>
        <button type="button" onclick="switchTab('weights')" id="nav-weights" class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all hover:bg-[#0284C7]/15 text-slate-300"><i data-lucide="sliders" class="w-[18px]"></i> Bobot Kriteria</button>
        <button type="button" onclick="switchTab('analysis')" id="nav-analysis" class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all hover:bg-[#0284C7]/15 text-slate-300"><i data-lucide="trending-down" class="w-[18px]"></i> Analisis SAW</button>
        <button type="button" onclick="switchTab('settings')" id="nav-settings" class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all hover:bg-[#0284C7]/15 text-slate-300"><i data-lucide="settings" class="w-[18px]"></i> Pengaturan</button>
    </nav>
    <div class="p-5 mt-auto border-t border-slate-700/60">
        <button type="button" onclick="logout()" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-slate-300 hover:text-white hover:bg-slate-700/50 transition-all text-sm"><i data-lucide="log-out" class="w-4 h-4"></i> Keluar Sesi</button>
    </div>
</aside>

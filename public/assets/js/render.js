// --- RENDER ENGINE & NOTIFIKASI ---
function escapeAttr(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');
}

function showNotification(type, message) {
    const container = document.getElementById('toast-container');
    let bgClass = 'bg-[#0284C7]';
    if (type === 'success') bgClass = 'bg-[#0D9488]';
    else if (type === 'error') bgClass = 'bg-[#EF4444]';
    const iconName = type === 'success' ? 'check-circle' : 'info';

    const toast = document.createElement('div');
    toast.className = `fixed top-6 left-1/2 -translate-x-1/2 z-[200] px-6 py-3 rounded-2xl shadow-2xl text-white flex items-center gap-3 slide-in-top ${bgClass}`;

    const icon = document.createElement('i');
    icon.setAttribute('data-lucide', iconName);
    icon.className = 'w-5 h-5';

    const text = document.createElement('span');
    text.textContent = message;

    toast.appendChild(icon);
    toast.appendChild(text);

    container.appendChild(toast);
    lucide.createIcons();

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transition = 'opacity 0.3s';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

function updateAllViews() {
    const data = getProcessedData();
    renderDashboard(data);
    renderInventory(data.list);
    renderCategories();
    renderAnalysis(data.list);
    lucide.createIcons();
}

function renderDashboard(data) {
    document.getElementById('stat-total').innerText = data.stats.total;
    document.getElementById('stat-kritis').innerText = data.stats.kritis;
    document.getElementById('stat-peringatan').innerText = data.stats.peringatan;
    document.getElementById('stat-aman').innerText = data.stats.aman;
    document.getElementById('dash-warning-count').innerText = data.stats.kritis + data.stats.peringatan;

    const filterText = document.getElementById('dash-filter-text');
    if (searchTerm) {
        filterText.innerText = `- Filter: "${searchTerm}"`;
        filterText.classList.remove('hidden');
    } else {
        filterText.classList.add('hidden');
    }

    const tbody = document.getElementById('table-dashboard');
    if (data.list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-16 text-center text-slate-400 uppercase tracking-wider">Produk tidak ditemukan</td></tr>`;
        return;
    }

    tbody.innerHTML = data.list.map(p => `
        <tr class="hover:bg-[#F4F7FB]/80 transition-all group">
            <td class="px-6 py-4"><span class="w-8 h-8 flex items-center justify-center rounded-xl text-xs ${p.globalRank <= 3 ? 'bg-[#0284C7] text-white' : 'bg-[#F4F7FB] text-slate-500'}">${p.globalRank}</span></td>
            <td class="px-6 py-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 bg-[#F4F7FB] rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center shrink-0">
                        ${p.photo ? `<img src="${escapeAttr(p.photo)}" class="w-full h-full object-cover">` : `<i data-lucide="image" class="text-slate-300 w-5 h-5"></i>`}
                    </div>
                    <div>
                        <p class="text-[#0F172A] text-sm uppercase tracking-tight">${escapeAttr(p.name)}</p>
                        <div class="flex items-center gap-2 mt-1">
                            <span class="text-xs bg-[#0284C7]/10 text-[#0284C7] px-2 py-0.5 rounded uppercase">${escapeAttr(p.category)}</span>
                            <span class="text-xs px-2 py-0.5 rounded uppercase border ${p.color}">${p.status}</span>
                        </div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 text-slate-700">${p.currentStock} Unit</td>
            <td class="px-6 py-4 text-right">
                <div class="text-[#0284C7] text-lg">${(p.score * 100).toFixed(1)}%</div>
                <div class="w-24 bg-slate-100 h-1.5 rounded-full overflow-hidden ml-auto mt-1"><div class="bg-[#0284C7] h-full" style="width: ${p.score * 100}%"></div></div>
            </td>
            <td class="px-6 py-4">
                <div class="flex justify-center gap-2">
                    <button type="button" data-name="${escapeAttr(p.name)}" class="btn-postpone p-2.5 bg-[#F4F7FB] text-slate-400 rounded-xl hover:text-[#0284C7] hover:bg-[#0284C7]/10 transition-all" title="Tunda"><i data-lucide="clock" class="w-4 h-4"></i></button>
                    <button type="button" data-name="${escapeAttr(p.name)}" class="btn-contact p-2.5 bg-[#0284C7]/10 text-[#0284C7] rounded-xl hover:bg-[#0284C7] hover:text-white transition-all" title="Restok"><i data-lucide="phone" class="w-4 h-4"></i></button>
                </div>
            </td>
        </tr>
    `).join('');
}

function renderInventory(list) {
    const tbody = document.getElementById('table-inventory');
    if (list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-16 text-center text-slate-400 italic">Data tidak ditemukan.</td></tr>`;
        return;
    }

    tbody.innerHTML = list.map(p => `
        <tr class="hover:bg-[#F4F7FB]/80 transition-all group">
            <td class="px-6 py-4">
                <div class="w-12 h-12 bg-[#F4F7FB] rounded-xl overflow-hidden border border-slate-200 flex items-center justify-center">
                    ${p.photo ? `<img src="${escapeAttr(p.photo)}" class="w-full h-full object-cover">` : `<i data-lucide="image" class="text-slate-300 w-5 h-5"></i>`}
                </div>
            </td>
            <td class="px-6 py-4">
                <p class="text-[#0F172A] uppercase tracking-tight">${escapeAttr(p.name)}</p>
                <p class="text-xs text-[#0284C7] uppercase">${escapeAttr(p.salesSpeed)}</p>
            </td>
            <td class="px-6 py-4"><span class="bg-[#F4F7FB] border border-slate-200 px-3 py-1 rounded-lg text-xs text-slate-600 uppercase">${escapeAttr(p.category)}</span></td>
            <td class="px-6 py-4 text-center text-slate-700">${p.currentStock}</td>
            <td class="px-6 py-4 text-sm text-slate-700">Rp ${p.price.toLocaleString('id-ID')}</td>
            <td class="px-6 py-4 text-right">
                <div class="flex justify-end gap-1.5 opacity-75 group-hover:opacity-100 transition-all">
                    <button type="button" onclick="openProductModal(${p.id})" class="p-2.5 bg-[#0284C7]/10 hover:bg-[#0284C7] text-[#0284C7] hover:text-white rounded-xl transition-all" title="Edit"><i data-lucide="edit-3" class="w-[18px]"></i></button>
                    <button type="button" onclick="deleteProduct(${p.id})" class="p-2.5 bg-[#EF4444]/10 hover:bg-[#EF4444] text-[#EF4444] hover:text-white rounded-xl transition-all" title="Hapus"><i data-lucide="trash-2" class="w-[18px]"></i></button>
                </div>
            </td>
        </tr>
    `).join('');
}

function renderCategories() {
    const listContainer = document.getElementById('list-categories');
    const items = categoryItems.length > 0
        ? categoryItems
        : categories.map(name => ({ id: null, name }));

    if (items.length === 0) {
        listContainer.innerHTML = `<div class="text-center py-10 text-slate-400 italic">Belum ada kategori yang ditambahkan.</div>`;
    } else {
        listContainer.innerHTML = items.map(cat => `
            <div class="flex justify-between items-center px-5 py-3.5 bg-[#F4F7FB] rounded-2xl group hover:bg-[#0284C7]/5 transition-all border border-slate-200/60 hover:border-[#0284C7]/30">
                <span class="text-[#0F172A] tracking-tight uppercase text-sm">${escapeAttr(cat.name)}</span>
                <div class="flex items-center gap-1.5">
                    ${cat.id ? `<button type="button" data-id="${cat.id}" data-category="${escapeAttr(cat.name)}" class="btn-edit-category text-slate-400 hover:text-[#0284C7] transition-all bg-white p-2 rounded-xl shadow-sm border border-slate-100" title="Edit Kategori"><i data-lucide="edit-3" class="w-4 h-4"></i></button>` : ''}
                    <button type="button" data-id="${cat.id ?? ''}" data-category="${escapeAttr(cat.name)}" class="btn-remove-category text-slate-400 hover:text-[#EF4444] transition-all bg-white p-2 rounded-xl shadow-sm border border-slate-100" title="Hapus Kategori"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                </div>
            </div>
        `).join('');
    }

    const selectCat = document.getElementById('prod-category');
    selectCat.innerHTML = `<option value="">Pilih</option>` + categories.map(c => `<option value="${escapeAttr(c)}">${escapeAttr(c)}</option>`).join('');
}

function renderAnalysis(list) {
    const container = document.getElementById('grid-analysis');
    if (list.length === 0) {
        container.innerHTML = `<div class="col-span-full py-16 text-center text-slate-400 uppercase tracking-wider">Hasil analisis tidak ditemukan.</div>`;
        return;
    }

    container.innerHTML = list.map(p => `
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm relative overflow-hidden group hover:shadow-xl transition-all duration-300 hover:border-[#0284C7]/30">
            <div class="w-full h-44 bg-[#F4F7FB] relative flex items-center justify-center">
                ${p.photo ? `<img src="${escapeAttr(p.photo)}" class="w-full h-full object-cover">` : `<i data-lucide="image" class="text-slate-300 w-12 h-12 stroke-1"></i>`}
                <div class="absolute top-3 right-3 flex flex-col gap-1.5">
                    <span class="px-3.5 py-1 rounded-full text-xs uppercase tracking-wider shadow-sm border bg-white/95 ${p.color}">${p.status}</span>
                    <span class="bg-[#1E293B] text-white px-3.5 py-1 rounded-full text-xs uppercase tracking-wider shadow-sm text-center">Rank #${p.globalRank}</span>
                </div>
            </div>
            <div class="p-6">
                <div class="mb-5">
                    <p class="text-xs text-[#0284C7] uppercase tracking-wider mb-1">${escapeAttr(p.category)}</p>
                    <h4 class="text-[#0F172A] text-xl leading-tight line-clamp-1 uppercase tracking-tight">${escapeAttr(p.name)}</h4>
                </div>
                <div class="space-y-2.5 mb-5">
                    <div class="flex justify-between items-center text-xs text-slate-500 uppercase tracking-wider"><span>Skor Analisis SAW</span><span class="text-[#0284C7] text-lg">${(p.score * 100).toFixed(1)}%</span></div>
                    <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden p-0.5 border border-slate-200/60">
                        <div class="bg-[#0284C7] h-full rounded-full transition-all duration-1000" style="width: ${p.score * 100}%"></div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 text-xs text-slate-600 uppercase tracking-wide pt-4 border-t border-slate-100">
                    <div class="flex items-center gap-2 bg-[#F4F7FB] p-2.5 rounded-xl"><i data-lucide="zap" class="w-3.5 h-3.5 text-[#0284C7]"></i> ${escapeAttr(p.salesSpeed)}</div>
                    <div class="flex items-center gap-2 bg-[#F4F7FB] p-2.5 rounded-xl"><i data-lucide="calendar" class="w-3.5 h-3.5 text-[#F59E0B]"></i> ${escapeAttr(p.shelfLife)}</div>
                </div>
            </div>
        </div>
    `).join('');
}

function syncTempSettings() {
    document.getElementById('w-stock').value = weights.stock;
    document.getElementById('w-speed').value = weights.speed;
    document.getElementById('w-life').value = weights.life;
    document.getElementById('w-price').value = weights.price;
    ['stock', 'speed', 'life', 'price'].forEach(updateWeightVal);

    document.getElementById('set-store-name').value = settings.storeName;
    document.getElementById('set-username').value = settings.auth.username;
    document.getElementById('set-password').value = settings.auth.password;
}

function updateWeightVal(key) {
    const val = document.getElementById(`w-${key}`).value;
    document.getElementById(`val-w-${key}`).innerText = `${val}%`;

    const total = parseInt(document.getElementById('w-stock').value, 10) +
        parseInt(document.getElementById('w-speed').value, 10) +
        parseInt(document.getElementById('w-life').value, 10) +
        parseInt(document.getElementById('w-price').value, 10);

    const totalDisplay = document.getElementById('weight-total-display');
    totalDisplay.innerText = `${total}%`;
    totalDisplay.className = `text-2xl ${total === 100 ? 'text-[#0284C7]' : 'text-[#EF4444]'}`;
}

function syncSettingsToUI() {
    document.getElementById('login-store-name').innerText = settings.storeName;
    document.getElementById('sidebar-store-name').innerText = settings.storeName;
    titles['dashboard'] = settings.dashboardTitle;
    if (activeTab === 'dashboard') {
        document.getElementById('header-title').innerText = settings.dashboardTitle;
    }
}

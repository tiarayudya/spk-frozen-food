// --- INISIALISASI & EVENT HANDLERS ---
document.addEventListener('DOMContentLoaded', () => {
    lucide.createIcons();
    syncSettingsToUI();
    loadKategoriDariDatabase();
    loadDataDariDatabase(); // Panggil data saat web pertama kali dibuka
});

// --- AUTENTIKASI ---
document.getElementById('login-form').addEventListener('submit', (e) => {
    e.preventDefault();
    const u = document.getElementById('login-username').value;
    const p = document.getElementById('login-password').value;

    if (u === settings.auth.username && p === settings.auth.password) {
        document.getElementById('login-view').classList.add('hidden');
        document.getElementById('app-view').classList.remove('hidden');
        document.getElementById('login-error').classList.add('hidden');
        document.getElementById('login-form').reset();
        updateAllViews();
    } else {
        const err = document.getElementById('login-error');
        err.innerText = 'Username atau password salah!';
        err.classList.remove('hidden');
    }
});

function logout() {
    document.getElementById('app-view').classList.add('hidden');
    document.getElementById('login-view').classList.remove('hidden');
}

function togglePassword(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.setAttribute('data-lucide', 'eye-off');
    } else {
        input.type = 'password';
        icon.setAttribute('data-lucide', 'eye');
    }
    lucide.createIcons();
}

// --- NAVIGASI TABS ---
function switchTab(tabId) {
    activeTab = tabId;
    document.querySelectorAll('.tab-content').forEach(el => el.classList.remove('active'));
    document.getElementById(`tab-${tabId}`).classList.add('active');

    document.querySelectorAll('.nav-item').forEach(btn => {
        btn.className = 'nav-item w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all hover:bg-[#0284C7]/15 text-slate-300';
    });
    document.getElementById(`nav-${tabId}`).className = 'nav-item w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all bg-[#0284C7] text-white';

    document.getElementById('header-title').innerText = titles[tabId];
    syncTempSettings();
    updateAllViews();
}

// --- PENCARIAN GLOBAL ---
document.getElementById('global-search').addEventListener('input', (e) => {
    searchTerm = e.target.value.toLowerCase();
    updateAllViews();
});

// --- AKSI DASHBOARD & KATEGORI (EVENT DELEGATION) ---
function actionPostpone(name) {
    showNotification('info', `Keputusan restok untuk ${name} ditunda.`);
}

function actionContact(name) {
    showNotification('success', `Menghubungi supplier untuk restok ${name}...`);
}

function resetCategoryForm() {
    document.getElementById('category-id').value = '';
    document.getElementById('input-category').value = '';
    document.getElementById('category-form-title').innerText = 'Tambah Kategori';
    document.getElementById('btn-submit-category').innerText = 'Simpan Kategori';
    document.getElementById('btn-cancel-category').classList.add('hidden');
}

async function removeCategory(id, cat) {
    if (!confirm(`Hapus kategori "${cat}"?`)) return;

    if (id) {
        try {
            const result = await deleteCategoryFromDatabase(id);
            if (result.status === 'success') {
                resetCategoryForm();
                await loadKategoriDariDatabase();
                showNotification('info', 'Kategori berhasil dihapus dari database');
            } else {
                showNotification('error', 'Gagal: ' + result.message);
            }
        } catch (error) {
            showNotification('error', 'Gagal menghapus kategori dari server');
        }
    } else {
        categories = categories.filter(c => c !== cat);
        updateAllViews();
    }
}

document.getElementById('table-dashboard').addEventListener('click', (e) => {
    const postponeBtn = e.target.closest('.btn-postpone');
    if (postponeBtn) {
        actionPostpone(postponeBtn.dataset.name);
        return;
    }

    const contactBtn = e.target.closest('.btn-contact');
    if (contactBtn) {
        actionContact(contactBtn.dataset.name);
    }
});

document.getElementById('list-categories').addEventListener('click', (e) => {
    const editBtn = e.target.closest('.btn-edit-category');
    if (editBtn) {
        document.getElementById('category-id').value = editBtn.dataset.id;
        document.getElementById('input-category').value = editBtn.dataset.category;
        document.getElementById('category-form-title').innerText = 'Edit Kategori';
        document.getElementById('btn-submit-category').innerText = 'Perbarui Kategori';
        document.getElementById('btn-cancel-category').classList.remove('hidden');
        document.getElementById('input-category').focus();
        return;
    }

    const removeBtn = e.target.closest('.btn-remove-category');
    if (removeBtn) {
        const id = removeBtn.dataset.id ? parseInt(removeBtn.dataset.id, 10) : null;
        removeCategory(id, removeBtn.dataset.category);
    }
});

document.getElementById('btn-cancel-category').addEventListener('click', () => {
    resetCategoryForm();
});

document.getElementById('form-category').addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = document.getElementById('category-id').value || null;
    const val = document.getElementById('input-category').value.trim();
    if (!val) return;

    try {
        const result = await saveCategoryToDatabase({ id, name: val });
        if (result.status === 'success') {
            resetCategoryForm();
            await loadKategoriDariDatabase();
            await loadDataDariDatabase();
            showNotification('success', id ? 'Kategori berhasil diperbarui' : 'Kategori baru ditambahkan ke database');
        } else {
            showNotification('error', 'Gagal: ' + result.message);
        }
    } catch (error) {
        showNotification('error', 'Gagal menyimpan kategori ke server!');
    }
});

// --- MODAL PRODUK (CRUD) ---
document.getElementById('prod-photo').addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onloadend = () => {
            document.getElementById('prod-photo-base64').value = reader.result;
            document.getElementById('photo-preview').src = reader.result;
            document.getElementById('photo-preview-container').classList.remove('hidden');
            document.getElementById('photo-placeholder').classList.add('hidden');
        };
        reader.readAsDataURL(file);
    }
});

function openProductModal(id = null) {
    const modal = document.getElementById('modal-product');
    const title = document.getElementById('modal-title');
    document.getElementById('form-product').reset();
    document.getElementById('photo-preview-container').classList.add('hidden');
    document.getElementById('photo-placeholder').classList.remove('hidden');
    document.getElementById('prod-photo-base64').value = '';
    document.getElementById('prod-id').value = '';

    const categorySelect = document.getElementById('prod-category');

    if (id) {
        title.innerText = 'Edit Data';
        const p = products.find(x => x.id === id);
        if (!p) return;

        // Pastikan kategori lama tetap ada di dropdown jika sebelumnya dihapus dari daftar kategori
        if (p.category && !Array.from(categorySelect.options).some(opt => opt.value === p.category)) {
            const extraOption = document.createElement('option');
            extraOption.value = p.category;
            extraOption.textContent = p.category;
            categorySelect.appendChild(extraOption);
        }

        document.getElementById('prod-id').value = p.id;
        document.getElementById('prod-name').value = p.name;
        categorySelect.value = p.category;
        document.getElementById('prod-stock').value = p.currentStock;
        document.getElementById('prod-speed').value = p.salesSpeed;
        document.getElementById('prod-life').value = p.shelfLife;
        document.getElementById('prod-price').value = p.price;

        if (p.photo) {
            document.getElementById('prod-photo-base64').value = p.photo;
            document.getElementById('photo-preview').src = p.photo;
            document.getElementById('photo-preview-container').classList.remove('hidden');
            document.getElementById('photo-placeholder').classList.add('hidden');
        }
    } else {
        title.innerText = 'Tambah Baru';
        categorySelect.value = categories[0] || '';
        document.getElementById('prod-speed').value = 'Sedang';
        document.getElementById('prod-life').value = '6-9 bulan';
    }
    modal.classList.remove('hidden');
}

function closeProductModal() {
    document.getElementById('modal-product').classList.add('hidden');
}

document.getElementById('form-product').addEventListener('submit', async (e) => {
    e.preventDefault();

    const data = {
        id: document.getElementById('prod-id').value || null,
        name: document.getElementById('prod-name').value,
        category: document.getElementById('prod-category').value,
        currentStock: parseInt(document.getElementById('prod-stock').value, 10),
        salesSpeed: document.getElementById('prod-speed').value,
        shelfLife: document.getElementById('prod-life').value,
        price: parseInt(document.getElementById('prod-price').value, 10),
        photo: document.getElementById('prod-photo-base64').value || null
    };

    try {
        const result = await saveProductToDatabase(data);
        if (result.status === 'success') {
            closeProductModal();
            showNotification('success', 'Data produk berhasil disimpan');
            loadDataDariDatabase();
        } else {
            showNotification('error', 'Gagal: ' + result.message);
        }
    } catch (error) {
        console.error(error);
        showNotification('error', 'Gagal menghubungi server!');
    }
});

// --- PENGATURAN & BOBOT ---
document.getElementById('form-weights').addEventListener('submit', (e) => {
    e.preventDefault();
    const wS = parseInt(document.getElementById('w-stock').value, 10);
    const wSp = parseInt(document.getElementById('w-speed').value, 10);
    const wL = parseInt(document.getElementById('w-life').value, 10);
    const wP = parseInt(document.getElementById('w-price').value, 10);
    const total = wS + wSp + wL + wP;

    if (total !== 100) {
        showNotification('info', `Total bobot harus 100%. Saat ini: ${total}%`);
        return;
    }

    weights = { stock: wS, speed: wSp, life: wL, price: wP };
    updateAllViews();
    showNotification('success', 'Bobot kriteria berhasil diperbarui');
});

document.getElementById('form-settings-store').addEventListener('submit', (e) => {
    e.preventDefault();
    settings.storeName = document.getElementById('set-store-name').value;
    syncSettingsToUI();
    showNotification('success', 'Pengaturan sistem berhasil diperbarui');
});

document.getElementById('form-settings-auth').addEventListener('submit', (e) => {
    e.preventDefault();
    settings.auth.username = document.getElementById('set-username').value;
    settings.auth.password = document.getElementById('set-password').value;
    showNotification('success', 'Pengaturan sistem berhasil diperbarui');
});

// --- IMPORT & TEMPLATE CSV ---
document.getElementById('btn-download-template').addEventListener('click', () => {
    const csvContent = [
        'name,category,currentStock,salesSpeed,shelfLife,price',
        'Nugget Ayam Crispy 500g,Olahan Ayam,15,Cepat,6-9 bulan,32000',
        'Bakso Sapi Premium 500g,Olahan Sapi,8,Sangat Cepat,3-6 bulan,45000'
    ].join('\n');

    const blob = new Blob(['\uFEFF' + csvContent], { type: 'text/csv;charset=utf-8;' });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    link.href = url;
    link.setAttribute('download', 'template_produk_spk.csv');
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
});

document.getElementById('btn-import-csv').addEventListener('click', () => {
    document.getElementById('csv-file-input').click();
});

document.getElementById('csv-file-input').addEventListener('change', async (e) => {
    const file = e.target.files[0];
    if (!file) return;

    if (!file.name.toLowerCase().endsWith('.csv')) {
        showNotification('error', 'Format file harus .csv');
        e.target.value = '';
        return;
    }

    if (file.size === 0 || file.size > 5 * 1024 * 1024) {
        showNotification('error', 'File CSV tidak boleh kosong dan maksimal 5 MB');
        e.target.value = '';
        return;
    }

    try {
        const result = await uploadCsvToDatabase(file);
        if (result.status === 'success') {
            showNotification('success', `${result.inserted} produk berhasil diimpor dari CSV`);
            loadDataDariDatabase();
        } else {
            showNotification('error', 'Gagal impor CSV: ' + result.message);
        }
    } catch (error) {
        console.error(error);
        showNotification('error', 'Gagal mengunggah file CSV ke server!');
    } finally {
        e.target.value = '';
    }
});

// --- UNDUH PDF HASIL ANALISIS SAW ---
document.getElementById('btn-export-pdf').addEventListener('click', () => {
    const data = getProcessedData();
    if (data.list.length === 0) {
        showNotification('info', 'Belum ada data produk untuk diunduh sebagai PDF');
        return;
    }

    if (!window.jspdf || !window.jspdf.jsPDF) {
        showNotification('error', 'Library PDF belum termuat. Periksa koneksi internet Anda.');
        return;
    }

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'landscape', unit: 'mm', format: 'a4' });

    const tanggal = new Date().toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
    });

    doc.setFontSize(16);
    doc.setTextColor(15, 23, 42);
    doc.text(`${settings.storeName} - Laporan Hasil Analisis SPK (SAW)`, 14, 16);

    doc.setFontSize(10);
    doc.setTextColor(100, 116, 139);
    doc.text(
        `Tanggal Cetak: ${tanggal}   |   Bobot: Stok ${weights.stock}%, Kecepatan Jual ${weights.speed}%, Masa Simpan ${weights.life}%, Harga ${weights.price}%`,
        14,
        23
    );

    const rows = data.list.map(p => [
        `#${p.globalRank}`,
        p.name,
        p.category,
        `${p.currentStock} Unit`,
        p.salesSpeed,
        p.shelfLife,
        `Rp ${p.price.toLocaleString('id-ID')}`,
        `${(p.score * 100).toFixed(1)}%`,
        p.status
    ]);

    doc.autoTable({
        startY: 28,
        head: [['Rank', 'Nama Produk', 'Kategori', 'Stok', 'Laju Jual', 'Masa Simpan', 'Harga', 'Skor SAW', 'Status']],
        body: rows,
        styles: { fontSize: 9, cellPadding: 3 },
        headStyles: { fillColor: [2, 132, 199], textColor: [255, 255, 255] },
        alternateRowStyles: { fillColor: [244, 247, 251] }
    });

    const safeStoreName = settings.storeName.replace(/[^a-zA-Z0-9_-]+/g, '_');
    doc.save(`Laporan_Analisis_SAW_${safeStoreName}.pdf`);
    showNotification('success', 'Laporan PDF berhasil diunduh');
});

// --- KOMUNIKASI API DATABASE ---

function getApiUrl(key, fallback) {
    return (window.API_URLS && window.API_URLS[key]) ? window.API_URLS[key] : fallback;
}

// Mengambil data dari endpoint Laravel /api/tampil
async function loadDataDariDatabase() {
    try {
        const response = await fetch(getApiUrl('tampil', 'api/tampil'));
        const data = await response.json();

        if (!response.ok || !Array.isArray(data)) {
            const errorMsg = (data && data.message) ? data.message : 'Format data dari server tidak valid';
            throw new Error(errorMsg);
        }

        // Konversi tipe data agar sesuai dengan logika perhitungan SPK
        products = data.map(p => ({
            ...p,
            id: parseInt(p.id, 10),
            currentStock: parseInt(p.currentStock, 10),
            price: parseInt(p.price, 10)
        }));

        updateAllViews();
    } catch (error) {
        console.error('Gagal load database:', error);
        showNotification('error', 'Gagal memuat data dari database!');
    }
}

// Menyimpan (Tambah / Edit) data ke endpoint Laravel /api/simpan
async function saveProductToDatabase(data) {
    const response = await fetch(getApiUrl('simpan', 'api/simpan'), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(data)
    });
    return await response.json();
}

// Menghapus data dari endpoint Laravel /api/hapus
async function deleteProduct(id) {
    if (confirm('Yakin ingin menghapus produk ini dari database?')) {
        try {
            const response = await fetch(getApiUrl('hapus', 'api/hapus'), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ id: id })
            });

            const result = await response.json();
            if (result.status === 'success') {
                showNotification('info', 'Produk telah dihapus dari database');
                loadDataDariDatabase();
            } else {
                showNotification('error', 'Gagal: ' + result.message);
            }
        } catch (error) {
            showNotification('error', 'Gagal menghubungi server');
        }
    }
}

// Mengimpor data produk dari file CSV ke endpoint Laravel /api/import-csv
async function uploadCsvToDatabase(file) {
    const formData = new FormData();
    formData.append('file', file);

    const response = await fetch(getApiUrl('importCsv', 'api/import-csv'), {
        method: 'POST',
        headers: {
            'Accept': 'application/json'
        },
        body: formData
    });
    return await response.json();
}

// Mengambil daftar kategori dari database
async function loadKategoriDariDatabase() {
    try {
        const response = await fetch(getApiUrl('kategoriTampil', 'api/kategori'));
        const data = await response.json();

        if (!response.ok || !Array.isArray(data)) {
            throw new Error('Gagal memuat kategori');
        }

        categoryItems = data.map(c => ({
            id: parseInt(c.id, 10),
            name: c.name
        }));
        categories = categoryItems.map(c => c.name);
        renderCategories();
        lucide.createIcons();
    } catch (error) {
        console.error('Gagal load kategori:', error);
    }
}

// Menambah atau mengubah kategori di database
async function saveCategoryToDatabase(payload) {
    const response = await fetch(getApiUrl('kategoriSimpan', 'api/kategori/simpan'), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(payload)
    });
    return await response.json();
}

// Menghapus kategori dari database
async function deleteCategoryFromDatabase(id) {
    const response = await fetch(getApiUrl('kategoriHapus', 'api/kategori/hapus'), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify({ id: id })
    });
    return await response.json();
}

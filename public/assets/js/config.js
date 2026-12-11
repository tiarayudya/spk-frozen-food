// --- STATE & KONFIGURASI AWAL ---
let settings = {
    storeName: 'Istana Frozen Food',
    dashboardTitle: 'SPK prioritas restok produk',
    auth: {
        username: 'admin',
        password: 'tiaracantik'
    }
};

let weights = {
    stock: 30,
    speed: 35,
    life: 20,
    price: 15
};

let categoryItems = [];
let categories = [
    'Olahan Ayam',
    'Olahan Sapi',
    'Seafood',
    'Sayuran',
    'Dimsum',
    'Camilan'
];

// Data diambil dari database MySQL
let products = [];

let activeTab = 'dashboard';
let searchTerm = '';

const salesSpeedMap = {
    'Sangat Lambat': 1,
    'Lambat': 2,
    'Sedang': 3,
    'Cepat': 4,
    'Sangat Cepat': 5
};

const shelfLifeMap = {
    '< 3 bulan': 5,
    '3-6 bulan': 4,
    '6-9 bulan': 3,
    '9-12 bulan': 2,
    '12-24 bulan': 1
};

const titles = {
    'dashboard': settings.dashboardTitle,
    'inventory': 'Inventori Barang',
    'categories': 'Manajemen Kategori',
    'weights': 'Pengaturan Bobot Kriteria',
    'analysis': 'Hasil Analisis SPK',
    'settings': 'Pengaturan Sistem'
};

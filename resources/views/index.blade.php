<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Istana Frozen Food - SPK Restock</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v={{ filemtime(public_path('assets/css/style.css')) }}">
</head>
<body class="bg-[#F4F7FB] text-[#0F172A] min-h-screen overflow-hidden">

    <div id="toast-container"></div>

    @include('partials.login')

    <div id="app-view" class="hidden flex h-screen w-full">
        @include('partials.sidebar')

        <main class="flex-1 overflow-y-auto h-full flex flex-col relative">
            <header class="bg-white px-6 py-4 border-b border-slate-200/80 flex justify-between items-center gap-4 sticky top-0 z-10 shadow-sm shrink-0">
                <h2 id="header-title" class="text-xl text-[#0F172A] truncate uppercase tracking-tight">SPK prioritas restok produk</h2>
                <div class="relative shrink-0">
                    <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 text-[#0284C7] w-4 h-4"></i>
                    <input type="text" id="global-search" placeholder="Cari produk..." class="pl-10 pr-4 py-2 bg-[#F4F7FB] border border-slate-200 rounded-full text-sm outline-none w-52 focus:w-72 transition-all focus:ring-2 focus:ring-[#0284C7]/30 focus:border-[#0284C7] text-[#0F172A]">
                </div>
            </header>

            <div class="p-6 pb-16 max-w-7xl w-full mx-auto">
                @include('partials.tabs.dashboard')
                @include('partials.tabs.inventory')
                @include('partials.tabs.categories')
                @include('partials.tabs.weights')
                @include('partials.tabs.analysis')
                @include('partials.tabs.settings')
            </div>
        </main>
    </div>

    @include('partials.modal-product')

    <script>
        window.API_URLS = {
            tampil: @json(route('api.tampil')),
            simpan: @json(route('api.simpan')),
            hapus: @json(route('api.hapus')),
            importCsv: @json(route('api.import_csv')),
            kategoriTampil: @json(route('api.kategori.tampil')),
            kategoriSimpan: @json(route('api.kategori.simpan')),
            kategoriHapus: @json(route('api.kategori.hapus'))
        };
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
    <script src="{{ asset('assets/js/config.js') }}"></script>
    <script src="{{ asset('assets/js/api.js') }}"></script>
    <script src="{{ asset('assets/js/saw.js') }}"></script>
    <script src="{{ asset('assets/js/render.js') }}"></script>
    <script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>

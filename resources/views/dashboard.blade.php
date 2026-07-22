@extends('layouts.app')
{{-- Halaman ini "menumpang" ke layout utama (navbar, dll), isi kontennya ditaruh di @section('content') --}}

@section('content')

{{-- ============================================================
     TAMBAHAN: Style khusus untuk mempercantik & menambah interaktivitas
     Tidak ada class/markup lama yang dihapus, ini murni styling tambahan
     yang menempel ke selector/ID/class yang SUDAH ada di HTML di bawah.
     ============================================================ --}}
<style>
    /* --- Animasi dasar --- */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to   { opacity: 1; }
    }
    @keyframes popIn {
        0%   { opacity: 0; transform: scale(0.9); }
        100% { opacity: 1; transform: scale(1); }
    }
    @keyframes pulseSoft {
        0%, 100% { box-shadow: 0 0 0 0 rgba(59,130,246,0.35); }
        50%      { box-shadow: 0 0 0 6px rgba(59,130,246,0); }
    }

    /* --- Header & tombol filter --- */
    #filterToggleBtn {
        transition: transform .15s ease, box-shadow .2s ease, background-color .2s ease;
    }
    #filterToggleBtn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 14px -4px rgba(0,0,0,0.15);
    }
    #filterToggleBtn:active { transform: translateY(0) scale(0.97); }

    /* Panel filter: saat class "hidden" dilepas oleh fungsi toggleFilterPanel(),
       elemen otomatis kembali "ditampilkan" oleh browser -> animasi fadeInUp ikut terpicu */
    #filterPanel:not(.hidden) {
        animation: fadeInUp .25s ease;
    }
    #filterPanel input,
    #filterPanel select {
        transition: box-shadow .15s ease, border-color .15s ease;
    }
    #filterPanel input:focus,
    #filterPanel select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
        outline: none;
    }
    #filterPanel button[type="submit"] {
        transition: transform .15s ease, box-shadow .2s ease;
    }
    #filterPanel button[type="submit"]:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 14px -4px rgba(59,130,246,0.5);
    }
    #filterPanel a.bg-gray-200 {
        transition: transform .15s ease, background-color .2s ease;
    }
    #filterPanel a.bg-gray-200:hover { transform: translateY(-1px); }

    /* --- Kartu ringkasan (Total, Selesai, Belum Selesai, Progress) --- */
    .grid.grid-cols-1.sm\:grid-cols-4.gap-4.mb-6 > div {
        transition: transform .2s ease, box-shadow .2s ease;
        animation: fadeInUp .35s ease both;
    }
    .grid.grid-cols-1.sm\:grid-cols-4.gap-4.mb-6 > div:nth-child(1) { animation-delay: .02s; }
    .grid.grid-cols-1.sm\:grid-cols-4.gap-4.mb-6 > div:nth-child(2) { animation-delay: .08s; }
    .grid.grid-cols-1.sm\:grid-cols-4.gap-4.mb-6 > div:nth-child(3) { animation-delay: .14s; }
    .grid.grid-cols-1.sm\:grid-cols-4.gap-4.mb-6 > div:nth-child(4) { animation-delay: .20s; }
    .grid.grid-cols-1.sm\:grid-cols-4.gap-4.mb-6 > div:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 20px -8px rgba(0,0,0,0.15);
    }

    /* Progress bar dibuat animasinya halus saat lebar diubah lewat JS tambahan di bawah */
    .bg-gray-200.rounded-full.h-3 > .bg-blue-500.h-3.rounded-full {
        transition: width 1s cubic-bezier(.22,1,.36,1);
    }

    /* --- Card utama daftar tugas --- */
    .bg-white.p-6.rounded.shadow {
        animation: fadeIn .3s ease;
    }

    /* Flash message sukses: sedikit "pop" biar kelihatan */
    .bg-green-100.border.border-green-400.text-green-700 {
        animation: popIn .3s ease;
    }

    /* Tombol tambah tugas */
    a[href*="todos"].bg-blue-500 {
        transition: transform .15s ease, box-shadow .2s ease;
        display: inline-flex;
        align-items: center;
        gap: .35rem;
    }
    a[href*="todos"].bg-blue-500:hover {
        transform: translateY(-1px) scale(1.02);
        box-shadow: 0 8px 16px -6px rgba(59,130,246,0.5);
    }

    /* --- Tabel --- */
    table.min-w-full thead th {
        position: sticky;
        top: 0;
        z-index: 1;
    }
    table.min-w-full tbody tr {
        transition: background-color .15s ease, transform .15s ease;
        animation: fadeInUp .3s ease both;
    }
    table.min-w-full tbody tr:hover {
        background-color: #f8fafc;
    }
    table.min-w-full tbody tr:nth-child(1)  { animation-delay: .01s; }
    table.min-w-full tbody tr:nth-child(2)  { animation-delay: .03s; }
    table.min-w-full tbody tr:nth-child(3)  { animation-delay: .05s; }
    table.min-w-full tbody tr:nth-child(4)  { animation-delay: .07s; }
    table.min-w-full tbody tr:nth-child(5)  { animation-delay: .09s; }
    table.min-w-full tbody tr:nth-child(6)  { animation-delay: .11s; }
    table.min-w-full tbody tr:nth-child(7)  { animation-delay: .13s; }
    table.min-w-full tbody tr:nth-child(8)  { animation-delay: .15s; }
    table.min-w-full tbody tr:nth-child(9)  { animation-delay: .17s; }
    table.min-w-full tbody tr:nth-child(10) { animation-delay: .19s; }

    /* Badge kategori/prioritas/status: sedikit transisi & hover halus */
    table.min-w-full td span.rounded-full {
        transition: transform .15s ease;
    }
    table.min-w-full tr:hover td span.rounded-full {
        transform: scale(1.05);
    }

    /* Tambahkan ikon kecil di depan badge status, murni via CSS (tidak menyentuh HTML) */
    table.min-w-full td span.bg-green-100.text-green-800::before { content: "✅ "; }
    table.min-w-full td span.bg-yellow-100.text-yellow-800::before { content: "⏳ "; }

    /* Ikon kecil untuk badge prioritas berdasarkan kombinasi class yang sudah ada */
    table.min-w-full td span.bg-red-100.text-red-700::before   { content: "🔴 "; }
    table.min-w-full td span.bg-blue-100.text-blue-700::before { content: "🔵 "; }
    table.min-w-full td span.bg-gray-100.text-gray-700::before { content: "⚪ "; }

    /* Link Edit & tombol Hapus */
    table.min-w-full a.text-indigo-600 {
        transition: color .15s ease, text-decoration-color .15s ease;
    }
    table.min-w-full button.text-red-600 {
        transition: color .15s ease, transform .1s ease;
    }
    table.min-w-full button.text-red-600:hover { transform: scale(1.05); }

    /* Pesan "tidak ada data" biar tidak terasa kosong-mati */
    table.min-w-full td.text-center.text-gray-500 {
        animation: fadeIn .4s ease;
    }

    /* Pagination */
    .mt-4 nav { animation: fadeIn .3s ease; }

    /* Canvas chart: kasih sedikit shadow card supaya menyatu, kalau elemen ini
       memang dirender oleh layout.app di sekitar #chartCategory / #chartPriority */
    #chartCategory, #chartPriority {
        animation: fadeIn .5s ease;
    }

    /* Bar breakdown detail per kategori/prioritas -> diisi dari 0 lewat JS tambahan di bawah */
    .detail-bar {
        transition: width 1s cubic-bezier(.22,1,.36,1);
    }

    /* Chip filter aktif */
    .rounded-full.border.border-indigo-100,
    .rounded-full.border.border-yellow-100,
    .rounded-full.border.border-purple-100,
    .rounded-full.border.border-red-100 {
        animation: popIn .25s ease;
    }

    /* Tombol back-to-top tambahan (elemen baru, tidak mengganggu yang lama) */
    #backToTopBtn {
        position: fixed;
        right: 1.25rem;
        bottom: 1.25rem;
        width: 42px;
        height: 42px;
        border-radius: 9999px;
        background: #3b82f6;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 20px -6px rgba(59,130,246,0.6);
        cursor: pointer;
        opacity: 0;
        pointer-events: none;
        transform: translateY(8px);
        transition: opacity .2s ease, transform .2s ease;
        z-index: 40;
    }
    #backToTopBtn.show {
        opacity: 1;
        pointer-events: auto;
        transform: translateY(0);
        animation: pulseSoft 2.5s infinite;
    }
</style>

<div class="max-w-6xl mx-auto">

    {{-- ===== HEADER: Judul halaman + tombol toggle filter ===== --}}
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Dashboard To-Do List</h1>
            {{-- TAMBAHAN: subjudul detail -> jam berjalan (live) + ringkasan jumlah hasil saat ini --}}
            {{-- $todos adalah hasil paginate() dari controller, jadi method total()/firstItem()/lastItem() sudah tersedia --}}
            <p class="text-xs text-gray-400 mt-1 flex flex-wrap items-center gap-x-2 gap-y-1">
                <span id="liveClock"></span>
                <span class="text-gray-300">•</span>
                <span>
                    Menampilkan
                    <span class="font-semibold text-gray-600">{{ $todos->total() > 0 ? $todos->firstItem() : 0 }}–{{ $todos->total() > 0 ? $todos->lastItem() : 0 }}</span>
                    dari
                    <span class="font-semibold text-gray-600">{{ $todos->total() }}</span>
                    tugas
                </span>
            </p>
        </div>

        <div class="flex items-center gap-2">
            {{-- TAMBAHAN: badge kecil penanda progress keseluruhan, murni dari $progress yang sudah dikirim controller --}}
            <span class="hidden sm:inline-flex items-center gap-1 text-xs font-semibold px-3 py-2 rounded-full bg-blue-50 text-blue-700 border border-blue-100">
                📊 {{ $progress }}% selesai
            </span>

            {{-- Tombol ini murni JS di sisi client (browser), bukan request ke server --}}
            {{-- onclick memanggil fungsi toggleFilterPanel() yang didefinisikan di <script> paling bawah --}}
            <button type="button" onclick="toggleFilterPanel()" id="filterToggleBtn"
                class="bg-white border rounded px-4 py-2 text-sm font-semibold text-gray-700 shadow hover:bg-gray-50 flex items-center gap-2">
                <span>🔍</span> <span id="filterToggleLabel">Filter &amp; Cari</span>
            </button>
        </div>
    </div>

    <!-- ===== CARD FILTER & SEARCH ===== -->
    <div id="filterPanel" class="bg-white p-6 rounded shadow mb-6">
        {{-- method GET (bukan POST) karena ini cuma MENGAMBIL data (filter/search), tidak mengubah data --}}
        {{-- Konsekuensinya: parameter filter akan muncul di URL, misal ?search=belajar&status=belum --}}
        {{-- Ini bagus karena URL bisa di-bookmark/share dan hasil filter tetap sama --}}
        <form action="{{ route('dashboard') }}" method="GET">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">

                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Cari Judul Task</label>
                    {{-- $search dikirim dari TodoController@index, isinya value pencarian terakhir --}}
                    {{-- biar setelah submit, teks yang diketik tetap muncul di kotak input --}}
                    <input type="text" name="search" value="{{ $search }}" placeholder="Ketik judul tugas..."
                        class="border rounded w-full py-2 px-3 text-sm text-gray-700 focus:outline-none focus:shadow-outline">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Status</label>
                    {{-- Dropdown status: semua / selesai / belum --}}
                    {{-- $status == 'semua' ? 'selected' : '' -> menandai opsi yang lagi aktif dipilih --}}
                    <select name="status" class="border rounded w-full py-2 px-3 text-sm text-gray-700">
                        <option value="semua" {{ $status == 'semua' ? 'selected' : '' }}>Semua</option>
                        <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="belum" {{ $status == 'belum' ? 'selected' : '' }}>Belum Selesai</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Kategori</label>
                    <select name="category" class="border rounded w-full py-2 px-3 text-sm text-gray-700">
                        <option value="">Semua Kategori</option>
                        {{-- $categories dikirim dari controller sebagai array [id => nama] --}}
                        {{-- (string) dipakai buat mastiin perbandingan value konsisten, --}}
                        {{-- karena $id dari database biasanya integer, sedangkan value dari form/URL string --}}
                        @foreach($categories as $id => $name)
                            <option value="{{ $id }}" {{ (string) $category === (string) $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Prioritas</label>
                    <select name="priority" class="border rounded w-full py-2 px-3 text-sm text-gray-700">
                        <option value="">Semua Prioritas</option>
                        <option value="rendah" {{ $priority == 'rendah' ? 'selected' : '' }}>Rendah</option>
                        <option value="sedang" {{ $priority == 'sedang' ? 'selected' : '' }}>Sedang</option>
                        <option value="tinggi" {{ $priority == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 flex gap-2">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white text-sm font-bold py-2 px-4 rounded">
                    Terapkan Filter
                </button>
                {{-- Tombol Reset cukup pakai <a> biasa ke /dashboard tanpa query string, --}}
                {{-- otomatis semua filter kembali default --}}
                <a href="{{ route('dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-bold py-2 px-4 rounded">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- ============================================================
         TAMBAHAN: Ringkasan filter yang sedang aktif (chip), murni tampilan.
         Dibuat dari variabel Blade yang SUDAH dikirim controller ($search,
         $status, $category, $priority, $categories) -> tidak perlu data baru.
         Hanya tampil kalau ada minimal satu filter yang aktif.
         ============================================================ --}}
    @if(($search ?? '') !== '' || ($status ?? 'semua') !== 'semua' || ($category ?? '') !== '' || ($priority ?? '') !== '')
    <div class="flex flex-wrap items-center gap-2 mb-6 -mt-2">
        <span class="text-xs text-gray-400">Filter aktif:</span>

        @if(($search ?? '') !== '')
        <span class="inline-flex items-center gap-1 text-xs font-medium px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100">
            🔎 "{{ $search }}"
        </span>
        @endif

        @if(($status ?? 'semua') !== 'semua')
        <span class="inline-flex items-center gap-1 text-xs font-medium px-3 py-1 rounded-full bg-yellow-50 text-yellow-700 border border-yellow-100">
            📌 {{ $status === 'selesai' ? 'Selesai' : 'Belum Selesai' }}
        </span>
        @endif

        @if(($category ?? '') !== '')
        <span class="inline-flex items-center gap-1 text-xs font-medium px-3 py-1 rounded-full bg-purple-50 text-purple-700 border border-purple-100">
            🏷️ {{ $categories[$category] ?? $categories[(int) $category] ?? 'Kategori terpilih' }}
        </span>
        @endif

        @if(($priority ?? '') !== '')
        <span class="inline-flex items-center gap-1 text-xs font-medium px-3 py-1 rounded-full bg-red-50 text-red-700 border border-red-100">
            ⚡ {{ ucfirst($priority) }}
        </span>
        @endif

        <a href="{{ route('dashboard') }}" class="text-xs font-medium text-gray-400 hover:text-gray-600 underline ml-1">
            Hapus semua filter
        </a>
    </div>
    @endif

    <!-- ===== RINGKASAN / SUMMARY CARDS ===== -->
    {{-- $total, $completed, $pending, $progress semuanya dihitung di controller --}}
    {{-- (biasanya pakai Todo::where(...)->count()) lalu dikirim ke view --}}
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Total Tugas</p>
            <p class="text-2xl font-bold text-gray-800" id="statTotal" data-value="{{ $total }}">{{ $total }}</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Selesai</p>
            <p class="text-2xl font-bold text-green-600" id="statCompleted" data-value="{{ $completed }}">{{ $completed }}</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Belum Selesai</p>
            <p class="text-2xl font-bold text-yellow-600" id="statPending" data-value="{{ $pending }}">{{ $pending }}</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500 mb-1">Progress</p>
            {{-- Progress bar visual, lebar diatur langsung lewat inline style pakai persentase dari controller --}}
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="bg-blue-500 h-3 rounded-full" id="progressBarFill" style="width: {{ $progress }}%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-1">{{ $progress }}% selesai</p>
        </div>
    </div>

    {{-- ============================================================
         TAMBAHAN: Panel detail breakdown per kategori & prioritas.
         Sumber data: $chartByCategory & $chartByPriority, sama persis
         dengan yang dipakai untuk render Chart.js di bawah -> tidak
         butuh query/variabel baru dari controller.
         ============================================================ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
        <div class="bg-white p-5 rounded shadow">
            <p class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-1">🗂️ Detail per Kategori</p>
            @if($chartByCategory->count() > 0)
                <ul class="space-y-2">
                    @foreach($chartByCategory as $row)
                        @php
                            // Hindari pembagian dengan nol kalau kebetulan $total masih 0
                            $rowPct = $total > 0 ? round(($row->total / $total) * 100) : 0;
                        @endphp
                        <li class="text-sm">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-gray-600">{{ $row->category }}</span>
                                <span class="text-gray-400 text-xs">{{ $row->total }} tugas ({{ $rowPct }}%)</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="bg-indigo-400 h-2 rounded-full detail-bar" data-width="{{ $rowPct }}%" style="width:0%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-gray-400">Belum ada data kategori untuk ditampilkan.</p>
            @endif
        </div>

        <div class="bg-white p-5 rounded shadow">
            <p class="text-sm font-semibold text-gray-700 mb-3 flex items-center gap-1">⚡ Detail per Prioritas</p>
            @if($chartByPriority->count() > 0)
                @php $priorityLabelMap = ['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi']; @endphp
                <ul class="space-y-2">
                    @foreach($chartByPriority as $row)
                        @php
                            $rowPct = $total > 0 ? round(($row->total / $total) * 100) : 0;
                            $barColor = ['rendah' => 'bg-gray-400', 'sedang' => 'bg-blue-400', 'tinggi' => 'bg-red-400'][$row->priority] ?? 'bg-gray-400';
                        @endphp
                        <li class="text-sm">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-gray-600">{{ $priorityLabelMap[$row->priority] ?? ucfirst($row->priority) }}</span>
                                <span class="text-gray-400 text-xs">{{ $row->total }} tugas ({{ $rowPct }}%)</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="{{ $barColor }} h-2 rounded-full detail-bar" data-width="{{ $rowPct }}%" style="width:0%"></div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-gray-400">Belum ada data prioritas untuk ditampilkan.</p>
            @endif
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow">

        <!-- Pesan Sukses (flash message) -->
        {{-- Muncul setelah aksi berhasil, misal setelah tambah/edit/hapus task --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Tombol Tambah Tugas -->
        <div class="mb-4">
            <a href="{{ route('todos.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Tambah Tugas Baru
            </a>
        </div>

        <!-- ===== TABEL DAFTAR TUGAS ===== -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 border">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tugas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioritas</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    {{-- @forelse: looping data, tapi kalau $todos kosong, otomatis jalanin blok @empty --}}
                    {{-- ini lebih ringkas daripada nulis @if(count($todos) > 0) @foreach ... @endif manual --}}
                    @forelse($todos as $index => $todo)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{-- Nomor urut yang tetap benar meskipun ada pagination --}}
                            {{-- firstItem() = nomor item pertama di halaman saat ini (misal halaman 2 mulai dari 11) --}}
                            {{-- jadi penomoran tidak "reset ke 1" tiap ganti halaman --}}
                            {{ $todos->firstItem() + $index }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $todo->title }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{-- Badge kategori dengan warna dinamis dari database (relasi todo->category->color) --}}
                        {{-- '1A' di belakang hex color = opacity ~10%, jadi background lembut, teks warna solid --}}
                        {{-- ?? '#6c757d' -> warna fallback abu-abu kalau task tidak punya kategori --}}
                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                            style="background-color: {{ $todo->category->color ?? '#6c757d' }}1A; color: {{ $todo->category->color ?? '#6c757d' }};">
                            {{ $todo->category->name ?? '-' }}
                        </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @php
                                $priorityColor = [
                                    'rendah' => 'bg-gray-100 text-gray-700',
                                    'sedang' => 'bg-blue-100 text-blue-700',
                                    'tinggi' => 'bg-red-100 text-red-700',
                                ][$todo->priority] ?? 'bg-gray-100 text-gray-700';
                            @endphp
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $priorityColor }}">
                                {{ ucfirst($todo->priority) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            @if($todo->is_completed)
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Selesai</span>
                            @else
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">Belum</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                            {{-- Edit pakai link biasa (GET), karena cuma menampilkan form edit --}}
                            <a href="{{ route('todos.edit', $todo->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>

                            {{-- Hapus HARUS pakai form, karena method DELETE tidak bisa dikirim lewat <a href> biasa --}}
                            {{-- HTML native cuma support GET & POST, makanya perlu trik @method('DELETE') --}}
                            <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="inline-block">
                                @csrf
                                {{-- @method('DELETE') menambahkan hidden input _method=DELETE --}}
                                {{-- Laravel akan membaca ini dan menganggap request-nya sebagai DELETE, bukan POST asli --}}
                                {{-- teknik ini disebut "method spoofing" --}}
                                @method('DELETE')
                                {{-- confirm() adalah dialog konfirmasi bawaan browser, --}}
                                {{-- kalau user klik "Cancel", form tidak akan submit sama sekali --}}
                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin mau dihapus bray?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    {{-- Ditampilkan kalau hasil filter/search tidak menemukan task apapun --}}
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                            Nggak ada tugas yang cocok sama filter/pencarian lu, bray!
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        {{-- $todos->links() otomatis render tombol halaman (1, 2, 3, dst) --}}
        {{-- Ini cuma jalan kalau $todos di-generate pakai paginate() di controller, bukan get() biasa --}}
        {{-- Laravel otomatis "menempelkan" query filter yang sedang aktif ke link paginasi --}}
        <div class="mt-4">
            {{ $todos->links() }}
        </div>
    </div>
</div>

{{-- Tombol kecil "kembali ke atas", elemen baru murni tambahan, tidak mengganggu apapun yang lama --}}
<div id="backToTopBtn" title="Kembali ke atas">↑</div>

<!-- Chart.js -->
{{-- Library eksternal buat bikin grafik, di-load dari CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    // Fungsi untuk sembunyikan/tampilkan card Filter & Search
    // classList.toggle('hidden') -> nambah/hapus class 'hidden' (dari Tailwind) tiap tombol diklik
    function toggleFilterPanel() {
        const panel = document.getElementById('filterPanel');
        const label = document.getElementById('filterToggleLabel');
        panel.classList.toggle('hidden');
        // Label tombol ikut berubah tergantung kondisi panel (tersembunyi atau tidak)
        label.textContent = panel.classList.contains('hidden') ? 'Filter & Cari' : 'Sembunyikan Filter';
    }
</script>
<script>
    // ===== DATA UNTUK CHART =====
   // Helper @@json() Blade otomatis konversi data PHP (array/Collection) ke format JSON
    // yang aman dipakai di JavaScript (karakter khusus otomatis di-escape, mencegah XSS)

    // $chartByCategory dikirim dari controller, isinya hasil groupBy kategori + hitung jumlah task per kategori
    const categoryLabels = @json($chartByCategory->pluck('category'));  // ambil kolom nama kategori saja
    const categoryData   = @json($chartByCategory->pluck('total'));     // ambil kolom jumlah task saja

    // priorityMap: mengubah key database (rendah/sedang/tinggi) jadi label yang rapi ditampilkan di chart
    const priorityMap = { rendah: 'Rendah', sedang: 'Sedang', tinggi: 'Tinggi' };
    const priorityLabels = @json($chartByPriority->pluck('priority')).map(p => priorityMap[p] ?? p);
    const priorityData   = @json($chartByPriority->pluck('total'));

    // Chart 1: Bar chart jumlah task per kategori
    new Chart(document.getElementById('chartCategory'), {
        type: 'bar',
        data: {
            labels: categoryLabels,
            datasets: [{
                label: 'Jumlah Task',
                data: categoryData,
                backgroundColor: '#3b82f6',
                borderRadius: 4,
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } // sumbu Y mulai dari 0, angka bulat (tidak desimal)
        }
    });

    // Chart 2: Donut chart proporsi task berdasarkan prioritas
    new Chart(document.getElementById('chartPriority'), {
        type: 'doughnut',
        data: {
            labels: priorityLabels,
            datasets: [{
                data: priorityData,
                backgroundColor: ['#9ca3af', '#3b82f6', '#ef4444'], // abu-abu (rendah), biru (sedang), merah (tinggi)
            }]
        },
        options: {
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>

{{-- ============================================================
     TAMBAHAN: Script interaktivitas ekstra (tidak menyentuh script lama)
     - Angka statistik "count up" dari 0 ke nilai asli
     - Progress bar animasi mengisi dari 0% ke nilai asli
     - Tombol kembali ke atas muncul saat scroll
     ============================================================ --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // --- 1. Animasi "count up" untuk kartu ringkasan (Total, Selesai, Belum) ---
        function animateCount(el) {
            if (!el) return;
            const target = parseInt(el.dataset.value || el.textContent, 10) || 0;
            const duration = 700; // ms
            const start = performance.now();

            function step(now) {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3); // ease-out cubic
                el.textContent = Math.round(target * eased);
                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    el.textContent = target; // pastikan hasil akhir presisi
                }
            }
            requestAnimationFrame(step);
        }
        animateCount(document.getElementById('statTotal'));
        animateCount(document.getElementById('statCompleted'));
        animateCount(document.getElementById('statPending'));

        // --- 2. Animasi progress bar dari 0% ke nilai asli ---
        const progressBar = document.getElementById('progressBarFill');
        if (progressBar) {
            const targetWidth = progressBar.style.width;
            progressBar.style.width = '0%';
            requestAnimationFrame(function () {
                // beri sedikit delay biar transisi CSS "width" sempat ke-trigger
                setTimeout(function () {
                    progressBar.style.width = targetWidth;
                }, 100);
            });
        }

        // --- 3. Jam berjalan (live clock) di bawah judul halaman ---
        const liveClockEl = document.getElementById('liveClock');
        if (liveClockEl) {
            function renderClock() {
                const now = new Date();
                const formatted = now.toLocaleString('id-ID', {
                    weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
                    hour: '2-digit', minute: '2-digit', second: '2-digit'
                });
                liveClockEl.textContent = formatted;
            }
            renderClock();
            setInterval(renderClock, 1000);
        }

        // --- 4. Animasi bar breakdown detail per kategori & prioritas (dari 0% ke nilai asli) ---
        document.querySelectorAll('.detail-bar').forEach(function (bar, i) {
            const target = bar.dataset.width || '0%';
            setTimeout(function () {
                bar.style.width = target;
            }, 150 + (i * 60)); // sedikit delay bertahap biar terasa "mengisi satu-satu"
        });

        // --- 5. Tooltip otomatis untuk judul tugas yang terpotong (biar tetap bisa dibaca lengkap) ---
        document.querySelectorAll('table.min-w-full tbody td.font-medium.text-gray-900').forEach(function (td) {
            td.title = td.textContent.trim();
        });

        // --- 6. Tombol kembali ke atas ---
        const backToTopBtn = document.getElementById('backToTopBtn');
        if (backToTopBtn) {
            window.addEventListener('scroll', function () {
                if (window.scrollY > 300) {
                    backToTopBtn.classList.add('show');
                } else {
                    backToTopBtn.classList.remove('show');
                }
            });
            backToTopBtn.addEventListener('click', function () {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }
    });
</script>
@endsection
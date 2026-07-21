@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard To-Do List</h1>

        <button type="button" onclick="toggleFilterPanel()" id="filterToggleBtn"
            class="bg-white border rounded px-4 py-2 text-sm font-semibold text-gray-700 shadow hover:bg-gray-50 flex items-center gap-2">
            <span>🔍</span> <span id="filterToggleLabel">Filter &amp; Cari</span>
        </button>
    </div>

    <!-- ===== Card Filter & Search (terpisah dari card Tambah Tugas) ===== -->
    <div id="filterPanel" class="bg-white p-6 rounded shadow mb-6">
        <form action="{{ route('dashboard') }}" method="GET">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">

                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Cari Judul Task</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Ketik judul tugas..."
                        class="border rounded w-full py-2 px-3 text-sm text-gray-700 focus:outline-none focus:shadow-outline">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Status</label>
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
                <a href="{{ route('dashboard') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-bold py-2 px-4 rounded">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- ===== Ringkasan / Summary Cards ===== -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Total Tugas</p>
            <p class="text-2xl font-bold text-gray-800">{{ $total }}</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Selesai</p>
            <p class="text-2xl font-bold text-green-600">{{ $completed }}</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500">Belum Selesai</p>
            <p class="text-2xl font-bold text-yellow-600">{{ $pending }}</p>
        </div>
        <div class="bg-white p-4 rounded shadow">
            <p class="text-sm text-gray-500 mb-1">Progress</p>
            <div class="w-full bg-gray-200 rounded-full h-3">
                <div class="bg-blue-500 h-3 rounded-full" style="width: {{ $progress }}%"></div>
            </div>
            <p class="text-xs text-gray-500 mt-1">{{ $progress }}% selesai</p>
        </div>
    </div>

    

    <div class="bg-white p-6 rounded shadow">

        <!-- Pesan Sukses -->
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

        <!-- Tabel Daftar Tugas -->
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
                    @forelse($todos as $index => $todo)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $todos->firstItem() + $index }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $todo->title }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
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
                            <a href="{{ route('todos.edit', $todo->id) }}" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>

                            <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Yakin mau dihapus bray?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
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
        <div class="mt-4">
            {{ $todos->links() }}
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    // Toggle tampil/sembunyi card Filter & Search
    function toggleFilterPanel() {
        const panel = document.getElementById('filterPanel');
        const label = document.getElementById('filterToggleLabel');
        panel.classList.toggle('hidden');
        label.textContent = panel.classList.contains('hidden') ? 'Filter & Cari' : 'Sembunyikan Filter';
    }
</script>
<script>
    // Data dikirim dari controller (aman: sudah di-escape lewat json_encode Blade)
    const categoryLabels = @json($chartByCategory->pluck('category'));
    const categoryData   = @json($chartByCategory->pluck('total'));

    const priorityMap = { rendah: 'Rendah', sedang: 'Sedang', tinggi: 'Tinggi' };
    const priorityLabels = @json($chartByPriority->pluck('priority')).map(p => priorityMap[p] ?? p);
    const priorityData   = @json($chartByPriority->pluck('total'));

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
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    new Chart(document.getElementById('chartPriority'), {
        type: 'doughnut',
        data: {
            labels: priorityLabels,
            datasets: [{
                data: priorityData,
                backgroundColor: ['#9ca3af', '#3b82f6', '#ef4444'],
            }]
        },
        options: {
            plugins: { legend: { position: 'bottom' } }
        }
    });
</script>
@endsection
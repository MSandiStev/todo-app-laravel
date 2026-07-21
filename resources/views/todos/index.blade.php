<!-- resources/views/todos/index.blade.php -->
<h1>Daftar Tugas Gw</h1>

<a href="{{ route('todos.create') }}">Tambah Tugas Baru</a>

<!-- Menampilkan pesan sukses dari controller -->
@if(session('success'))
    <div style="color: green; margin-top: 10px;">
        {{ session('success') }}
    </div>
@endif

<table border="1" cellpadding="10" cellspacing="0" style="margin-top: 20px;">
    <thead>
        <tr>
            <th>No</th>
            <th>Tugas</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($todos as $index => $todo)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $todo->title }}</td>
            <td>{{ $todo->is_completed ? 'Selesai' : 'Belum' }}</td>
            <td>
                <!-- Tombol Edit -->
                <a href="{{ route('todos.edit', $todo->id) }}">Edit</a>
                
                <!-- Tombol Hapus (Harus pake form dan method DELETE di Laravel) -->
                <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin mau dihapus bray?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" style="text-align: center;">Belum ada tugas nih, santai dulu!</td>
        </tr>
        @endforelse
    </tbody>
</table>
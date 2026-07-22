@extends('layouts.app')

@section('content')

{{-- ============================================================
     TAMBAHAN: Style khusus untuk mempercantik & menambah interaktivitas.
     Tidak ada class/markup lama yang dihapus, ini murni styling tambahan
     yang menempel ke selector/name/class yang SUDAH ada di HTML di bawah.
     ============================================================ --}}
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes popIn {
        0%   { opacity: 0; transform: scale(0.92); }
        100% { opacity: 1; transform: scale(1); }
    }
    @keyframes shake {
        10%, 90% { transform: translateX(-1px); }
        20%, 80% { transform: translateX(2px); }
        30%, 50%, 70% { transform: translateX(-4px); }
        40%, 60% { transform: translateX(4px); }
    }

    .max-w-xl.mx-auto.bg-white.p-6.rounded.shadow.mt-6 {
        animation: fadeInUp .3s ease;
    }

    /* Judul halaman: kasih sedikit aksen */
    .max-w-xl.mx-auto.bg-white.p-6.rounded.shadow.mt-6 > h1 {
        display: flex;
        align-items: center;
        gap: .5rem;
    }
    .max-w-xl.mx-auto.bg-white.p-6.rounded.shadow.mt-6 > h1::before {
        content: "✏️";
    }

    /* Input & select: transisi fokus yang lebih hidup */
    input[name="title"],
    select[name="category_id"],
    select[name="priority"] {
        transition: box-shadow .15s ease, border-color .15s ease, transform .1s ease;
    }
    input[name="title"]:focus,
    select[name="category_id"]:focus,
    select[name="priority"]:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.15);
    }
    input[name="title"].field-invalid {
        border-color: #ef4444 !important;
        animation: shake .35s ease;
    }
    input[name="title"].field-valid {
        border-color: #22c55e !important;
    }

    /* Tombol submit */
    button[type="submit"] {
        transition: transform .15s ease, box-shadow .2s ease, opacity .2s ease;
        position: relative;
    }
    button[type="submit"]:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 8px 16px -6px rgba(59,130,246,0.5);
    }
    button[type="submit"]:active:not(:disabled) { transform: translateY(0) scale(0.98); }
    button[type="submit"]:disabled { opacity: .7; cursor: not-allowed; }

    /* Link kembali */
    .mt-4 > a.text-blue-600 {
        transition: transform .15s ease;
        display: inline-block;
    }
    .mt-4 > a.text-blue-600:hover {
        transform: translateX(-3px);
    }

    /* Checkbox "Sudah Selesai" dibuat lebih hidup tanpa mengganti struktur/attribut aslinya */
    label.flex.items-center {
        cursor: pointer;
        padding: .5rem .75rem;
        border-radius: .375rem;
        transition: background-color .2s ease, transform .1s ease;
        border: 1px solid transparent;
    }
    label.flex.items-center:hover {
        background-color: #f9fafb;
    }
    label.flex.items-center input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: #22c55e;
        transition: transform .15s ease;
    }
    label.flex.items-center input[type="checkbox"]:checked ~ span {
        color: #16a34a;
    }
    /* Saat checkbox dicentang, kasih border hijau lembut pada wadah label (dikontrol via class JS di bawah) */
    label.flex.items-center.is-checked {
        background-color: #f0fdf4;
        border-color: #bbf7d0;
    }

    /* --- Elemen tambahan (baru, tidak mengubah yang lama) --- */

    /* Counter karakter judul tugas */
    #titleCounter {
        font-size: .7rem;
        color: #9ca3af;
        text-align: right;
        margin-top: .25rem;
        transition: color .15s ease;
    }
    #titleCounter.warn { color: #f59e0b; }
    #titleCounter.danger { color: #ef4444; }

    /* Pesan error kecil di bawah input judul */
    #titleError {
        font-size: .75rem;
        color: #ef4444;
        margin-top: .25rem;
        display: none;
        animation: fadeInUp .2s ease;
    }
    #titleError.show { display: block; }

    /* Badge preview prioritas */
    #priorityPreview {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        font-size: .7rem;
        font-weight: 600;
        padding: .2rem .6rem;
        border-radius: 9999px;
        margin-top: .4rem;
        animation: popIn .2s ease;
    }
    #priorityPreview.rendah { background: #f3f4f6; color: #374151; }
    #priorityPreview.sedang { background: #dbeafe; color: #1d4ed8; }
    #priorityPreview.tinggi { background: #fee2e2; color: #b91c1c; }

    /* Preview badge kategori terpilih */
    #categoryPreview {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        font-size: .7rem;
        font-weight: 600;
        padding: .2rem .6rem;
        border-radius: 9999px;
        margin-top: .4rem;
        background: #ede9fe;
        color: #6d28d9;
        animation: popIn .2s ease;
    }

    /* Hint kecil di atas form */
    #formHint {
        font-size: .75rem;
        color: #9ca3af;
        margin-bottom: 1rem;
        animation: fadeInUp .3s ease;
    }

    /* Badge "ada perubahan belum disimpan" */
    #unsavedBadge {
        display: none;
        font-size: .7rem;
        font-weight: 600;
        color: #b45309;
        background: #fffbeb;
        border: 1px solid #fde68a;
        padding: .2rem .6rem;
        border-radius: 9999px;
        margin-left: .5rem;
        animation: popIn .2s ease;
        vertical-align: middle;
    }
    #unsavedBadge.show { display: inline-flex; align-items: center; gap: .25rem; }
</style>

<div class="max-w-xl mx-auto bg-white p-6 rounded shadow mt-6">
    <h1 class="text-xl font-bold mb-4">
        Edit Tugas
        {{-- TAMBAHAN: badge kecil yang muncul kalau user mengubah salah satu field tapi belum submit --}}
        <span id="unsavedBadge">● Belum disimpan</span>
    </h1>

    {{-- TAMBAHAN: hint kecil di atas form, murni teks bantu, tidak memengaruhi logic form --}}
    <p id="formHint">Ubah detail tugas <strong>"{{ $todo->title }}"</strong> lalu klik Update Tugas untuk menyimpan.</p>

    <form action="{{ route('todos.update', $todo->id) }}" method="POST" id="editTodoForm">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Tugas:</label>
            <input type="text" name="title" value="{{ old('title', $todo->title) }}" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="titleInput" maxlength="150">
            {{-- TAMBAHAN: counter karakter + pesan validasi ringan, murni UI, validasi asli tetap di server (required) --}}
            <div id="titleCounter">0 / 150</div>
            <div id="titleError">Nama tugas tidak boleh kosong.</div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Kategori:</label>
            {{-- name harus "category_id" (bukan "category"), karena kolom di DB & controller pakai category_id --}}
            <select name="category_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="categorySelect">
                <option value="">-- Pilih Kategori (opsional) --</option>
                {{-- $categories formatnya id => name (dari Category::pluck('name','id') di controller) --}}
                @foreach($categories ?? [] as $id => $name)
                    {{-- old('category_id', $todo->category_id): --}}
                    {{-- kalau ada error validasi, pakai input lama; kalau nggak, pakai category_id yang tersimpan di todo ini --}}
                    <option value="{{ $id }}" {{ old('category_id', $todo->category_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>
            {{-- TAMBAHAN: preview badge kategori yang sedang dipilih --}}
            <div><span id="categoryPreview" style="display:none;">🏷️ <span id="categoryPreviewText"></span></span></div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Prioritas:</label>
            <select name="priority" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="prioritySelect">
                <option value="rendah" {{ old('priority', $todo->priority) == 'rendah' ? 'selected' : '' }}>Rendah</option>
                <option value="sedang" {{ old('priority', $todo->priority) == 'sedang' ? 'selected' : '' }}>Sedang</option>
                <option value="tinggi" {{ old('priority', $todo->priority) == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
            </select>
            {{-- TAMBAHAN: preview badge prioritas yang sedang dipilih --}}
            <div><span id="priorityPreview"></span></div>
        </div>

        <div class="mb-4">
            <label class="flex items-center" id="completedLabel">
                <input type="checkbox" name="is_completed" value="1" {{ $todo->is_completed ? 'checked' : '' }} class="mr-2" id="completedCheckbox">
                <span class="text-sm text-gray-700 font-bold">Sudah Selesai</span>
            </label>
        </div>

        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Update Tugas</button>
    </form>

    <div class="mt-4">
        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:underline">← Kembali ke Dashboard</a>
    </div>
</div>

{{-- ============================================================
     TAMBAHAN: Script interaktivitas ekstra (tidak menyentuh atribut
     form/route/@csrf/@method yang sudah ada, murni progressive
     enhancement di sisi client. Validasi "required" asli tetap jalan).
     ============================================================ --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const titleInput   = document.getElementById('titleInput');
        const titleCounter = document.getElementById('titleCounter');
        const titleError   = document.getElementById('titleError');
        const form         = document.getElementById('editTodoForm');
        const submitBtn    = form ? form.querySelector('button[type="submit"]') : null;
        const unsavedBadge = document.getElementById('unsavedBadge');

        // --- 1. Counter karakter judul tugas ---
        function updateCounter() {
            if (!titleInput || !titleCounter) return;
            const len = titleInput.value.length;
            const max = titleInput.maxLength > 0 ? titleInput.maxLength : 150;
            titleCounter.textContent = len + ' / ' + max;
            titleCounter.classList.toggle('warn', len >= max * 0.8 && len < max);
            titleCounter.classList.toggle('danger', len >= max);
        }
        if (titleInput) {
            updateCounter();
            titleInput.addEventListener('input', function () {
                updateCounter();
                titleInput.classList.remove('field-invalid');
                if (titleInput.value.trim().length > 0) {
                    titleInput.classList.add('field-valid');
                    titleError.classList.remove('show');
                } else {
                    titleInput.classList.remove('field-valid');
                }
            });
        }

        // --- 2. Preview badge Prioritas mengikuti pilihan dropdown ---
        const prioritySelect  = document.getElementById('prioritySelect');
        const priorityPreview = document.getElementById('priorityPreview');
        const priorityLabel   = { rendah: '⚪ Rendah', sedang: '🔵 Sedang', tinggi: '🔴 Tinggi' };
        function updatePriorityPreview() {
            if (!prioritySelect || !priorityPreview) return;
            const val = prioritySelect.value;
            priorityPreview.className = val;
            priorityPreview.textContent = priorityLabel[val] || val;
        }
        if (prioritySelect) {
            updatePriorityPreview();
            prioritySelect.addEventListener('change', updatePriorityPreview);
        }

        // --- 3. Preview badge Kategori mengikuti pilihan dropdown ---
        const categorySelect      = document.getElementById('categorySelect');
        const categoryPreview     = document.getElementById('categoryPreview');
        const categoryPreviewText = document.getElementById('categoryPreviewText');
        function updateCategoryPreview() {
            if (!categorySelect || !categoryPreview || !categoryPreviewText) return;
            const selectedOption = categorySelect.options[categorySelect.selectedIndex];
            if (categorySelect.value === '') {
                categoryPreview.style.display = 'none';
            } else {
                categoryPreviewText.textContent = selectedOption.textContent.trim();
                categoryPreview.style.display = 'inline-flex';
            }
        }
        if (categorySelect) {
            updateCategoryPreview();
            categorySelect.addEventListener('change', updateCategoryPreview);
        }

        // --- 4. Highlight wadah checkbox "Sudah Selesai" saat dicentang ---
        const completedCheckbox = document.getElementById('completedCheckbox');
        const completedLabel    = document.getElementById('completedLabel');
        function updateCompletedStyle() {
            if (!completedCheckbox || !completedLabel) return;
            completedLabel.classList.toggle('is-checked', completedCheckbox.checked);
        }
        if (completedCheckbox) {
            updateCompletedStyle();
            completedCheckbox.addEventListener('change', updateCompletedStyle);
        }

        // --- 5. Badge "Belum disimpan" -> muncul kalau ada field yang diubah dari nilai awalnya ---
        if (form) {
            const initialData = new FormData(form);
            const initialSnapshot = new URLSearchParams(initialData).toString();

            function checkUnsavedChanges() {
                if (!unsavedBadge) return;
                const currentSnapshot = new URLSearchParams(new FormData(form)).toString();
                unsavedBadge.classList.toggle('show', currentSnapshot !== initialSnapshot);
            }
            form.addEventListener('input', checkUnsavedChanges);
            form.addEventListener('change', checkUnsavedChanges);
        }

        // --- 6. Validasi ringan sebelum submit + loading state tombol ---
        if (form) {
            form.addEventListener('submit', function (e) {
                if (titleInput && titleInput.value.trim().length === 0) {
                    e.preventDefault();
                    titleInput.classList.add('field-invalid');
                    titleError.classList.add('show');
                    titleInput.focus();
                    return;
                }
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Menyimpan...';
                }
            });
        }
    });
</script>
@endsection
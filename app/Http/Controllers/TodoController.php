<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TodoController extends Controller
{
    // Nampilin data todo di dashboard (dengan filter, search, & ringkasan)
    public function index(Request $request)
    {
        $userId = Auth::id();

        // Ambil parameter filter dari query string (?status=&category=&priority=&search=)
        $status   = $request->query('status', 'semua');
        $category = $request->query('category');
        $priority = $request->query('priority');
        $search   = $request->query('search');

        $todos = Todo::where('user_id', $userId)
            ->status($status)
            ->category($category)
            ->priority($priority)
            ->search($search)
            ->latest()
            ->paginate(10)
            ->withQueryString(); // biar filter tetep nempel pas pindah halaman

        // Data buat dropdown kategori (unik, punya user ini aja)
        $categories = Todo::where('user_id', $userId)
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        // === Data ringkasan untuk Dashboard ===
        $total     = Todo::where('user_id', $userId)->count();
        $completed = Todo::where('user_id', $userId)->where('is_completed', true)->count();
        $pending   = $total - $completed;
        $progress  = $total > 0 ? round(($completed / $total) * 100) : 0;

        // Data buat chart: jumlah task per kategori
        $chartByCategory = Todo::where('user_id', $userId)
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->orderBy('category')
            ->get();

        // Data buat chart: jumlah task per prioritas
        $chartByPriority = Todo::where('user_id', $userId)
            ->select('priority', DB::raw('count(*) as total'))
            ->groupBy('priority')
            ->get();

        return view('dashboard', compact(
            'todos',
            'categories',
            'status',
            'category',
            'priority',
            'search',
            'total',
            'completed',
            'pending',
            'progress',
            'chartByCategory',
            'chartByPriority'
        ));
    }

    // Nampilin form tambah
    public function create()
    {
        $categories = Todo::where('user_id', Auth::id())
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('todos.create', compact('categories'));
    }

    // Nyimpen data baru -> redirect ke dashboard
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'priority' => 'required|in:rendah,sedang,tinggi',
        ]);

        Todo::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'category' => $request->category ?: 'Umum',
            'priority' => $request->priority,
            'is_completed' => false,
        ]);

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil ditambah, bray!');
    }

    // Nampilin form edit
    public function edit(Todo $todo)
    {
        if ($todo->user_id !== Auth::id()) {
            abort(403, 'Lu nggak punya akses ke tugas ini cuy!');
        }

        $categories = Todo::where('user_id', Auth::id())
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('todos.edit', compact('todo', 'categories'));
    }

    // Update data -> redirect ke dashboard
    public function update(Request $request, Todo $todo)
    {
        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'nullable|string|max:100',
            'priority' => 'required|in:rendah,sedang,tinggi',
        ]);

        $todo->update([
            'title' => $request->title,
            'category' => $request->category ?: 'Umum',
            'priority' => $request->priority,
            'is_completed' => $request->has('is_completed'),
        ]);

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil di-update!');
    }

    // Hapus data -> redirect ke dashboard
    public function destroy(Todo $todo)
    {
        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }

        $todo->delete();

        return redirect()->route('dashboard')->with('success', 'Tugas berhasil dihapus!');
    }
}
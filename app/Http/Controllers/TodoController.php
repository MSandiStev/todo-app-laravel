<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    // Nampilin data todo di dashboard
    public function index()
    {
        $todos = Todo::where('user_id', Auth::id())->get();
        return view('dashboard', compact('todos'));
    }

    // Nampilin form tambah
    public function create()
    {
        return view('todos.create');
    }

    // Nyimpen data baru -> redirect ke dashboard
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        Todo::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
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

        return view('todos.edit', compact('todo'));
    }

    // Update data -> redirect ke dashboard
    public function update(Request $request, Todo $todo)
    {
        if ($todo->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $todo->update([
            'title' => $request->title,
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
<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    // Tampilkan semua todo
    public function index() {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('todolist', compact('todos'));
    }

    // Tambah todo baru
    public function store(Request $request) {
        $request->validate([
            'task' => 'required|string|max:255',
            'due_date' => 'nullable|date',
        ]);

        Todo::create([
            'task' => $request->task,
            'due_date' => $request->due_date,
        ]);

        return redirect()->route('todos.index');
    }

    // Tandai selesai
    public function done($id) {
        $todo = Todo::findOrFail($id);
        $todo->completed = true;
        $todo->completed_at = now(); // waktu selesai
        $todo->save();

        return redirect()->route('todos.index')->with('success', 'Tugas selesai!');
    }

    // Hapus todo
    public function destroy(Todo $todo) {
        $todo->delete();
        return redirect()->route('todos.index')->with('success', 'Tugas dihapus!');
    }
}


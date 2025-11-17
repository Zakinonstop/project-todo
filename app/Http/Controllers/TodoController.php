<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller
{
    public function index()
    {
        $todos = Todo::orderBy('created_at', 'desc')
            ->simplePaginate(7);

        return view('index', compact('todos'));
    }

    public function toggle(Todo $todo)
    {
        $todo->is_done = !$todo->is_done;
        $todo->save();
        return redirect()->back();
    }

    public function store(Request $request) {

        $request->validate([
            'title' => 'required'
        ]);

        Todo::create($request->all());
        return redirect()->back();
    }
}

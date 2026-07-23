<?php

namespace App\Http\Controllers;

use App\Models\Task;

class HelloController extends Controller
{
    public function index()
    {
        $tasks = Task::all();
        // $tasks = Task::where('id', '>', 1)->get();

        return view('hello', compact('tasks'));
    }
}

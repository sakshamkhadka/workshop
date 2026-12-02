<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Task;
class PageController extends Controller
{
public function index()
{
    $tasks = Task::all();
    return view('tasks', compact('tasks'));
}

public function store(Request $request)
{
    Task::create(['title' => $request->title]);
 
   return redirect('/tasks');
}
}

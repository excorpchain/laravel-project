<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    public function index()
    {
        $db = DB::connection();

        return view('tasks', [
            'tasks' => Task::orderBy('id')->get(),
            'dbDriver' => $db->getDriverName(),
            'dbName' => $db->getDatabaseName(),
            'dbVersion' => $db->scalar('select version()'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['title' => ['required', 'string', 'max:200']]);
        Task::create($data);

        return redirect()->route('tasks.index')->with('status', 'Задача добавлена');
    }

    public function toggle(Task $task)
    {
        $task->update(['is_done' => ! $task->is_done]);

        return redirect()->route('tasks.index');
    }
}

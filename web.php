<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Task;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/tasks', function () {
    return Task::all();
});

Route::post('/tasks', function (Request $request) {

    Task::create([
        'title' => $request->title,
        'description' => $request->description,
        'due_date' => $request->due_date,
    ]);

    return redirect('/tasks');
});

Route::patch('/tasks/{task}/complete', function (Task $task) {

    $task->update([
        'is_completed' => true,
        'completed_at' => now()
    ]);

    return redirect('/tasks');
});

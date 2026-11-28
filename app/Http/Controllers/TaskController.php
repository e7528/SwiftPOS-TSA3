<?php
namespace App\Http\Controllers;
use App\Models\Task;
use Illuminate\View\View;
class TaskController extends Controller
{
    public function welcome(): View
    {
        $tasks = Task::query()->forToday()->orderBy('id')->get();
        return view('tasks.welcome', compact('tasks'));
    }
    public function index(): View
    {
        $tasks = Task::query()->orderBy('task_date')->orderBy('id')->get();
        return view('tasks.index', compact('tasks'));
    }
}

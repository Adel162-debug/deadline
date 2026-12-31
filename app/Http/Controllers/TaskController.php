<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $userId = Auth::id();
        $view = $request->query('view', 'Semua Tugas');
        $filter = $request->query('filter', 'Semua');
        $search = trim($request->query('search', ''));
        $sort = $request->query('sort', 'deadline');

        $allTasks = Task::where('user_id', $userId)->get();
        $totalCount = $allTasks->count();
        $doneCount = $allTasks->where('status', 'Done')->count();

        $today = Carbon::today();
        $nextWeek = Carbon::today()->addDays(6);
        $weeklyCount = $allTasks->where('status', 'Todo')
            ->filter(fn($t) => $t->deadline->between($today, $nextWeek))
            ->count();

        $query = Task::where('user_id', $userId);

        if ($view === 'Selesai') {
            $query->where('status', 'Done');
        } elseif ($view === 'Mendatang') {
            $query->where('status', 'Todo')->whereDate('deadline', '>=', $today);
        } elseif ($filter === 'Belum Selesai') {
            $query->where('status', 'Todo');
        } elseif ($filter === 'Selesai') {
            $query->where('status', 'Done');
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($sort === 'title') {
            $query->orderBy('title', 'asc');
        } elseif ($sort === 'priority') {
            $query->orderByRaw("CASE priority WHEN 'High' THEN 0 WHEN 'Medium' THEN 1 WHEN 'Low' THEN 2 ELSE 3 END")
                  ->orderBy('deadline', 'asc');
        } else {
            $query->orderByRaw("CASE status WHEN 'Todo' THEN 0 WHEN 'Done' THEN 1 ELSE 2 END")
                  ->orderBy('deadline', 'asc');
        }

        $tasks = $query->get();

        return view('tasks.index', compact(
            'tasks', 'view', 'filter', 'search', 'sort',
            'totalCount', 'doneCount', 'weeklyCount', 'today'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:240'],
            'deadline' => ['required', 'date'],
            'priority' => ['required', 'in:Low,Medium,High'],
            'status' => ['required', 'in:Todo,Done'],
            'category' => ['required', 'in:Kuliah,Lamaran,Pribadi'],
        ]);

        Task::create([...$validated, 'user_id' => Auth::id()]);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function update(Request $request, Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:240'],
            'deadline' => ['required', 'date'],
            'priority' => ['required', 'in:Low,Medium,High'],
            'status' => ['required', 'in:Todo,Done'],
            'category' => ['required', 'in:Kuliah,Lamaran,Pribadi'],
        ]);

        $task->update($validated);

        return back()->with('success', 'Tugas berhasil diperbarui.');
    }

    public function toggle(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);

        $task->update([
            'status' => $task->status === 'Done' ? 'Todo' : 'Done',
        ]);

        return back();
    }

    public function destroy(Task $task)
    {
        abort_if($task->user_id !== Auth::id(), 403);
        $task->delete();

        return back()->with('success', 'Tugas berhasil dihapus.');
    }
}
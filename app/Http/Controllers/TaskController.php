<?php

namespace App\Http\Controllers;

use App\Models\Priority;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\RedirectController;
use Illuminate\Support\ValidatedInput;
use function Laravel\Prompts\title;

class TaskController extends Controller
{
    private int $DEFAULT_STATUS_ID = 1;
    public function index()
    {
        $tasks = Task::with(['status', 'priority'])->get()->toArray();
        $statusCount = $this->getStatus($tasks);
        $getPriorities = Priority::orderBy('id', 'asc')->get()->toArray();

        $property = [
            'tasks' => $tasks,
            'statuses' => $statusCount,
            'priorities' => $getPriorities
        ];

        return view('tasks', $property);
    }

    public function getTasks(string $statusId, string $priorityId)
    {
        $tasks = Task::query()
            ->with(['status', 'priority'])
            ->when(
                $statusId !== '*',
                fn ($query) => $query->where('status_id', $statusId)
            )
            ->when(
                $priorityId !== '*',
                fn ($query) => $query->where('priority_id', $priorityId)
            )
            ->get();
        return response()->json($tasks);
    }

    public function getTasksByStatus($statusName)
    {
        if ($statusName == 'All Tasks'){
            return response()->json(Task::query()->with(['status', 'priority'])->get());
        }
        $tasks = Task::query()
            ->with(['status', 'priority'])
            ->when(
                $statusName !== '*',
                fn ($query) => $query->whereRelation('status', 'name', $statusName)
            )->get();

        return response()->json($tasks);
    }

    public function getTasksByName(string $title)
    {
        $getByTitle = Task::where('title', 'LIKE', '%'.$title.'%')->get()->toArray();

        return response()->json($getByTitle);
    }

    private function getStatus(array $tasks): array
    {
        $count = [];

        foreach ($tasks as $task) {
            $count[$task['status_id']]['count'] = ($count[$task['status_id']]['count'] ?? 0) + 1;
            $count[$task['status_id']]['name'] = $task['status']['name'] ?? '';
        }

        return $count;
    }

    public function store(Request $request): RedirectResponse
    {
        $validation = $request->validate(
            [
                'title' => 'required|max:255',
                'priority' => 'required',
                'description' => 'required',
                'date' => 'required',
            ]
        );


        $task = Task::create([
            'title' => $validation['title'],
            'description' => $validation['description'],
            'status_id' => $this->DEFAULT_STATUS_ID,
            'priority_id' => $validation['priority'],
            'date' => $validation['date'],
        ]);

        return redirect()->route('tasks');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Priority;
use Illuminate\Http\Request;
use App\Models\Task;

class HomeController extends Controller
{
    public function index()
    {
        $tasks = Task::with(['status', 'priority'])->get()->toArray();
        $getStatuses = $this->getStatus($tasks);
        $getPriorities = Priority::orderBy('id', 'asc')->get()->toArray();

        $percent = (int) round(($getStatuses['Completed'] / count($tasks)) * 100);

        return view('home', ['tasks' => $tasks, 'statuses' => $getStatuses, 'percent' => $percent, 'priorities' => $getPriorities]);
    }

    private function getStatus(array $tasks): array
    {
        $count = [];

        foreach ($tasks as $task) {
            $count[$task['status']['name']] = ($count[$task['status']['name']] ?? 0) + 1;
        }

        return $count;
    }
}

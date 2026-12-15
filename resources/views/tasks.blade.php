<x-header :priorities="$priorities">
    <x-slot name="content">
        <!-- Statistics -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

            <div class="bg-white p-5 rounded-2xl border border-slate-200">
                <p class="text-sm text-slate-500">Total Tasks</p>
                <h3 class="text-3xl font-bold mt-3">{{ count($tasks) }}</h3>
            </div>

            @foreach($statuses as $status)
                <div class="bg-white p-5 rounded-2xl border border-slate-200">
                    <p class="text-sm text-slate-500">{{ $status['name'] }}</p>
                    <h3 class="text-3xl font-bold mt-3">{{ $status['count'] }}</h3>
                </div>
            @endforeach

        </section>

        <!-- Tasks Container -->
        <section class="bg-white border border-slate-200 rounded-2xl">

            <!-- Title and Button -->
            <div class="p-5 md:p-6 flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-slate-100">

                <div>
                    <h3 class="text-lg font-bold">All Tasks</h3>
                    <p class="text-sm text-slate-400 mt-1">You have {{ count($tasks) }} tasks in total</p>
                </div>

                <button id="openModal" class="flex items-center justify-center gap-2 bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm hover:bg-indigo-700">
                    <i data-lucide="plus" class="w-4"></i>
                    Add New Task
                </button>

            </div>

            <!-- Search and Filters -->
            <div class="p-5 md:p-6 flex flex-col lg:flex-row gap-3">

                <div class="relative flex-1">
                    <i data-lucide="search" class="absolute left-3 top-3 w-4 text-slate-400"></i>
                    <input id="searchInput" type="text"
                           placeholder="Search tasks..."
                           class="w-full border border-slate-200 rounded-xl pl-10 pr-4 py-2.5 text-sm outline-none focus:border-indigo-500">
                </div>

                <select id="statusFilter" class="border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none">
                    <option value="*">All Status</option>
                    <option value="1">Pending</option>
                    <option value="2">In Progress</option>
                    <option value="3">Completed</option>
                </select>

                <select id="priorityFilter" class="border border-slate-200 rounded-xl px-4 py-2.5 text-sm outline-none">
                    <option value="*">All Priorities</option>
                    <option value="1">High</option>
                    <option value="2">Medium</option>
                    <option value="3">Low</option>
                </select>

            </div>

            <!-- Table -->
            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-slate-50 text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-6 py-4 font-medium">Task Name</th>
                        <th class="px-6 py-4 font-medium">Priority</th>
                        <th class="px-6 py-4 font-medium">Due Date</th>
                        <th class="px-6 py-4 font-medium">Status</th>
                        <th class="px-6 py-4 font-medium text-right">Action</th>
                    </tr>
                    </thead>

                    <tbody id="taskTable" class="divide-y divide-slate-100">

                    @foreach($tasks as $task)

                    <tr class="task-row hover:bg-slate-50"
                        data-name="Design new landing page"
                        data-status="In Progress"
                        data-priority="High">

                        <td class="px-6 py-5">
                            <div class="flex items-center gap-3">
                                <div>
                                    <p class="font-semibold text-sm">{{ $task['title'] }}</p>
                                    <p class="text-xs text-slate-400 mt-1">{{ $task['description'] }}</p>
                                </div>
                            </div>
                        </td>



                        <td class="px-6 py-5">
                            <span class="px-3 py-1 rounded-full bg-red-50 text-red-500 text-xs">{{ $task['priority']['name'] ?? '' }}</span>
                        </td>

                        <td class="px-6 py-5 text-sm text-slate-500">{{ date('F j, Y', strtotime($task['date'])) }}</td>

                        <td class="px-6 py-5">
                            <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-xs">{{ $task['status']['name'] ?? '' }}</span>
                        </td>

                        <td class="px-6 py-5 text-right">
                            <button class="text-slate-400 hover:text-slate-800">
                                <i data-lucide="more-horizontal" class="w-5"></i>
                            </button>
                        </td>
                    </tr>

                    @endforeach

                    </tbody>

                </table>

                <p id="emptyMessage" class="hidden text-center text-slate-400 py-10 text-sm">
                    No tasks found.
                </p>

            </div>

            <!-- Pagination -->
            <div class="p-5 border-t border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                <p class="text-sm text-slate-400">Showing 1-5 of 24 tasks</p>

                <div class="flex items-center gap-2">
                    <button class="border border-slate-200 rounded-lg p-2 text-slate-400 hover:bg-slate-50">
                        <i data-lucide="chevron-left" class="w-4"></i>
                    </button>

                    <button class="bg-indigo-600 text-white rounded-lg w-9 h-9 text-sm">1</button>
                    <button class="border border-slate-200 rounded-lg w-9 h-9 text-sm hover:bg-slate-50">2</button>
                    <button class="border border-slate-200 rounded-lg w-9 h-9 text-sm hover:bg-slate-50">3</button>

                    <button class="border border-slate-200 rounded-lg p-2 text-slate-400 hover:bg-slate-50">
                        <i data-lucide="chevron-right" class="w-4"></i>
                    </button>
                </div>
            </div>


        </section>
    </x-slot>
</x-header>

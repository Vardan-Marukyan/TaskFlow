<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Todo Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="hidden md:flex w-64 bg-white border-r border-slate-200 p-6 flex-col">

        <div class="flex items-center gap-3 mb-10">
            <div class="bg-indigo-600 text-white p-2 rounded-xl">
                <i data-lucide="check-check"></i>
            </div>
            <h1 class="text-xl font-bold">TaskFlow</h1>
        </div>

        <p class="text-xs font-semibold text-slate-400 uppercase mb-4">
            Workspace
        </p>

        <nav class="space-y-2">

            <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl  {{request()->is('home') ? 'gap-3 px-4 py-3 rounded-xl bg-indigo-50 text-indigo-600 font-medium"' : 'text-slate-500 hover:bg-slate-100'}} ">
                <i data-lucide="layout-dashboard" class="w-5"></i>
                Dashboard
            </a>

            <a href="{{ route('tasks') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl  {{request()->is('tasks') ? 'gap-3 px-4 py-3 rounded-xl bg-indigo-50 text-indigo-600 font-medium"' : 'text-slate-500 hover:bg-slate-100'}} ">
                <i data-lucide="list-todo" class="w-5"></i>
                My Tasks
                <span class="ml-auto text-xs bg-slate-100 px-2 py-1 rounded-lg">12</span>
            </a>

            <a href="#" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-500 hover:bg-slate-100">
                <i data-lucide="check-circle" class="w-5"></i>
                Completed
            </a>

        </nav>

    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-5 md:p-8">

        <!-- Header -->
        <header class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 mb-8">

            <div>
                <h2 class="text-2xl font-bold">Dashboard</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Welcome back! Here's your productivity overview.
                </p>
            </div>

            <div class="flex items-center gap-3">

                <button class="p-2.5 bg-white border border-slate-200 rounded-xl hover:bg-slate-100">
                    <i data-lucide="bell" class="w-5"></i>
                </button>

                <div class="flex items-center gap-3 bg-white border border-slate-200 rounded-xl p-2">
                    <div class="w-9 h-9 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold">
                        JD
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-sm font-semibold">John Doe</p>
                        <p class="text-xs text-slate-400">Administrator</p>
                    </div>
                    <i data-lucide="chevron-down" class="w-4 text-slate-400"></i>
                </div>

            </div>
        </header>


        {{ $content }}

        <footer class="mt-8 text-center text-xs text-slate-400">
            © 2026 TaskFlow. All rights reserved.
        </footer>

    </main>

</div>

<!-- Add Task Modal -->
<div id="taskModal" class="hidden fixed inset-0 bg-slate-900/40 items-center justify-center p-4 z-50">

    <div class="bg-white rounded-2xl p-6 w-full max-w-md shadow-xl">

        <div class="flex justify-between items-center mb-5">
            <h3 class="text-lg font-bold">Create new task</h3>
            <button id="closeModal" class="text-slate-400 hover:text-slate-800">
                <i data-lucide="x"></i>
            </button>
        </div>

        <form id="taskForm" class="space-y-4" method="post" action="{{ route('task.store')  }}" >

            @csrf

            <div>
                <label class="block text-sm font-medium mb-2">Task name</label>
                <input name='title' id="taskName" required type="text"
                       placeholder="Enter task name"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Task description</label>
                <input name='description' required type="text"
                       placeholder="Enter task name"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-indigo-500">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Priority</label>
                <select name="priority" id="taskPriority" class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none">
                    @foreach($priorities as $priority)
                        <option value="{{$priority['id']}}">{{$priority['name']}}</option>
                    @endforeach

                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Task Date</label>
                <input name="date" id="taskDate" required type="date"
                       placeholder="Enter task date"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 outline-none focus:border-indigo-500">
            </div>

            <button type="submit" class="w-full bg-indigo-600 text-white py-3 rounded-xl hover:bg-indigo-700">
                Create Task
            </button>

        </form>
    </div>
</div>

<script>
    lucide.createIcons();

    const modal = document.getElementById('taskModal');
    const addBtn = document.getElementById('addTaskBtn');
    const closeBtn = document.getElementById('closeModal');
    const taskForm = document.getElementById('taskForm');
    const taskList = document.getElementById('taskList');

    addBtn.addEventListener('click', () => {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    });

    closeBtn.addEventListener('click', closeModal);

    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeModal();
    });

    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    taskForm.addEventListener('submit', (e) => {
        e.preventDefault();

        const name = document.getElementById('taskName').value.trim();
        const priority = document.getElementById('taskPriority').value;

        if (!name) return;

        const colors = {
            High: 'bg-red-50 text-red-500',
            Medium: 'bg-yellow-50 text-yellow-600',
            Low: 'bg-blue-50 text-blue-600'
        };

        const task = document.createElement('div');
        task.className = 'flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 border border-slate-100';

        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.className = 'w-4 h-4 accent-indigo-600';

        const content = document.createElement('div');
        content.className = 'flex-1';

        const title = document.createElement('p');
        title.className = 'font-medium text-sm';
        title.textContent = name;

        const date = document.createElement('p');
        date.className = 'text-xs text-slate-400 mt-1';
        date.textContent = 'Just now';

        content.append(title, date);

        const badge = document.createElement('span');
        badge.className = `text-xs px-3 py-1 rounded-full ${colors[priority]}`;
        badge.textContent = priority;

        task.append(checkbox, content, badge);

        checkbox.addEventListener('change', () => {
            title.classList.toggle('line-through', checkbox.checked);
            title.classList.toggle('text-slate-400', checkbox.checked);
        });

        taskList.prepend(task);

        taskForm.reset();
        closeModal();

        lucide.createIcons();
    });
</script>

</body>
</html>

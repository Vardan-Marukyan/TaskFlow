<x-header :priorities="$priorities">
    <x-slot name="content">
        <!-- Statistics -->
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-8">

            <div class="bg-white p-5 rounded-2xl border border-slate-200">
                <p class="text-sm text-slate-500">Total Tasks</p>
                <h3 class="text-3xl font-bold mt-3">{{ count($tasks) }}</h3>
            </div>

            @foreach($statuses as $status => $index)
                <div class="bg-white p-5 rounded-2xl border border-slate-200">
                    <p class="text-sm text-slate-500">{{ $status }}</p>
                    <h3 class="text-3xl font-bold mt-3">{{ $index }}</h3>
                </div>
            @endforeach

        </section>

        <!-- Content Grid -->
        <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">

            <!-- Tasks -->
            <div class="xl:col-span-2 bg-white border border-slate-200 rounded-2xl p-5">

                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="font-bold text-lg">My Tasks</h3>
                        <p class="text-sm text-slate-400 mt-1">Manage your daily tasks</p>
                    </div>

                    <button id="addTaskBtn" class="flex items-center gap-2 bg-indigo-600 text-white px-4 py-2.5 rounded-xl text-sm hover:bg-indigo-700">
                        <i data-lucide="plus" class="w-4"></i>
                        Add Task
                    </button>
                </div>

                <div class="flex gap-3 border-b border-slate-100 mb-4 text-sm">
                    <button class="statuses-button pb-3 border-b-2 border-indigo-600 text-indigo-600 font-medium">All Tasks</button>
                    @foreach($statuses as $index => $status )
                        <button  class="statuses-button pb-3 text-slate-400">{{ $index }}</button>
                    @endforeach

                </div>

                <div id="taskList" class="space-y-3">
                    @foreach($tasks as $task)
                        <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 border border-slate-100">
                            <input type="checkbox" class="w-4 h-4 accent-indigo-600">
                            <div class="flex-1">
                                <p class="font-medium text-sm">{{ $task['title'] }}</p>
                                <p class="text-xs text-slate-400 mt-1">{{ date("F j, g:i A",strtotime($tasks[1]['date'])) }}</p>
                            </div>
                            <span class="text-xs px-3 py-1 rounded-full bg-red-50 text-red-500">{{ $task['status']['name'] }}</span>
                            <button class="text-slate-400 hover:text-slate-700">
                                <i data-lucide="more-horizontal" class="w-5"></i>
                            </button>
                        </div>
                    @endforeach

                </div>

                <div class="text-center mt-5">
                    <a href="{{ route('tasks') }}" class="text-sm text-indigo-600 font-medium hover:underline">
                        View all tasks →
                    </a>
                </div>

            </div>

            <!-- Right Column -->
            <div class="space-y-6">

                <!-- Progress -->
                <div class="bg-white border border-slate-200 rounded-2xl p-5">
                    <h3 class="font-bold text-lg">Weekly Progress</h3>
                    <p class="text-sm text-slate-400 mt-1">Your productivity this week</p>

                    <div class="flex justify-center my-7">
                        <div class="relative w-36 h-36 rounded-full flex items-center justify-center"
                             style="background: conic-gradient(#4f46e5 0% {{$percent}}%, #e2e8f0 {{$percent}}% 100%)">
                            <div class="absolute inset-3 bg-white rounded-full flex flex-col items-center justify-center">
                                <span class="text-3xl font-bold">{{ $percent }}</span>
                                <span class="text-xs text-slate-400">Completed</span>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Completed tasks</span>
                        <span class="font-semibold">{{ $statuses['Completed'] }} / {{ count($tasks) }}</span>
                    </div>

                    <div class="w-full bg-slate-100 rounded-full h-2 mt-3">
                        <div class="bg-indigo-600 h-2 rounded-full w-{{ $percent }}/100"></div>
                    </div>
                </div>

            </div>

        </section>
    </x-slot>
</x-header>

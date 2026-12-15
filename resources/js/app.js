const taskStatusFilterSelect = document.querySelector('#statusFilter')
const taskPriorityFilterSelect = document.querySelector('#priorityFilter')
const searchTask = document.querySelector('#searchInput')
const openModal = document.querySelector('#openModal')
const closeModal = document.querySelector('#closeModal')
const modal = document.querySelector('#taskModal')
const statusesButton = document.querySelectorAll('.statuses-button')

if(statusesButton.length){
    statusesButton.forEach(el => {
        el.addEventListener('click', async () => {
            try {
                const resp = await fetch(`/tasks/get-by-status/${el.innerHTML}`)

                if (!resp.ok) {
                    throw new Error('Request failed');
                }

                const json = await resp.json()

                updateTaskList(json)

            } catch (error) {
                console.error(error);
            }
        })
    })
}

const updateTaskList = (tasks) => {
    const taskList = document.querySelector("#taskList");

    taskList.innerHTML = tasks.map(task => {

        const priorityStyles = {
            High: "bg-red-50 text-red-500",
            Medium: "bg-yellow-50 text-yellow-600",
            Low: "bg-green-50 text-green-600"
        };

        const priorityClass = priorityStyles[task.priority?.name]
            || "bg-slate-50 text-slate-500";

        const date = new Date(task.date);

        const formattedDate = date.toLocaleDateString("en-US", {
            month: "short",
            day: "numeric"
        });

        const formattedTime = date.toLocaleTimeString("en-US", {
            hour: "2-digit",
            minute: "2-digit"
        });

        return `
            <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-slate-50 border border-slate-100">

                <input
                    type="checkbox"
                    class="w-4 h-4 accent-indigo-600"
                    ${task.status?.name === "Completed" ? "checked" : ""}
                >

                <div class="flex-1">
                    <p class="font-medium text-sm">
                        ${task.title}
                    </p>

                    <p class="text-xs text-slate-400 mt-1">
                        ${formattedDate} · ${formattedTime}
                    </p>
                </div>

                <span class="text-xs px-3 py-1 rounded-full ${priorityClass}">
                    ${task.priority?.name ?? "Unknown"}
                </span>

                <button class="text-slate-400 hover:text-slate-700">
                    <i data-lucide="more-horizontal" class="w-5"></i>
                </button>

            </div>
        `;
    }).join("");

    lucide.createIcons();
};

openModal.addEventListener('click', () => {
    modal.style.display = 'flex';
})

closeModal.addEventListener('click', () => {
    modal.style.display = 'none';
})

const updateHomeTasksPageByStatus = (tasks) => {

}

const updateTaskBlock = (tasks) => {
    if (!tasks || tasks.length === 0) {
        return `
            <tbody id="taskTable"></tbody>
            <p class="no-task text-center text-slate-400 py-10 text-sm">
                No tasks found.
            </p>
        `;
    }

    return `
        <tbody id="taskTable" class="divide-y divide-slate-100">
            ${tasks.map(task => `
                <tr class="task-row hover:bg-slate-50"
                    data-name="${task.title ?? ''}"
                    data-status="${task.status?.name ?? ''}"
                    data-priority="${task.priority?.name ?? ''}">

                    <td class="px-6 py-5">
                        <div class="flex items-center gap-3">
                            <div>
                                <p class="font-semibold text-sm">
                                    ${task.title ?? ''}
                                </p>
                                <p class="text-xs text-slate-400 mt-1">
                                    ${task.description ?? ''}
                                </p>
                            </div>
                        </div>
                    </td>

                    <td class="px-6 py-5">
                        <span class="px-3 py-1 rounded-full bg-red-50 text-red-500 text-xs">
                            ${task.priority?.name ?? ''}
                        </span>
                    </td>

                    <td class="px-6 py-5 text-sm text-slate-500">
                        ${task.date ? new Date(task.date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    }) : ''}
                    </td>

                    <td class="px-6 py-5">
                        <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-600 text-xs">
                            ${task.status?.name ?? ''}
                        </span>
                    </td>

                    <td class="px-6 py-5 text-right">
                        <button class="text-slate-400 hover:text-slate-800">
                            <i data-lucide="more-horizontal" class="w-5"></i>
                        </button>
                    </td>

                </tr>
            `).join('')}
        </tbody>
    `;
};



const event = async () => {
    const taskStatusFilterValue = taskStatusFilterSelect.value
    const taskPriorityFilterValue = taskPriorityFilterSelect.value

    try {
        const resp = await fetch(`/tasks/get_by_status_priority/${taskStatusFilterValue}/${taskPriorityFilterValue}`)

        if (!resp.ok) {
            throw new Error('Request failed');
        }

        const json = await resp.json()

        const emptyMessage = document.querySelector('.no-task')
        emptyMessage?.remove()
        document.querySelector('#taskTable').outerHTML = updateTaskBlock(json);

    } catch (error) {
        console.error(error);
    }
}


taskStatusFilterSelect.addEventListener('change', event)

taskPriorityFilterSelect.addEventListener('change', event)

searchTask.addEventListener('input', async () => {
    try {
        const resp = await fetch(`/tasks/${searchTask.value}`)

        if (!resp.ok) {
            throw new Error('Request failed');
        }

        const json = await resp.json()

        const emptyMessage = document.querySelector('.no-task')
        emptyMessage?.remove()
        document.querySelector('#taskTable').outerHTML = updateTaskBlock(json);

    } catch (error) {
        console.error(error);
    }
})



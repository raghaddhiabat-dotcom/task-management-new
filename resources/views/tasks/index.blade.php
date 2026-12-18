<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tasks') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h3 class="text-lg font-bold mb-6">My Tasks</h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse">
                        <thead>
                            <tr class="bg-gray-100 text-left">
                                <th class="p-3">Task</th>
                                <th class="p-3">Department</th>
                                <th class="p-3">Assigned To</th>
                                <th class="p-3">Priority</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Due Date</th>
                                <th class="p-3">Details</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($tasks as $task)
                                <tr class="border-b">
                                    <td class="p-3">{{ $task->title }}</td>
                                    <td class="p-3">{{ $task->department?->name ?? '-' }}</td>
                                    <td class="p-3">{{ $task->assignee?->name ?? '-' }}</td>
                                    <td class="p-3">{{ ucfirst($task->priority) }}</td>
                                    <td class="p-3">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</td>
                                    <td class="p-3">{{ $task->due_date?->format('Y-m-d') ?? '-' }}</td>
                                    <td class="p-3">
                                        <a href="{{ route('tasks.show', $task) }}"
                                           class="text-blue-600 hover:underline">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-6 text-center text-gray-500">
                                        No tasks available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $tasks->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

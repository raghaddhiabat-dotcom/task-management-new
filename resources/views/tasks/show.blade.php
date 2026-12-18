<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Task Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-2xl font-bold mb-6">
                    {{ $task->title }}
                </h3>

                <div class="space-y-4">
                    <p><strong>Description:</strong>
                        {{ $task->description ?? 'No description' }}
                    </p>

                    <p><strong>Department:</strong>
                        {{ $task->department?->name ?? '-' }}
                    </p>

                    <p><strong>Assigned To:</strong>
                        {{ $task->assignee?->name ?? '-' }}
                    </p>

                    <p><strong>Created By:</strong>
                        {{ $task->creator?->name ?? '-' }}
                    </p>

                    <p><strong>Priority:</strong>
                        {{ ucfirst($task->priority) }}
                    </p>

                    <p><strong>Status:</strong>
                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                    </p>

                    <p><strong>Due Date:</strong>
                        {{ $task->due_date?->format('Y-m-d') ?? '-' }}
                    </p>
                </div>

                <div class="mt-8 flex items-center gap-4">
                    <a href="{{ route('tasks.index') }}"
                       class="text-blue-600 hover:underline">
                        Back to Tasks
                    </a>

                    @can('update', $task)
                        <span class="text-gray-500 text-sm">
                            Edit permitted
                        </span>
                    @endcan

                    @can('delete', $task)
                        <span class="text-gray-500 text-sm">
                            Delete permitted
                        </span>
                    @endcan
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

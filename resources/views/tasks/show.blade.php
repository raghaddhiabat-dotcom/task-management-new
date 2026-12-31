<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Task Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Task Details -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 text-green-800 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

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
                        <a href="{{ route('tasks.edit', $task) }}"
                           class="text-indigo-600 hover:underline">
                            Edit Task
                        </a>
                    @endcan
                </div>
            </div>

            <!-- Update Task Status -->
            @can('updateStatus', $task)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">

                    <h3 class="text-xl font-bold mb-4">
                        Update Task Status
                    </h3>

                    <form method="POST"
                          action="{{ route('tasks.status.update', $task) }}">
                        @csrf
                        @method('PATCH')

                        <label for="status" class="block font-semibold mb-2">
                            Select New Status
                        </label>

                        <select name="status"
                                id="status"
                                required
                                class="w-full rounded-lg border-gray-300 shadow-sm">
                            <option value="pending"
                                @selected($task->status === 'pending')>
                                Pending
                            </option>

                            <option value="in_progress"
                                @selected($task->status === 'in_progress')>
                                In Progress
                            </option>

                            <option value="completed"
                                @selected($task->status === 'completed')>
                                Completed
                            </option>
                        </select>

                        <button type="submit"
                                style="display:inline-block; background-color:#4f46e5; color:white; padding:12px 24px; border-radius:8px; margin-top:16px; font-weight:bold; cursor:pointer; border:none;">
                            Update Status
                        </button>
                    </form>
                </div>
            @endcan

            <!-- Task Comments -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-xl font-bold mb-6">
                    Task Comments ({{ $task->comments->count() }})
                </h3>

                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-lg">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @can('comment', $task)
                    <form method="POST"
                          action="{{ route('tasks.comments.store', $task) }}"
                          class="mb-8">
                        @csrf

                        <label for="body" class="block font-semibold mb-2">
                            Add a Comment
                        </label>

                        <textarea
                            id="body"
                            name="body"
                            rows="4"
                            maxlength="5000"
                            required
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            placeholder="Write your comment here...">{{ old('body') }}</textarea>

                        <button type="submit"
                                style="display:inline-block; background-color:#4f46e5; color:white; padding:12px 24px; border-radius:8px; margin-top:12px; font-weight:bold; cursor:pointer; border:none;">
                            Post Comment
                        </button>
                    </form>
                @endcan

                <div class="space-y-4">
                    @forelse($task->comments->sortByDesc('created_at') as $comment)
                        <div class="border border-gray-200 rounded-lg p-4">

                            <div class="flex justify-between items-start gap-4">
                                <div>
                                    <p class="font-semibold">
                                        {{ $comment->user?->name ?? 'Unknown User' }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        {{ $comment->created_at?->format('Y-m-d H:i') }}
                                    </p>
                                </div>

                                @can('comment', $task)
                                    @if(auth()->user()->isAdmin() || auth()->id() === $comment->user_id)
                                        <form method="POST"
                                              action="{{ route('tasks.comments.destroy', [$task, $comment]) }}"
                                              onsubmit="return confirm('Delete this comment?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    style="color:#dc2626; font-weight:bold; cursor:pointer;">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                @endcan
                            </div>

                            <p class="mt-3 text-gray-700 whitespace-pre-wrap">{{ $comment->body }}</p>
                        </div>
                    @empty
                        <p class="text-gray-500">No comments yet.</p>
                    @endforelse
                </div>
            </div>

            <!-- Task Activity History -->
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <h3 class="text-xl font-bold mb-6">
                    Task Activity History ({{ $task->activities->count() }})
                </h3>

                <div class="space-y-4">
                    @forelse($task->activities->sortByDesc('created_at') as $activity)
                        <div class="border border-gray-200 rounded-lg p-4">

                            <div class="flex justify-between items-start gap-4">
                                <div>
                                    <p class="font-semibold text-gray-800">
                                        {{ $activity->user?->name ?? 'Unknown User' }}
                                    </p>

                                    <p class="text-sm text-gray-500">
                                        {{ $activity->created_at?->format('Y-m-d H:i') }}
                                    </p>
                                </div>

                                <span style="background:#eef2ff; color:#4338ca; padding:5px 12px; border-radius:8px; font-weight:bold;">
                                    {{ ucfirst($activity->action) }}
                                </span>
                            </div>

                            @if($activity->old_value)
                                <div class="mt-3">
                                    <strong>Old Value:</strong>
                                    <pre style="white-space:pre-wrap; overflow-wrap:anywhere; background:#f9fafb; padding:10px; border-radius:6px;">{{ $activity->old_value }}</pre>
                                </div>
                            @endif

                            @if($activity->new_value)
                                <div class="mt-3">
                                    <strong>New Value:</strong>
                                    <pre style="white-space:pre-wrap; overflow-wrap:anywhere; background:#f9fafb; padding:10px; border-radius:6px;">{{ $activity->new_value }}</pre>
                                </div>
                            @endif

                        </div>
                    @empty
                        <p class="text-gray-500">
                            No activity recorded yet.
                        </p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

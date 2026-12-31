<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    @php
        $total = $stats['total'] ?? 0;
        $completed = $stats['completed'] ?? 0;
        $percentage = $total > 0
            ? round(($completed / $total) * 100)
            : 0;

        $taskCards = [
            [
                'label' => $user->isAdmin() ? 'All Tasks' : ($user->isManager() ? 'Department Tasks' : 'My Tasks'),
                'value' => $total,
                'color' => 'text-indigo-600',
                'background' => 'bg-indigo-50',
            ],
            [
                'label' => 'Pending',
                'value' => $stats['pending'] ?? 0,
                'color' => 'text-amber-600',
                'background' => 'bg-amber-50',
            ],
            [
                'label' => 'In Progress',
                'value' => $stats['in_progress'] ?? 0,
                'color' => 'text-blue-600',
                'background' => 'bg-blue-50',
            ],
            [
                'label' => 'Completed',
                'value' => $completed,
                'color' => 'text-green-600',
                'background' => 'bg-green-50',
            ],
            [
                'label' => 'Cancelled',
                'value' => $stats['cancelled'] ?? 0,
                'color' => 'text-gray-600',
                'background' => 'bg-gray-100',
            ],
            [
                'label' => 'Overdue',
                'value' => $stats['overdue'] ?? 0,
                'color' => 'text-red-600',
                'background' => 'bg-red-50',
            ],
        ];
    @endphp

    <div class="py-10 bg-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Welcome Section -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-gray-100">
                <h3 class="text-2xl font-bold text-gray-900">
                    Welcome back, {{ $user->name }}!
                </h3>

                <p class="mt-2 text-gray-600">
                    Role:
                    <span class="font-semibold">
                        {{ ucfirst($user->role) }}
                    </span>
                </p>

                <p class="text-gray-600">
                    Department:
                    {{ $user->department?->name ?? 'N/A' }}
                </p>

                <p class="mt-3 text-sm text-gray-500">
                    Here is your task management overview.
                </p>
            </div>

            <!-- Admin Statistics -->
            @if ($user->isAdmin())
                <h3 class="text-lg font-bold text-gray-800 mb-4">
                    System Overview
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

                    @foreach ([
                        ['label' => 'Companies', 'value' => $stats['companies']],
                        ['label' => 'Departments', 'value' => $stats['departments']],
                        ['label' => 'Users', 'value' => $stats['users']],
                        ['label' => 'Tasks', 'value' => $stats['tasks']],
                    ] as $item)
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
                            <p class="text-sm font-medium text-gray-500">
                                {{ $item['label'] }}
                            </p>

                            <p class="text-3xl font-bold text-indigo-600 mt-3">
                                {{ $item['value'] }}
                            </p>
                        </div>
                    @endforeach

                </div>
            @endif

            <!-- Task Statistics -->
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                Task Statistics
            </h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 mb-8">

                @foreach ($taskCards as $card)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-gray-600">
                                {{ $card['label'] }}
                            </p>

                            <span class="w-3 h-3 rounded-full {{ $card['background'] }}"></span>
                        </div>

                        <p class="text-3xl font-bold mt-4 {{ $card['color'] }}">
                            {{ $card['value'] }}
                        </p>

                    </div>
                @endforeach

            </div>

            <!-- Completion Progress -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold text-gray-800">
                        Task Completion Progress
                    </h3>

                    <span class="text-lg font-bold text-indigo-600">
                        {{ $percentage }}%
                    </span>
                </div>

                <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                    <div
                        class="bg-indigo-600 h-4 rounded-full"
                        style="width: {{ $percentage }}%;">
                    </div>
                </div>

                <p class="mt-3 text-sm text-gray-500">
                    {{ $completed }} of {{ $total }} tasks completed.
                </p>

            </div>

            <!-- Employee Next Due Task -->
            @if ($user->isEmployee())
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-8">

                    <h3 class="text-lg font-bold text-gray-800 mb-4">
                        Next Due Task
                    </h3>

                    @if ($stats['next_due'] ?? null)
                        <p class="font-semibold text-gray-900">
                            {{ $stats['next_due']->title }}
                        </p>

                        <p class="text-gray-600 mt-2">
                            Due Date:
                            {{ $stats['next_due']->due_date->format('Y-m-d') }}
                        </p>

                        <a
                            href="{{ route('tasks.show', $stats['next_due']) }}"
                            class="inline-block mt-4 text-indigo-600 font-semibold hover:underline">
                            View Task
                        </a>
                    @else
                        <p class="text-gray-500">
                            No upcoming tasks.
                        </p>
                    @endif

                </div>
            @endif

            <!-- Quick Actions -->
            <div class="flex flex-wrap gap-4">
                <a
                    href="{{ route('tasks.index') }}"
                    class="inline-flex items-center justify-center bg-indigo-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                    View Tasks
                </a>

                @if ($user->isAdmin() || $user->isManager())
                    <a
                        href="{{ route('tasks.create') }}"
                        class="inline-flex items-center justify-center bg-green-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-700 transition">
                        + Create Task
                    </a>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>

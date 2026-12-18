<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-xl font-bold">
                    Welcome, {{ $user->name }}!
                </h3>

                <p class="mt-2 text-gray-600">
                    Role: {{ ucfirst($user->role) }}
                </p>

                <p class="text-gray-600">
                    Department: {{ $user->department?->name ?? 'N/A' }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                @if ($user->isAdmin())
                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">Companies</p>
                        <p class="text-3xl font-bold">{{ $stats['companies'] }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">Departments</p>
                        <p class="text-3xl font-bold">{{ $stats['departments'] }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">Users</p>
                        <p class="text-3xl font-bold">{{ $stats['users'] }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">Tasks</p>
                        <p class="text-3xl font-bold">{{ $stats['tasks'] }}</p>
                    </div>

                @elseif ($user->isManager())
                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">Department Tasks</p>
                        <p class="text-3xl font-bold">{{ $stats['total'] }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">Pending</p>
                        <p class="text-3xl font-bold">{{ $stats['pending'] }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">In Progress</p>
                        <p class="text-3xl font-bold">{{ $stats['in_progress'] }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">Completed</p>
                        <p class="text-3xl font-bold">{{ $stats['completed'] }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">Overdue Tasks</p>
                        <p class="text-3xl font-bold text-red-600">
                            {{ $stats['overdue'] }}
                        </p>
                    </div>

                @else
                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">My Tasks</p>
                        <p class="text-3xl font-bold">{{ $stats['total'] }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">Pending</p>
                        <p class="text-3xl font-bold">{{ $stats['pending'] }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">In Progress</p>
                        <p class="text-3xl font-bold">{{ $stats['in_progress'] }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">Completed</p>
                        <p class="text-3xl font-bold">{{ $stats['completed'] }}</p>
                    </div>

                    <div class="bg-white p-6 rounded-lg shadow">
                        <p class="text-gray-500">Next Due Task</p>

                        @if ($stats['next_due'])
                            <p class="font-bold mt-2">
                                {{ $stats['next_due']->title }}
                            </p>
                            <p class="text-gray-600">
                                {{ $stats['next_due']->due_date->format('Y-m-d') }}
                            </p>
                        @else
                            <p class="mt-2 text-gray-500">
                                No upcoming tasks.
                            </p>
                        @endif
                    </div>
                @endif

            </div>

            <div class="mt-8">
                <a href="{{ route('tasks.index') }}"
                   class="inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
                    View Tasks
                </a>
            </div>

        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Departments Management
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg">

                <h3 class="text-xl font-bold mb-4">
                    Departments
                </h3>

                <p class="text-gray-600">
                    Welcome to the Departments Management page.
                </p>

                <p class="mt-4 text-green-600">
                    Only administrators can access this page.
                </p>

                <a href="{{ route('dashboard') }}"
                   class="inline-block mt-6 bg-indigo-600 text-white px-4 py-2 rounded">
                    Back to Dashboard
                </a>

            </div>
        </div>
    </div>
</x-app-layout>

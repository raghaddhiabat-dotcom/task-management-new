@php
    $currentUser = Auth::user();

    $unreadCount = $currentUser->unreadNotifications()->count();

    $recentNotifications = $currentUser->notifications()
        ->latest()
        ->take(5)
        ->get();
@endphp

<nav x-data="{ open: false, notificationsOpen: false }"
     class="bg-white border-b border-gray-100">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Logo and Navigation -->
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}"
                       class="font-bold text-xl text-indigo-600">
                        Task Management
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')"
                                :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('tasks.index')"
                                :active="request()->routeIs('tasks.*')">
                        Tasks
                    </x-nav-link>

                    @if ($currentUser->isAdmin())
                        <x-nav-link :href="route('companies.index')"
                                    :active="request()->routeIs('companies.*')">
                            Companies
                        </x-nav-link>

                        <x-nav-link :href="route('departments.index')"
                                    :active="request()->routeIs('departments.*')">
                            Departments
                        </x-nav-link>

                        <x-nav-link :href="route('users.index')"
                                    :active="request()->routeIs('users.*')">
                            Users
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Right Side -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">

                <!-- Notifications Dropdown -->
                <div class="relative"
                     @click.outside="notificationsOpen = false">

                    <button type="button"
                            @click="notificationsOpen = !notificationsOpen"
                            class="relative p-2 text-gray-600 hover:text-indigo-600 rounded-lg hover:bg-gray-100"
                            aria-label="Notifications">

                        <svg xmlns="http://www.w3.org/2000/svg"
                             class="h-6 w-6"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.8">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M15 17h5l-1.405-1.405A2 2 0 0118 14.172V11a6 6 0 00-12 0v3.172a2 2 0 01-.595 1.423L4 17h5m6 0a3 3 0 01-6 0m6 0H9"/>
                        </svg>

                        @if ($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 bg-red-600 text-white text-xs font-bold rounded-full min-w-5 h-5 px-1 flex items-center justify-center">
                                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <div x-show="notificationsOpen"
                         x-cloak
                         x-transition
                         class="absolute right-0 mt-3 w-80 sm:w-96 bg-white rounded-xl shadow-xl border border-gray-200 z-50 overflow-hidden">

                        <div class="px-4 py-3 border-b border-gray-100">
                            <h3 class="font-bold text-gray-800">
                                Notifications
                            </h3>

                            <p class="text-xs text-gray-500">
                                {{ $unreadCount }} unread notification(s)
                            </p>
                        </div>

                        <div class="max-h-80 overflow-y-auto">
                            @forelse ($recentNotifications as $notification)
                                <div class="px-4 py-3 border-b border-gray-100 {{ $notification->read_at ? 'bg-white' : 'bg-indigo-50' }}">

                                    <p class="text-sm font-semibold text-gray-800">
                                        {{ $notification->data['title'] ?? 'Notification' }}
                                    </p>

                                    <p class="text-sm text-gray-600 mt-1">
                                        {{ $notification->data['message'] ?? '' }}
                                    </p>

                                    <p class="text-xs text-gray-400 mt-2">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </p>

                                    @if (!empty($notification->data['task_id']))
                                        <a href="{{ route('notifications.open', $notification->id) }}"
                                           class="inline-block mt-2 text-sm font-semibold text-indigo-600 hover:underline">
                                            View Task
                                        </a>
                                    @endif
                                </div>
                            @empty
                                <p class="px-4 py-6 text-sm text-gray-500 text-center">
                                    No notifications yet.
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- User Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-gray-500 bg-white hover:text-gray-700">
                            <div class="text-left">
                                <div>{{ $currentUser->name }}</div>
                                <div class="text-xs">
                                    {{ ucfirst($currentUser->role) }}
                                    |
                                    {{ $currentUser->department?->name ?? 'No Department' }}
                                </div>
                            </div>

                            <div class="ms-2">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                          clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Menu Button -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = !open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100">

                    <svg class="h-6 w-6"
                         stroke="currentColor"
                         fill="none"
                         viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}"
                              class="inline-flex"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open}"
                              class="hidden"
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation -->
    <div :class="{'block': open, 'hidden': !open}"
         class="hidden sm:hidden">

        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('tasks.index')">
                Tasks
            </x-responsive-nav-link>

            @if ($currentUser->isAdmin())
                <x-responsive-nav-link :href="route('companies.index')">
                    Companies
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('departments.index')">
                    Departments
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('users.index')">
                    Users
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Mobile Notifications -->
        <div class="px-4 py-3 border-t border-gray-200">
            <h3 class="font-bold text-gray-800 mb-2">
                🔔 Notifications
                @if ($unreadCount > 0)
                    ({{ $unreadCount }} unread)
                @endif
            </h3>

            @forelse ($recentNotifications as $notification)
                <div class="py-2 border-b border-gray-100">
                    <p class="text-sm font-semibold">
                        {{ $notification->data['title'] ?? 'Notification' }}
                    </p>

                    <p class="text-sm text-gray-600">
                        {{ $notification->data['message'] ?? '' }}
                    </p>

                    @if (!empty($notification->data['task_id']))
                        <a href="{{ route('notifications.open', $notification->id) }}"
                           class="inline-block mt-2 text-sm font-semibold text-indigo-600 hover:underline">
                            View Task
                        </a>
                    @endif
                </div>
            @empty
                <p class="text-sm text-gray-500">
                    No notifications yet.
                </p>
            @endforelse
        </div>

        <!-- Mobile Profile -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">
                    {{ $currentUser->name }}
                </div>

                <div class="font-medium text-sm text-gray-500">
                    {{ $currentUser->email }}
                </div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right">
            الإشعارات
        </h2>
    </x-slot>

    <div class="py-8" dir="rtl">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">
                            جميع الإشعارات
                        </h3>
                        <p class="text-sm text-gray-500 mt-1">
                            الإشعارات غير المقروءة:
                            {{ auth()->user()->unreadNotifications()->count() }}
                        </p>
                    </div>

                    <form method="POST"
                          action="{{ route('notifications.mark-all-read') }}">
                        @csrf

                        <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                            تحديد الكل كمقروء
                        </button>
                    </form>
                </div>

                @forelse ($notifications as $notification)
                    <div class="border rounded-lg p-4 mb-3
                        {{ $notification->read_at ? 'bg-white' : 'bg-indigo-50 border-indigo-200' }}">

                        <div class="flex flex-wrap justify-between items-start gap-3">

                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-800">
                                    {{ $notification->data['title'] ?? 'إشعار جديد' }}
                                </h4>

                                <p class="text-gray-600 text-sm mt-2">
                                    {{ $notification->data['message'] ?? 'لديك إشعار جديد.' }}
                                </p>

                                <p class="text-xs text-gray-400 mt-2">
                                    {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>

                            <div class="flex flex-col items-start gap-2">
                                @if (!$notification->read_at)
                                    <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full">
                                        غير مقروء
                                    </span>
                                @endif

                                <a href="{{ route('notifications.open', $notification->id) }}"
                                   class="text-indigo-600 hover:underline text-sm font-medium">
                                    عرض المهمة
                                </a>
                            </div>

                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-gray-500">
                        لا توجد إشعارات حاليًا.
                    </div>
                @endforelse

                <div class="mt-6">
                    {{ $notifications->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

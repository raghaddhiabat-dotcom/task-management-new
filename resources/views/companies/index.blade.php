<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            إدارة الشركات
        </h2>
    </x-slot>

    <div class="py-8" dir="rtl">
        <div class="max-w-7xl mx-auto px-4">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-800 p-4 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg p-6">

                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-bold">قائمة الشركات</h3>

                    <a href="{{ route('companies.create') }}"
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                        + إضافة شركة
                    </a>
                </div>

                <form method="GET"
                      action="{{ route('companies.index') }}"
                      class="mb-6 flex gap-3">

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="ابحث عن شركة..."
                           class="border-gray-300 rounded w-full">

                    <button type="submit"
                            class="bg-gray-800 text-white px-5 py-2 rounded">
                        بحث
                    </button>
                </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="p-3">اسم الشركة</th>
                                <th class="p-3">البريد الإلكتروني</th>
                                <th class="p-3">الهاتف</th>
                                <th class="p-3">عدد الأقسام</th>
                                <th class="p-3">الإجراءات</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($companies as $company)
                                <tr class="border-b">
                                    <td class="p-3">{{ $company->name }}</td>
                                    <td class="p-3">{{ $company->email ?? '-' }}</td>
                                    <td class="p-3">{{ $company->phone ?? '-' }}</td>
                                    <td class="p-3">{{ $company->departments_count }}</td>

                                    <td class="p-3">
                                        <div class="flex gap-3">
                                            <a href="{{ route('companies.show', $company) }}"
                                               class="text-blue-600">
                                                عرض
                                            </a>

                                            <a href="{{ route('companies.edit', $company) }}"
                                               class="text-green-600">
                                                تعديل
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('companies.destroy', $company) }}"
                                                  onsubmit="return confirm('هل أنت متأكد من حذف الشركة؟')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-600">
                                                    حذف
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-6 text-center text-gray-500">
                                        لا توجد شركات لعرضها.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $companies->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

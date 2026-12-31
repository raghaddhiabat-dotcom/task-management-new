<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            إدارة الأقسام
        </h2>
    </x-slot>

    <div dir="rtl" style="padding: 30px 20px;">
        <div style="max-width: 1200px; margin: auto; background: white; padding: 25px; border-radius: 12px;">

            @if(session('success'))
                <div style="background: #dcfce7; color: #166534; padding: 12px; margin-bottom: 15px; border-radius: 8px;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div style="background: #fee2e2; color: #991b1b; padding: 12px; margin-bottom: 15px; border-radius: 8px;">
                    {{ session('error') }}
                </div>
            @endif

            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 20px; font-weight: bold;">قائمة الأقسام</h3>

                <a href="{{ route('departments.create') }}"
                   style="background: #2563eb; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none;">
                    + إضافة قسم
                </a>
            </div>

            <form method="GET" action="{{ route('departments.index') }}"
                  style="display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 25px;">

                <input type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="ابحث عن قسم..."
                       style="border: 1px solid #d1d5db; border-radius: 8px; flex: 1; min-width: 180px;">

                <select name="company_id"
                        style="border: 1px solid #d1d5db; border-radius: 8px; min-width: 180px;">
                    <option value="">جميع الشركات</option>

                    @foreach($companies as $company)
                        <option value="{{ $company->id }}"
                            @selected(request('company_id') == $company->id)>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit"
                        style="background: #374151; color: white; padding: 10px 20px; border-radius: 8px; cursor: pointer;">
                    بحث
                </button>
            </form>

            <div style="overflow-x: auto;">
                <table style="width: 100%; text-align: right; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f3f4f6;">
                            <th style="padding: 12px;">القسم</th>
                            <th style="padding: 12px;">الشركة</th>
                            <th style="padding: 12px;">الموظفون</th>
                            <th style="padding: 12px;">المهام</th>
                            <th style="padding: 12px;">الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($departments as $department)
                            <tr style="border-bottom: 1px solid #e5e7eb;">
                                <td style="padding: 12px;">{{ $department->name }}</td>
                                <td style="padding: 12px;">{{ $department->company?->name ?? '-' }}</td>
                                <td style="padding: 12px;">{{ $department->users_count }}</td>
                                <td style="padding: 12px;">{{ $department->tasks_count }}</td>

                                <td style="padding: 12px;">
                                    <div style="display: flex; gap: 12px; align-items: center;">
                                        <a href="{{ route('departments.show', $department) }}"
                                           style="color: #2563eb;">عرض</a>

                                        <a href="{{ route('departments.edit', $department) }}"
                                           style="color: #16a34a;">تعديل</a>

                                        <form method="POST"
                                              action="{{ route('departments.destroy', $department) }}"
                                              onsubmit="return confirm('هل أنت متأكد من حذف هذا القسم؟');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    style="color: #dc2626; cursor: pointer;">
                                                حذف
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="padding: 25px; text-align: center;">
                                    لا توجد أقسام لعرضها.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px;">
                {{ $departments->links() }}
            </div>

        </div>
    </div>
</x-app-layout>

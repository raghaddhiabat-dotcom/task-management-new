<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            تفاصيل القسم
        </h2>
    </x-slot>

    <div dir="rtl" style="padding: 30px 20px;">
        <div style="max-width: 850px; margin: auto; background: white; padding: 30px; border-radius: 12px;">

            <h3 style="font-size: 24px; font-weight: bold; margin-bottom: 25px;">
                {{ $department->name }}
            </h3>

            <div style="line-height: 2.5;">
                <p><strong>الشركة:</strong> {{ $department->company?->name ?? '-' }}</p>
                <p><strong>الوصف:</strong> {{ $department->description ?? '-' }}</p>
                <p><strong>عدد الموظفين:</strong> {{ $department->users_count }}</p>
                <p><strong>عدد المهام:</strong> {{ $department->tasks_count }}</p>
            </div>

            <div style="display: flex; gap: 15px; margin-top: 30px;">
                <a href="{{ route('departments.edit', $department) }}"
                   style="background: #16a34a; color: white; padding: 12px 24px; border-radius: 8px; text-decoration: none;">
                    تعديل القسم
                </a>

                <a href="{{ route('departments.index') }}"
                   style="background: #e5e7eb; color: #111827; padding: 12px 24px; border-radius: 8px; text-decoration: none;">
                    رجوع
                </a>
            </div>

        </div>
    </div>
</x-app-layout>

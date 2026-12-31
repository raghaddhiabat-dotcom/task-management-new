<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            تفاصيل الشركة
        </h2>
    </x-slot>

    <div class="py-8" dir="rtl">
        <div class="max-w-3xl mx-auto px-4">
            <div class="bg-white shadow rounded-lg p-6">

                <h3 class="text-2xl font-bold mb-6">
                    {{ $company->name }}
                </h3>

                <div class="space-y-4">
                    <p><strong>البريد الإلكتروني:</strong>
                        {{ $company->email ?? '-' }}
                    </p>

                    <p><strong>رقم الهاتف:</strong>
                        {{ $company->phone ?? '-' }}
                    </p>

                    <p><strong>العنوان:</strong>
                        {{ $company->address ?? '-' }}
                    </p>

                    <p><strong>عدد الأقسام:</strong>
                        {{ $company->departments_count }}
                    </p>
                </div>

                <div class="flex gap-3 mt-8">
                    <a href="{{ route('companies.edit', $company) }}"
                       class="bg-green-600 text-white px-5 py-2 rounded">
                        تعديل الشركة
                    </a>

                    <a href="{{ route('companies.index') }}"
                       class="bg-gray-200 px-5 py-2 rounded">
                        رجوع
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>

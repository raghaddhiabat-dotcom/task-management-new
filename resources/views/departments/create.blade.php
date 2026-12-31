<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            إضافة قسم جديد
        </h2>
    </x-slot>

    <div dir="rtl" style="padding: 30px 20px;">
        <div style="max-width: 850px; margin: auto; background: white; padding: 30px; border-radius: 12px;">

            <form method="POST" action="{{ route('departments.store') }}">
                @csrf

                <div style="margin-bottom: 20px;">
                    <label for="company_id">الشركة *</label>

                    <select id="company_id" name="company_id" required
                            style="display: block; width: 100%; border: 1px solid #d1d5db; border-radius: 8px;">
                        <option value="">اختاري الشركة</option>

                        @foreach($companies as $company)
                            <option value="{{ $company->id }}"
                                @selected(old('company_id') == $company->id)>
                                {{ $company->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('company_id')
                        <p style="color: #dc2626;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="name">اسم القسم *</label>

                    <input id="name" type="text" name="name"
                           value="{{ old('name') }}" required
                           style="display: block; width: 100%; border: 1px solid #d1d5db; border-radius: 8px;">

                    @error('name')
                        <p style="color: #dc2626;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 25px;">
                    <label for="description">وصف القسم</label>

                    <textarea id="description" name="description" rows="4"
                              style="display: block; width: 100%; border: 1px solid #d1d5db; border-radius: 8px;">{{ old('description') }}</textarea>

                    @error('description')
                        <p style="color: #dc2626;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="display: flex; gap: 15px;">
                    <button type="submit"
                            style="background: #16a34a; color: white; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: bold;">
                        حفظ القسم
                    </button>

                    <a href="{{ route('departments.index') }}"
                       style="background: #e5e7eb; color: #111827; padding: 12px 24px; border-radius: 8px; text-decoration: none;">
                        إلغاء
                    </a>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>

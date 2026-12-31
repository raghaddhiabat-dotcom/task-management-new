<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            تعديل الشركة
        </h2>
    </x-slot>

    <div dir="rtl" style="padding: 30px 20px;">
        <div style="max-width: 850px; margin: auto; background: white; padding: 30px; border-radius: 12px;">

            <form method="POST" action="{{ route('companies.update', $company) }}">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 20px;">
                    <label for="name">اسم الشركة *</label>
                    <input id="name" type="text" name="name"
                           value="{{ old('name', $company->name) }}"
                           required
                           class="w-full rounded border-gray-300">
                    @error('name')
                        <p style="color: red;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="email">البريد الإلكتروني</label>
                    <input id="email" type="email" name="email"
                           value="{{ old('email', $company->email) }}"
                           class="w-full rounded border-gray-300">
                    @error('email')
                        <p style="color: red;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="phone">رقم الهاتف</label>
                    <input id="phone" type="text" name="phone"
                           value="{{ old('phone', $company->phone) }}"
                           class="w-full rounded border-gray-300">
                    @error('phone')
                        <p style="color: red;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="margin-bottom: 25px;">
                    <label for="address">العنوان</label>
                    <textarea id="address" name="address"
                              class="w-full rounded border-gray-300">{{ old('address', $company->address) }}</textarea>
                    @error('address')
                        <p style="color: red;">{{ $message }}</p>
                    @enderror
                </div>

                <div style="display: flex; gap: 15px; align-items: center;">

                    <button type="submit"
                            style="background-color: #16a34a; color: white; padding: 12px 24px; border-radius: 8px; font-weight: bold; cursor: pointer;">
                        حفظ التعديلات
                    </button>

                    <a href="{{ route('companies.index') }}"
                       style="background-color: #e5e7eb; color: #111827; padding: 12px 24px; border-radius: 8px;">
                        إلغاء
                    </a>

                </div>
            </form>

        </div>
    </div>
</x-app-layout>

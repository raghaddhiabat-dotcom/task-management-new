<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">إضافة مستخدم جديد</h2>
    </x-slot>

    <div dir="rtl" style="max-width:750px; margin:35px auto; background:white; padding:30px; border-radius:12px;">

        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            <div style="margin-bottom:18px;">
                <label>اسم المستخدم</label>
                <input type="text" name="name" value="{{ old('name') }}"
                       required style="width:100%; border-radius:8px;">
                @error('name') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>البريد الإلكتروني</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       required style="width:100%; border-radius:8px;">
                @error('email') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>رقم الهاتف (اختياري)</label>
                <input type="text" name="phone" value="{{ old('phone') }}"
                       style="width:100%; border-radius:8px;">
                @error('phone') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>الدور</label>
                <select name="role" required style="width:100%; border-radius:8px;">
                    <option value="employee" @selected(old('role') === 'employee')>Employee</option>
                    <option value="manager" @selected(old('role') === 'manager')>Manager</option>
                    <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                </select>
                @error('role') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>القسم</label>
                <select name="department_id" style="width:100%; border-radius:8px;">
                    <option value="">بدون قسم</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}"
                            @selected(old('department_id') == $department->id)>
                            {{ $department->name }} - {{ $department->company?->name }}
                        </option>
                    @endforeach
                </select>
                @error('department_id') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>حالة الحساب</label>
                <select name="is_active" style="width:100%; border-radius:8px;">
                    <option value="1" @selected(old('is_active', '1') == '1')>نشط</option>
                    <option value="0" @selected(old('is_active') == '0')>معطل</option>
                </select>
                @error('is_active') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>كلمة المرور</label>
                <input type="password" name="password" required
                       minlength="8" style="width:100%; border-radius:8px;">
                @error('password') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:22px;">
                <label>تأكيد كلمة المرور</label>
                <input type="password" name="password_confirmation" required
                       minlength="8" style="width:100%; border-radius:8px;">
            </div>

            <button type="submit"
                    style="background:#15803d; color:white; padding:12px 24px; border-radius:8px;">
                حفظ المستخدم
            </button>

            <a href="{{ route('users.index') }}"
               style="margin-right:12px; color:#555;">
                إلغاء
            </a>
        </form>
    </div>
</x-app-layout>

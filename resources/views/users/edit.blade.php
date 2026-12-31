<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">تعديل المستخدم</h2>
    </x-slot>

    <div dir="rtl" style="max-width:750px; margin:35px auto;">

        @if(session('success'))
            <div style="background:#dcfce7; padding:12px; margin-bottom:15px; border-radius:8px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="background:white; padding:30px; border-radius:12px; margin-bottom:25px;">
            <h3 style="font-size:20px; font-weight:bold; margin-bottom:20px;">
                تعديل بيانات {{ $user->name }}
            </h3>

            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')

                <div style="margin-bottom:18px;">
                    <label>الاسم</label>
                    <input type="text" name="name" required
                           value="{{ old('name', $user->name) }}"
                           style="width:100%; border-radius:8px;">
                    @error('name') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label>البريد الإلكتروني</label>
                    <input type="email" name="email" required
                           value="{{ old('email', $user->email) }}"
                           style="width:100%; border-radius:8px;">
                    @error('email') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label>رقم الهاتف</label>
                    <input type="text" name="phone"
                           value="{{ old('phone', $user->phone) }}"
                           style="width:100%; border-radius:8px;">
                    @error('phone') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label>الدور</label>
                    <select name="role" style="width:100%; border-radius:8px;">
                        @foreach(['admin' => 'Admin', 'manager' => 'Manager', 'employee' => 'Employee'] as $value => $label)
                            <option value="{{ $value }}"
                                @selected(old('role', $user->role) === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                    @error('role') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:18px;">
                    <label>القسم</label>
                    <select name="department_id" style="width:100%; border-radius:8px;">
                        <option value="">بدون قسم</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"
                                @selected(old('department_id', $user->department_id) == $department->id)>
                                {{ $department->name }} - {{ $department->company?->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <div style="margin-bottom:22px;">
                    <label>حالة الحساب</label>
                    <select name="is_active" style="width:100%; border-radius:8px;">
                        <option value="1"
                            @selected(old('is_active', (int)$user->is_active) == 1)>
                            نشط
                        </option>
                        <option value="0"
                            @selected(old('is_active', (int)$user->is_active) == 0)>
                            معطل
                        </option>
                    </select>
                    @error('is_active') <p style="color:red;">{{ $message }}</p> @enderror
                    @error('role') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        style="background:#15803d; color:white; padding:12px 24px; border-radius:8px;">
                    حفظ التعديلات
                </button>

                <a href="{{ route('users.index') }}"
                   style="margin-right:12px; color:#555;">
                    رجوع
                </a>
            </form>
        </div>

        <div style="background:white; padding:30px; border-radius:12px;">
            <h3 style="font-size:20px; font-weight:bold; margin-bottom:20px;">
                إعادة تعيين كلمة المرور
            </h3>

            <form method="POST" action="{{ route('users.reset-password', $user) }}">
                @csrf
                @method('PATCH')

                <div style="margin-bottom:18px;">
                    <label>كلمة المرور الجديدة</label>
                    <input type="password" name="password" required
                           minlength="8" autocomplete="new-password"
                           style="width:100%; border-radius:8px;">
                </div>

                <div style="margin-bottom:18px;">
                    <label>تأكيد كلمة المرور الجديدة</label>
                    <input type="password" name="password_confirmation" required
                           minlength="8" autocomplete="new-password"
                           style="width:100%; border-radius:8px;">
                    @error('password') <p style="color:red;">{{ $message }}</p> @enderror
                </div>

                <button type="submit"
                        style="background:#b45309; color:white; padding:12px 24px; border-radius:8px;">
                    تحديث كلمة المرور
                </button>
            </form>
        </div>

    </div>
</x-app-layout>

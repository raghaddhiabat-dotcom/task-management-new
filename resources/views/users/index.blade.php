<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            إدارة المستخدمين
        </h2>
    </x-slot>

    <div dir="rtl" style="padding: 30px; max-width: 1200px; margin: auto;">

        @if(session('success'))
            <div style="background:#dcfce7; padding:12px; margin-bottom:15px; border-radius:8px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background:#fee2e2; padding:12px; margin-bottom:15px; border-radius:8px;">
                {{ session('error') }}
            </div>
        @endif

        <div style="margin-bottom:20px;">
            <a href="{{ route('users.create') }}"
               style="background:#15803d; color:white; padding:10px 18px; border-radius:8px; display:inline-block;">
                + إضافة مستخدم
            </a>
        </div>

        <form method="GET" action="{{ route('users.index') }}"
              style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;">

            <input type="text" name="search"
                   value="{{ request('search') }}"
                   placeholder="ابحث بالاسم أو البريد"
                   style="border:1px solid #ccc; border-radius:8px; padding:9px;">

            <select name="role" style="border-radius:8px; border:1px solid #ccc;">
                <option value="">جميع الأدوار</option>
                <option value="admin" @selected(request('role') === 'admin')>Admin</option>
                <option value="manager" @selected(request('role') === 'manager')>Manager</option>
                <option value="employee" @selected(request('role') === 'employee')>Employee</option>
            </select>

            <select name="department_id" style="border-radius:8px; border:1px solid #ccc;">
                <option value="">جميع الأقسام</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}"
                        @selected(request('department_id') == $department->id)>
                        {{ $department->name }}
                        - {{ $department->company?->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    style="background:#2563eb; color:white; padding:9px 18px; border-radius:8px;">
                بحث
            </button>

            <a href="{{ route('users.index') }}"
               style="padding:9px 18px; background:#e5e7eb; border-radius:8px;">
                إعادة تعيين الفلاتر
            </a>
        </form>

        <div style="overflow-x:auto; background:white; border-radius:10px; padding:15px;">
            <table style="width:100%; border-collapse:collapse; text-align:right;">
                <thead>
                    <tr style="background:#f3f4f6;">
                        <th style="padding:12px;">الاسم</th>
                        <th style="padding:12px;">البريد الإلكتروني</th>
                        <th style="padding:12px;">الدور</th>
                        <th style="padding:12px;">القسم</th>
                        <th style="padding:12px;">الحالة</th>
                        <th style="padding:12px;">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $user)
                        <tr style="border-bottom:1px solid #e5e7eb;">
                            <td style="padding:12px;">{{ $user->name }}</td>
                            <td style="padding:12px;">{{ $user->email }}</td>
                            <td style="padding:12px;">{{ ucfirst($user->role) }}</td>
                            <td style="padding:12px;">
                                {{ $user->department?->name ?? 'بدون قسم' }}
                            </td>
                            <td style="padding:12px;">
                                @if($user->is_active)
                                    <span style="color:green;">نشط</span>
                                @else
                                    <span style="color:red;">معطل</span>
                                @endif
                            </td>
                            <td style="padding:12px;">
                                <a href="{{ route('users.show', $user) }}"
                                   style="color:#2563eb; margin-left:8px;">
                                    عرض
                                </a>

                                <a href="{{ route('users.edit', $user) }}"
                                   style="color:#d97706; margin-left:8px;">
                                    تعديل
                                </a>

                                @can('delete', $user)
                                    <form action="{{ route('users.destroy', $user) }}"
                                          method="POST"
                                          style="display:inline;"
                                          onsubmit="return confirm('هل أنت متأكد من حذف المستخدم؟')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" style="color:#dc2626;">
                                            حذف
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding:20px; text-align:center;">
                                لا يوجد مستخدمون مطابقون للبحث.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $users->links() }}
        </div>

    </div>
</x-app-layout>

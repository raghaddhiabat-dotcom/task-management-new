<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">إدارة المهام</h2>
    </x-slot>

    <div dir="rtl" style="max-width:1250px; margin:30px auto; padding:0 15px;">

        @if(session('success'))
            <div style="background:#dcfce7; padding:14px; margin-bottom:18px; border-radius:8px;">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="background:#fee2e2; padding:14px; margin-bottom:18px; border-radius:8px;">
                {{ session('error') }}
            </div>
        @endif

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
            <h3 style="font-size:22px; font-weight:bold;">قائمة المهام</h3>

            @can('create', App\Models\Task::class)
                <a href="{{ route('tasks.create') }}"
                   style="background:#15803d; color:white; padding:11px 20px; border-radius:8px;">
                    + إضافة مهمة
                </a>
            @endcan
        </div>

        <form method="GET" action="{{ route('tasks.index') }}"
              style="background:white; padding:20px; border-radius:12px; margin-bottom:20px; display:flex; flex-wrap:wrap; gap:12px;">

            <input type="text" name="search"
                   value="{{ request('search') }}"
                   placeholder="ابحث عن مهمة..."
                   style="border:1px solid #ccc; border-radius:8px; padding:10px; min-width:180px;">

            <select name="status" style="border:1px solid #ccc; border-radius:8px;">
                <option value="">جميع الحالات</option>
                @foreach(['pending' => 'قيد الانتظار', 'in_progress' => 'قيد التنفيذ', 'completed' => 'مكتملة', 'cancelled' => 'ملغاة'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <select name="priority" style="border:1px solid #ccc; border-radius:8px;">
                <option value="">جميع الأولويات</option>
                @foreach(['low' => 'منخفضة', 'medium' => 'متوسطة', 'high' => 'عالية'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('priority') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <select name="department_id" style="border:1px solid #ccc; border-radius:8px;">
                <option value="">جميع الأقسام</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}"
                        @selected(request('department_id') == $department->id)>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>

            @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                <select name="assigned_to" style="border:1px solid #ccc; border-radius:8px;">
                    <option value="">جميع الموظفين</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            @selected(request('assigned_to') == $user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            @endif

            <select name="sort" style="border:1px solid #ccc; border-radius:8px;">
                <option value="">الأحدث أولاً</option>
                <option value="due_date" @selected(request('sort') === 'due_date')>
                    تاريخ التسليم
                </option>
                <option value="priority" @selected(request('sort') === 'priority')>
                    الأولوية
                </option>
            </select>

            <button type="submit"
                    style="background:#2563eb; color:white; padding:10px 20px; border-radius:8px;">
                بحث
            </button>

            <a href="{{ route('tasks.index') }}"
               style="background:#e5e7eb; padding:10px 20px; border-radius:8px;">
                مسح الفلاتر
            </a>
        </form>

        <div style="background:white; padding:15px; border-radius:12px; overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:right;">
                <thead>
                    <tr style="background:#f3f4f6;">
                        <th style="padding:12px;">المهمة</th>
                        <th style="padding:12px;">القسم</th>
                        <th style="padding:12px;">المسؤول</th>
                        <th style="padding:12px;">الأولوية</th>
                        <th style="padding:12px;">الحالة</th>
                        <th style="padding:12px;">التسليم</th>
                        <th style="padding:12px;">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tasks as $task)
                        <tr style="border-bottom:1px solid #e5e7eb;
                            {{ $task->due_date && $task->due_date->isPast() && !in_array($task->status, ['completed', 'cancelled']) ? 'background:#fff1f2;' : '' }}">

                            <td style="padding:12px;">{{ $task->title }}</td>

                            <td style="padding:12px;">
                                {{ $task->department?->name ?? '-' }}
                            </td>

                            <td style="padding:12px;">
                                {{ $task->assignee?->name ?? 'غير معيّن' }}
                            </td>

                            <td style="padding:12px;">
                                @if($task->priority === 'high')
                                    <span style="color:#dc2626;">عالية</span>
                                @elseif($task->priority === 'medium')
                                    <span style="color:#d97706;">متوسطة</span>
                                @else
                                    <span style="color:#15803d;">منخفضة</span>
                                @endif
                            </td>

                            <td style="padding:12px;">
                                @switch($task->status)
                                    @case('pending') قيد الانتظار @break
                                    @case('in_progress') قيد التنفيذ @break
                                    @case('completed') مكتملة @break
                                    @case('cancelled') ملغاة @break
                                    @default {{ $task->status }}
                                @endswitch
                            </td>

                            <td style="padding:12px;">
                                {{ $task->due_date?->format('Y-m-d') ?? '-' }}
                            </td>

                            <td style="padding:12px; white-space:nowrap;">
                                <a href="{{ route('tasks.show', $task) }}"
                                   style="color:#2563eb; margin-left:10px;">
                                    عرض
                                </a>

                                @can('update', $task)
                                    <a href="{{ route('tasks.edit', $task) }}"
                                       style="color:#d97706; margin-left:10px;">
                                        تعديل
                                    </a>
                                @endcan

                                @can('delete', $task)
                                    <form method="POST"
                                          action="{{ route('tasks.destroy', $task) }}"
                                          style="display:inline;"
                                          onsubmit="return confirm('هل تريد نقل المهمة إلى سلة المحذوفات؟')">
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
                            <td colspan="7" style="text-align:center; padding:25px;">
                                لا توجد مهام مطابقة للفلاتر.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:20px;">
            {{ $tasks->links() }}
        </div>
    </div>
</x-app-layout>

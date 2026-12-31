<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">تعديل المهمة</h2>
    </x-slot>

    <div dir="rtl" style="max-width:750px; margin:35px auto; background:white; padding:30px; border-radius:12px;">

        <h3 style="font-size:20px; font-weight:bold; margin-bottom:22px;">
            تعديل: {{ $task->title }}
        </h3>

        <form method="POST" action="{{ route('tasks.update', $task) }}">
            @csrf
            @method('PUT')

            <div style="margin-bottom:18px;">
                <label>عنوان المهمة</label>
                <input type="text" name="title" required
                       value="{{ old('title', $task->title) }}"
                       style="width:100%; border-radius:8px;">
                @error('title') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>وصف المهمة</label>
                <textarea name="description" rows="4"
                          style="width:100%; border-radius:8px;">{{ old('description', $task->description) }}</textarea>
                @error('description') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>القسم</label>
                <select disabled style="width:100%; border-radius:8px;">
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}">
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
                <p style="font-size:12px; color:#666;">
                    لا يمكن تغيير قسم المهمة من هذه الصفحة.
                </p>
            </div>

            <div style="margin-bottom:18px;">
                <label>الموظف المسؤول</label>
                <select name="assigned_to" style="width:100%; border-radius:8px;">
                    <option value="">بدون تعيين</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            @selected(old('assigned_to', $task->assigned_to) == $user->id)>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('assigned_to') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>الحالة</label>
                <select name="status" style="width:100%; border-radius:8px;">
                    @foreach([
                        'pending' => 'قيد الانتظار',
                        'in_progress' => 'قيد التنفيذ',
                        'completed' => 'مكتملة',
                        'cancelled' => 'ملغاة'
                    ] as $value => $label)
                        <option value="{{ $value }}"
                            @selected(old('status', $task->status) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('status') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>الأولوية</label>
                <select name="priority" style="width:100%; border-radius:8px;">
                    @foreach([
                        'low' => 'منخفضة',
                        'medium' => 'متوسطة',
                        'high' => 'عالية'
                    ] as $value => $label)
                        <option value="{{ $value }}"
                            @selected(old('priority', $task->priority) === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('priority') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:22px;">
                <label>تاريخ التسليم</label>
                <input type="date" name="due_date"
                       value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"
                       style="width:100%; border-radius:8px;">
                @error('due_date') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                    style="background:#15803d; color:white; padding:12px 24px; border-radius:8px;">
                حفظ التعديلات
            </button>

            <a href="{{ route('tasks.index') }}"
               style="margin-right:12px; color:#555;">
                إلغاء
            </a>
        </form>
    </div>
</x-app-layout>

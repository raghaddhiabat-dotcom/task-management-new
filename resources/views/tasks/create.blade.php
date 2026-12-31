<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">إنشاء مهمة جديدة</h2>
    </x-slot>

    <div dir="rtl" style="max-width:750px; margin:35px auto; background:white; padding:30px; border-radius:12px;">

        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf

            <div style="margin-bottom:18px;">
                <label>عنوان المهمة</label>
                <input type="text" name="title" required
                       value="{{ old('title') }}"
                       style="width:100%; border-radius:8px;">
                @error('title') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>وصف المهمة</label>
                <textarea name="description" rows="4"
                          style="width:100%; border-radius:8px;">{{ old('description') }}</textarea>
                @error('description') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>القسم</label>
                <select name="department_id" required
                        style="width:100%; border-radius:8px;">
                    <option value="">اختاري القسم</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}"
                            @selected(old('department_id') == $department->id)>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
                @error('department_id') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>الموظف المسؤول</label>
                <select name="assigned_to" style="width:100%; border-radius:8px;">
                    <option value="">بدون تعيين</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            @selected(old('assigned_to') == $user->id)>
                            {{ $user->name }} - {{ $user->department?->name }}
                        </option>
                    @endforeach
                </select>
                @error('assigned_to') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>الحالة</label>
                <select name="status" style="width:100%; border-radius:8px;">
                    <option value="pending" @selected(old('status') === 'pending')>Pending</option>
                    <option value="in_progress" @selected(old('status') === 'in_progress')>In Progress</option>
                    <option value="completed" @selected(old('status') === 'completed')>Completed</option>
                </select>
                @error('status') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:18px;">
                <label>الأولوية</label>
                <select name="priority" style="width:100%; border-radius:8px;">
                    <option value="low" @selected(old('priority') === 'low')>Low</option>
                    <option value="medium" @selected(old('priority', 'medium') === 'medium')>Medium</option>
                    <option value="high" @selected(old('priority') === 'high')>High</option>
                </select>
                @error('priority') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <div style="margin-bottom:22px;">
                <label>تاريخ التسليم</label>
                <input type="date" name="due_date"
                       value="{{ old('due_date') }}"
                       min="{{ now()->toDateString() }}"
                       style="width:100%; border-radius:8px;">
                @error('due_date') <p style="color:red;">{{ $message }}</p> @enderror
            </div>

            <button type="submit"
                    style="background:#15803d; color:white; padding:12px 24px; border-radius:8px;">
                حفظ المهمة
            </button>

            <a href="{{ route('tasks.index') }}"
               style="margin-right:12px; color:#555;">
                إلغاء
            </a>
        </form>
    </div>
</x-app-layout>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">سلة محذوفات المهام</h2>
    </x-slot>

    <div dir="rtl" style="max-width:1150px; margin:30px auto; padding:0 15px;">

        @if(session('success'))
            <div style="background:#dcfce7; padding:14px; margin-bottom:20px; border-radius:8px;">
                {{ session('success') }}
            </div>
        @endif

        <div style="margin-bottom:20px;">
            <a href="{{ route('tasks.index') }}"
               style="background:#e5e7eb; padding:10px 18px; border-radius:8px; display:inline-block;">
                الرجوع إلى المهام
            </a>
        </div>

        <div style="background:white; padding:20px; border-radius:12px; overflow-x:auto;">

            <table style="width:100%; border-collapse:collapse; text-align:right;">
                <thead>
                    <tr style="background:#f3f4f6;">
                        <th style="padding:12px;">المهمة</th>
                        <th style="padding:12px;">القسم</th>
                        <th style="padding:12px;">المسؤول</th>
                        <th style="padding:12px;">تاريخ الحذف</th>
                        <th style="padding:12px;">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tasks as $task)
                        <tr style="border-bottom:1px solid #e5e7eb;">
                            <td style="padding:12px;">{{ $task->title }}</td>

                            <td style="padding:12px;">
                                {{ $task->department?->name ?? '-' }}
                            </td>

                            <td style="padding:12px;">
                                {{ $task->assignee?->name ?? 'غير معيّن' }}
                            </td>

                            <td style="padding:12px;">
                                {{ $task->deleted_at?->format('Y-m-d H:i') }}
                            </td>

                            <td style="padding:12px; white-space:nowrap;">

                                @can('restore', $task)
                                    <form method="POST"
                                          action="{{ route('tasks.restore', $task->id) }}"
                                          style="display:inline;">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                style="color:#15803d; margin-left:15px;">
                                            استرجاع
                                        </button>
                                    </form>
                                @endcan

                                @can('forceDelete', $task)
                                    <form method="POST"
                                          action="{{ route('tasks.force-delete', $task->id) }}"
                                          style="display:inline;"
                                          onsubmit="return confirm('تحذير: سيتم حذف المهمة نهائيًا. هل أنت متأكد؟')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" style="color:#dc2626;">
                                            حذف نهائي
                                        </button>
                                    </form>
                                @endcan

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding:25px; text-align:center;">
                                سلة المحذوفات فارغة.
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

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">تفاصيل المستخدم</h2>
    </x-slot>

    <div dir="rtl" style="max-width:800px; margin:35px auto; background:white; padding:30px; border-radius:12px;">

        <h3 style="font-size:24px; font-weight:bold; margin-bottom:25px;">
            {{ $user->name }}
        </h3>

        <div style="line-height:3;">
            <p><strong>البريد الإلكتروني:</strong> {{ $user->email }}</p>

            <p><strong>رقم الهاتف:</strong> {{ $user->phone ?: 'غير متوفر' }}</p>

            <p><strong>الدور:</strong> {{ ucfirst($user->role) }}</p>

            <p><strong>الشركة:</strong>
                {{ $user->department?->company?->name ?? 'غير محددة' }}
            </p>

            <p><strong>القسم:</strong>
                {{ $user->department?->name ?? 'بدون قسم' }}
            </p>

            <p><strong>حالة الحساب:</strong>
                @if($user->is_active)
                    <span style="color:green;">نشط</span>
                @else
                    <span style="color:red;">معطل</span>
                @endif
            </p>
        </div>

        <div style="margin-top:25px;">
            <a href="{{ route('users.edit', $user) }}"
               style="background:#d97706; color:white; padding:11px 20px; border-radius:8px;">
                تعديل المستخدم
            </a>

            <a href="{{ route('users.index') }}"
               style="background:#e5e7eb; padding:11px 20px; border-radius:8px; margin-right:10px;">
                رجوع للقائمة
            </a>
        </div>

    </div>
</x-app-layout>

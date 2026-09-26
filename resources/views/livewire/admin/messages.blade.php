@php
    $statusLabels = ['new' => ['جديدة', 'a-badge-red'], 'read' => ['مقروءة', 'a-badge-gray'], 'replied' => ['تم الرد', 'a-badge-green']];
    $tz = settings()->get('timezone', 'Asia/Riyadh');
@endphp

<div>
    <x-admin.page-header title="رسائل التواصل" description="الطلبات المرسلة من نموذج «أرسل تفاصيل مشروعك»." />

    <div class="mb-4 flex flex-wrap gap-2">
        @foreach (['' => 'الكل', 'new' => 'جديدة', 'read' => 'مقروءة', 'replied' => 'تم الرد'] as $value => $label)
            <button type="button" wire:click="$set('status', '{{ $value }}')"
                    @class(['a-btn min-h-9', 'a-btn-primary' => $status === $value, 'a-btn-secondary' => $status !== $value])>
                {{ $label }}
                <span class="rounded-full bg-black/10 px-1.5 text-xs">{{ $value === '' ? $counts->sum() : ($counts[$value] ?? 0) }}</span>
            </button>
        @endforeach
    </div>

    <x-admin.card :padded="false">
        <x-admin.list-toolbar :status-filter="false" placeholder="ابحث بالاسم أو الجوال أو البريد أو نص الرسالة…" />

        @if ($messages->isEmpty())
            <x-admin.empty title="لا توجد رسائل" :text="$search || $status ? 'لا نتائج مطابقة.' : 'ستظهر هنا رسائل العملاء.'" />
        @else
            <div class="relative overflow-x-auto">
                <table class="a-table">
                    <thead><tr><th>المرسل</th><th class="hidden lg:table-cell">الخدمة</th><th class="hidden md:table-cell">الرسالة</th><th>الحالة</th><th>التاريخ</th><th class="w-24"><span class="sr-only">إجراءات</span></th></tr></thead>
                    <tbody>
                        @foreach ($messages as $message)
                            <tr wire:key="msg-{{ $message->id }}" @class(['font-semibold' => $message->status === 'new'])>
                                <td>
                                    <button type="button" wire:click="view({{ $message->id }})" class="text-start">
                                        <span class="block text-ink hover:text-brand-700 dark:text-white">{{ $message->name }}</span>
                                        <span class="block text-xs font-normal text-slate-500" dir="ltr">{{ $message->phone }}</span>
                                    </button>
                                </td>
                                <td class="hidden text-sm lg:table-cell">{{ $serviceNames[$message->service] ?? $message->service }}</td>
                                <td class="hidden max-w-xs md:table-cell"><span class="line-clamp-1 text-sm font-normal">{{ $message->message }}</span></td>
                                <td><span class="a-badge {{ $statusLabels[$message->status][1] }}">{{ $statusLabels[$message->status][0] }}</span></td>
                                <td class="text-xs font-normal whitespace-nowrap text-slate-500">{{ $message->created_at->timezone($tz)->format('Y-m-d H:i') }}</td>
                                <td>
                                    <div class="flex justify-end gap-1">
                                        <button type="button" class="a-icon-btn" wire:click="view({{ $message->id }})" aria-label="عرض"><x-icon name="eye" /></button>
                                        <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="delete({{ $message->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" aria-label="حذف"><x-icon name="trash" /></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-100 px-5 py-3 dark:border-white/10">{{ $messages->links() }}</div>
        @endif
    </x-admin.card>

    <x-admin.modal wire:model="showMessage" title="تفاصيل الرسالة" size="max-w-2xl">
        @if ($viewing)
            <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
                <div><dt class="text-xs text-slate-500">الاسم</dt><dd class="font-semibold text-ink dark:text-white">{{ $viewing->name }}</dd></div>
                <div><dt class="text-xs text-slate-500">الجوال</dt><dd><a href="tel:{{ preg_replace('/[^\d+]/', '', $viewing->phone) }}" class="font-semibold text-brand-700 dark:text-brand-300" dir="ltr">{{ $viewing->phone }}</a></dd></div>
                <div><dt class="text-xs text-slate-500">البريد الإلكتروني</dt><dd>@if ($viewing->email)<a href="mailto:{{ $viewing->email }}" class="font-semibold text-brand-700 dark:text-brand-300" dir="ltr">{{ $viewing->email }}</a>@else — @endif</dd></div>
                <div><dt class="text-xs text-slate-500">الخدمة</dt><dd>{{ $serviceNames[$viewing->service] ?? $viewing->service }}</dd></div>
                <div><dt class="text-xs text-slate-500">تاريخ الإرسال</dt><dd dir="ltr" class="text-end sm:text-start">{{ $viewing->created_at->timezone($tz)->format('Y-m-d H:i') }}</dd></div>
                <div><dt class="text-xs text-slate-500">لغة الموقع</dt><dd>{{ $viewing->locale === 'en' ? 'الإنجليزية' : 'العربية' }}</dd></div>
            </dl>
            <div class="mt-5 rounded-xl bg-slate-50 p-4 text-sm leading-7 whitespace-pre-line text-ink dark:bg-white/5 dark:text-slate-200">{{ $viewing->message }}</div>
        @endif
        <x-slot:footer>
            @if ($viewing)
                <button type="button" class="a-btn a-btn-ghost me-auto text-red-600" wire:click="delete({{ $viewing->id }})" wire:confirm="{{ __('admin.confirm_delete') }}"><x-icon name="trash" />حذف</button>
                <button type="button" class="a-btn a-btn-secondary" wire:click="markUnread({{ $viewing->id }})">تعليم كغير مقروءة</button>
                <a href="{{ $viewing->whatsappUrl() }}" target="_blank" rel="noopener" class="a-btn a-btn-secondary"><x-icon name="whatsapp" />رد عبر واتساب</a>
                @if ($viewing->email)
                    <a href="mailto:{{ $viewing->email }}" class="a-btn a-btn-secondary"><x-icon name="reply" />رد بالإيميل</a>
                @endif
                @if ($viewing->status !== 'replied')
                    <button type="button" class="a-btn a-btn-primary" wire:click="markReplied({{ $viewing->id }})"><x-icon name="check" />تم الرد</button>
                @endif
            @endif
        </x-slot:footer>
    </x-admin.modal>
</div>

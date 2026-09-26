<div>
    <x-admin.page-header title="المستخدمون" description="المدير يدير كل شيء. المحرر يدير المحتوى والرسائل فقط (بدون الإعدادات والمستخدمين).">
        <button type="button" class="a-btn a-btn-primary" wire:click="create"><x-icon name="plus" />مستخدم جديد</button>
    </x-admin.page-header>

    <x-admin.card :padded="false">
        <div class="relative overflow-x-auto">
            <table class="a-table">
                <thead><tr><th>المستخدم</th><th>الصلاحية</th><th>الحالة</th><th class="hidden md:table-cell">آخر دخول</th><th class="w-24"><span class="sr-only">إجراءات</span></th></tr></thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr wire:key="user-{{ $user->id }}">
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="grid size-9 shrink-0 place-items-center rounded-full bg-brand-600 text-sm font-bold text-white">{{ mb_substr($user->name, 0, 1) }}</span>
                                    <span class="min-w-0">
                                        <span class="block font-semibold text-ink dark:text-white">{{ $user->name }} @if ($user->is(auth()->user()))<span class="text-xs font-normal text-slate-500">(أنت)</span>@endif</span>
                                        <span class="block truncate text-xs text-slate-500" dir="ltr">{{ $user->email }}</span>
                                    </span>
                                </div>
                            </td>
                            <td><span @class(['a-badge', 'a-badge-blue' => $user->isAdmin(), 'a-badge-gray' => ! $user->isAdmin()])>{{ $user->isAdmin() ? 'مدير' : 'محرر' }}</span></td>
                            <td><button type="button" wire:click="toggle({{ $user->id }})" @disabled($user->is(auth()->user()))><x-admin.status :on="$user->is_active" on-label="مفعّل" off-label="معطّل" /></button></td>
                            <td class="hidden text-xs text-slate-500 md:table-cell">{{ $user->last_login_at?->locale('ar')->diffForHumans() ?? '—' }}</td>
                            <td>
                                <div class="flex justify-end gap-1">
                                    <button type="button" class="a-icon-btn" wire:click="edit({{ $user->id }})" aria-label="تعديل"><x-icon name="edit" /></button>
                                    @unless ($user->is(auth()->user()))
                                        <button type="button" class="a-icon-btn a-icon-btn-danger" wire:click="delete({{ $user->id }})" wire:confirm="{{ __('admin.confirm_delete') }}" aria-label="حذف"><x-icon name="trash" /></button>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-admin.card>

    <x-admin.modal wire:model="showForm" :title="$editingId ? 'تعديل المستخدم' : 'مستخدم جديد'" size="max-w-lg">
        <form wire:submit="save" id="user-form" class="space-y-4">
            <x-admin.input label="الاسم" name="form.name" wire:model="form.name" required />
            <x-admin.input type="email" label="البريد الإلكتروني" name="form.email" wire:model="form.email" dir="ltr" required autocomplete="off" />
            <x-admin.input type="password" label="كلمة المرور" name="form.password" wire:model="form.password" dir="ltr" autocomplete="new-password"
                           :required="! $editingId" :hint="$editingId ? 'اتركها فارغة للإبقاء على كلمة المرور الحالية. 10 أحرف على الأقل تتضمن حروفاً وأرقاماً.' : '10 أحرف على الأقل تتضمن حروفاً وأرقاماً.'" />
            <x-admin.select label="الصلاحية" name="form.role" wire:model="form.role">
                <option value="editor">محرر — إدارة المحتوى</option>
                <option value="admin">مدير — صلاحيات كاملة</option>
            </x-admin.select>
            <x-admin.toggle label="الحساب مفعّل" wire:model="form.is_active" />
        </form>
        <x-slot:footer>
            <button type="button" class="a-btn a-btn-secondary" @click="open = false">إلغاء</button>
            <button type="submit" form="user-form" class="a-btn a-btn-primary">حفظ</button>
        </x-slot:footer>
    </x-admin.modal>
</div>

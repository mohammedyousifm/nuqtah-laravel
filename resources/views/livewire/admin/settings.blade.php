<form wire:submit="save" x-data="{ tab: (location.hash || '#general').slice(1) }" x-init="$watch('tab', t => history.replaceState(null, '', '#' + t))">
    <x-admin.page-header title="إعدادات الموقع" description="البيانات العامة التي تُستخدم في كل صفحات الموقع." />

    <div class="mb-6 flex gap-1 overflow-x-auto rounded-2xl bg-white p-1.5 dark:bg-navy-900" role="tablist">
        @foreach (['general' => ['عام', 'settings'], 'contact' => ['بيانات التواصل', 'phone'], 'seo' => ['SEO الافتراضي', 'search'], 'analytics' => ['التحليلات', 'chart']] as $tab => [$label, $icon])
            <button type="button" role="tab" @click="tab = '{{ $tab }}'" :aria-selected="tab === '{{ $tab }}'"
                    class="a-btn min-h-10 shrink-0" :class="tab === '{{ $tab }}' ? 'a-btn-primary' : 'a-btn-ghost'">
                <x-icon :name="$icon" />{{ $label }}
            </button>
        @endforeach
    </div>

    <div x-show="tab === 'general'" class="grid gap-6 xl:grid-cols-[1fr_22rem]">
        <x-admin.card title="الهوية">
            <div class="space-y-5">
                <x-admin.bilingual label="اسم الموقع" name="settings.site_name" required />
                <x-admin.bilingual label="الشعار النصي (يظهر في صفحة من نحن)" name="settings.tagline" textarea rows="2" />
                <x-admin.bilingual label="نبذة التذييل" name="settings.footer_about" textarea rows="3" />
                <x-admin.bilingual label="نص حقوق النشر" name="settings.copyright" hint="اتركه فارغاً لإنشائه تلقائياً مع السنة الحالية" />
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-admin.select label="اللغة الافتراضية" name="settings.default_locale" wire:model="settings.default_locale">
                        <option value="ar">العربية</option>
                        <option value="en">English</option>
                    </x-admin.select>
                    <x-admin.select label="المنطقة الزمنية" name="settings.timezone" wire:model="settings.timezone">
                        @foreach (['Asia/Riyadh', 'Asia/Dubai', 'Asia/Kuwait', 'Asia/Qatar', 'Africa/Cairo', 'Asia/Amman', 'Europe/London', 'UTC'] as $tz)
                            <option value="{{ $tz }}">{{ $tz }}</option>
                        @endforeach
                    </x-admin.select>
                </div>
            </div>
        </x-admin.card>
        <div class="space-y-6">
            <x-admin.card><x-admin.media-field label="الشعار (اختياري)" name="settings.logo_id" :value="$settings['logo_id']" hint="إن تُرك فارغاً يُستخدم الشعار المدمج. يُفضّل SVG أو PNG بارتفاع 80px." /></x-admin.card>
            <x-admin.card><x-admin.media-field label="أيقونة الموقع (Favicon)" name="settings.favicon_id" :value="$settings['favicon_id']" hint="صورة مربعة SVG أو PNG." /></x-admin.card>
        </div>
    </div>

    <div x-show="tab === 'contact'" x-cloak>
        <x-admin.card title="بيانات التواصل" description="تُستخدم في الهيدر والتذييل وقسم التواصل وزر الواتساب العائم وبيانات Schema.">
            <div class="space-y-5">
                <div class="grid gap-4 md:grid-cols-3">
                    <x-admin.input label="الهاتف" name="settings.phone" wire:model="settings.phone" dir="ltr" placeholder="+966 5X XXX XXXX" />
                    <x-admin.input label="واتساب" name="settings.whatsapp" wire:model="settings.whatsapp" dir="ltr" placeholder="+966 5X XXX XXXX" />
                    <x-admin.input type="email" label="البريد الإلكتروني" name="settings.email" wire:model="settings.email" dir="ltr" />
                </div>
                <x-admin.input type="email" label="بريد استقبال إشعارات الرسائل" name="settings.notify_email" wire:model="settings.notify_email" dir="ltr" hint="يصل إليه إشعار بكل رسالة جديدة من نموذج التواصل. إن تُرك فارغاً يُستخدم البريد أعلاه." />
                <x-admin.bilingual label="العنوان (اختياري)" name="settings.address" />
                <x-admin.bilingual label="وقت الاستجابة" name="settings.response_time" hint="مثال: We reply within hours on WhatsApp" />
            </div>
        </x-admin.card>
    </div>

    <div x-show="tab === 'seo'" x-cloak class="grid gap-6 xl:grid-cols-[1fr_22rem]">
        <x-admin.card title="SEO الافتراضي" description="يُستخدم عندما لا تحتوي الصفحة على عنوان أو وصف خاص.">
            <div class="space-y-5">
                <x-admin.bilingual label="العنوان الافتراضي" name="settings.seo_title" />
                <x-admin.bilingual label="الوصف الافتراضي" name="settings.seo_description" textarea rows="3" />
                <x-admin.input type="url" label="رابط الموقع الرسمي" name="settings.site_url" wire:model="settings.site_url" dir="ltr" placeholder="https://nuqtahweb.com" />
            </div>
        </x-admin.card>
        <x-admin.card><x-admin.media-field label="صورة المشاركة الافتراضية (OG)" name="settings.og_image_id" :value="$settings['og_image_id']" hint="1200×630 — تظهر عند مشاركة الروابط." /></x-admin.card>
    </div>

    <div x-show="tab === 'analytics'" x-cloak>
        <x-admin.card title="التحليلات" description="أضف أحد المعرّفين فقط. عند إضافة Tag Manager يُتجاهل معرف Analytics (أضفه داخل Tag Manager).">
            <div class="grid gap-4 md:grid-cols-2">
                <x-admin.input label="Google Analytics 4" name="settings.google_analytics_id" wire:model="settings.google_analytics_id" dir="ltr" placeholder="G-XXXXXXXXXX" />
                <x-admin.input label="Google Tag Manager" name="settings.google_tag_manager_id" wire:model="settings.google_tag_manager_id" dir="ltr" placeholder="GTM-XXXXXXX" />
            </div>
        </x-admin.card>
        <x-admin.card title="التحقق من ملكية الموقع" description="الصق قيمة content من وسم التحقق في Google Search Console و Bing Webmaster Tools (طريقة HTML tag)." class="mt-6">
            <div class="grid gap-4 md:grid-cols-2">
                <x-admin.input label="Google Search Console" name="settings.google_site_verification" wire:model="settings.google_site_verification" dir="ltr" placeholder="AbCdEf123…" />
                <x-admin.input label="Bing Webmaster Tools" name="settings.bing_site_verification" wire:model="settings.bing_site_verification" dir="ltr" placeholder="1A2B3C4D…" />
            </div>
        </x-admin.card>
    </div>

    <x-admin.save-bar />
</form>

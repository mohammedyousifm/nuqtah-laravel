<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\PortfolioCategory;
use App\Models\PortfolioProject;
use App\Models\ProcessStep;
use App\Models\Section;
use App\Models\SeoMetadata;
use App\Models\Service;
use App\Models\Statistic;
use App\Models\Testimonial;
use App\Support\MediaService;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    protected MediaService $media;

    public function run(MediaService $media): void
    {
        $this->media = $media;

        $this->sections();
        $this->statistics();
        $this->services();
        $this->process();
        $this->portfolio();
        $this->testimonials();
        $this->pages();
        $this->seo();
    }

    protected function image(string $file, string $altAr, string $altEn, ?string $title = null): int
    {
        return $this->media->importFile(database_path("seeders/assets/{$file}"), [
            'title' => $title ?? $altAr, 'alt_ar' => $altAr, 'alt_en' => $altEn,
        ])->id;
    }

    protected function sections(): void
    {
        $hero = Section::create([
            'key' => 'hero',
            'eyebrow_ar' => 'وكالة رقمية سعودية', 'eyebrow_en' => 'A Saudi digital agency',
            'title_ar' => 'نحوّل فكرتك إلى موقع احترافي يزيد مبيعاتك',
            'title_en' => 'We turn your idea into a professional website that grows your sales',
            'highlight_ar' => 'موقع احترافي', 'highlight_en' => 'professional website',
            'subtitle_ar' => 'نصمم ونطور مواقع إلكترونية عصرية ومتوافقة مع السيو تساعدك على بناء حضور رقمي قوي وتحقيق أهدافك التجارية.',
            'subtitle_en' => 'We design and build modern, SEO-ready websites that help you establish a strong digital presence and reach your business goals.',
            'primary_text_ar' => 'ابدأ مشروعك الآن', 'primary_text_en' => 'Start your project',
            'secondary_text_ar' => 'احجز استشارة مجانية', 'secondary_text_en' => 'Book a free consultation',
            'image_id' => $this->image('hero.png', 'موقع من تصميم نقطة ويب معروض على حاسوب محمول وجوال في مكتب مطل على الرياض', 'A website designed by Nuqtah Web shown on a laptop and phone in an office overlooking Riyadh', 'خلفية الواجهة الرئيسية'),
            'image2_id' => $this->image('hero-mobile.webp', 'موقع من تصميم نقطة ويب معروض على حاسوب محمول وجوال', 'A website designed by Nuqtah Web shown on a laptop and phone', 'خلفية الواجهة — الجوال'),
        ]);
        $this->items($hero, [
            ['check-circle', 'متجاوب مع الجوال', 'Mobile responsive'],
            ['check-circle', 'متوافق مع السيو', 'SEO friendly'],
            ['check-circle', 'تصميم عصري', 'Modern design'],
        ]);

        $about = Section::create([
            'key' => 'about',
            'eyebrow_ar' => 'من نحن', 'eyebrow_en' => 'About us',
            'title_ar' => 'نحوّل أفكارك إلى مواقع تبيع وتنمو معك',
            'title_en' => 'We turn your ideas into websites that sell and grow with you',
            'highlight_ar' => 'تبيع وتنمو', 'highlight_en' => 'sell and grow',
            'body_ar' => "نقطة ويب شركة متخصصة في تصميم وتطوير المواقع الإلكترونية الاحترافية. نؤمن أن موقعك الإلكتروني هو واجهتك الأولى أمام العالم، لذلك نبني كل موقع بعناية ليعكس هويتك ويحقق أهدافك التجارية.\n\nمن الفكرة إلى الإطلاق، نرافقك في كل خطوة بفريق متخصص ملتزم بالجودة والمواعيد.",
            'body_en' => "Nuqtah Web is a company specialised in designing and developing professional websites. We believe your website is your first impression to the world, so we craft every site carefully to reflect your identity and achieve your business goals.\n\nFrom idea to launch, a dedicated team committed to quality and deadlines is with you every step of the way.",
            'primary_text_ar' => 'اكتشف خدماتنا', 'primary_text_en' => 'Explore our services',
            'secondary_text_ar' => '+5 سنوات', 'secondary_text_en' => '5+ years',
            'subtitle_ar' => 'من الخبرة الرقمية', 'subtitle_en' => 'of digital experience',
            'image_id' => $this->image('team.webp', 'فريق نقطة ويب يعمل على تطوير مواقع العملاء في بيئة عمل تعاونية', 'The Nuqtah Web team building client websites in a collaborative workspace'),
            'image2_id' => $this->image('meeting.webp', 'جلسة تخطيط لمشروع جديد مع العميل', 'A planning session for a new client project'),
        ]);
        $this->items($about, [
            ['sparkles', 'تصميم عصري وإبداعي', 'Modern, creative design'],
            ['chart', 'متوافق مع السيو', 'SEO friendly'],
            ['smartphone', 'متجاوب مع الجوال', 'Mobile responsive'],
            ['headset', 'دعم فني مستمر', 'Ongoing technical support'],
            ['shield', 'ضمان الرضا الكامل', 'Full satisfaction guarantee'],
        ]);

        $intros = [
            'services_intro' => ['خدماتنا', 'Our services', 'حلول رقمية متكاملة لتنمية أعمالك', 'Complete digital solutions to grow your business', 'كل ما تحتاجه لبناء حضور رقمي قوي، من التصميم والتطوير إلى الاستضافة والتسويق.', 'Everything you need to build a strong digital presence — from design and development to hosting and marketing.'],
            'process_intro' => ['كيف نعمل', 'How we work', 'خطوات واضحة لتحقيق نجاح مشروعك', 'Clear steps to your project’s success', 'من الفكرة إلى الإطلاق، نرافقك في كل خطوة لضمان أفضل النتائج.', 'From idea to launch, we’re with you at every step to guarantee the best results.'],
            'portfolio_intro' => ['أعمالنا', 'Our work', 'بعض من مشاريعنا المميزة', 'Some of our featured projects', 'نفخر بكوننا جزءاً من نجاح عملائنا. إليك مجموعة من أعمالنا الأخيرة.', 'We’re proud to be part of our clients’ success. Here is a selection of our recent work.'],
            'testimonials_intro' => ['آراء عملائنا', 'Testimonials', 'ماذا يقول عملاؤنا؟', 'What our clients say', 'نفخر بثقة عملائنا ونسعى دائماً لتقديم أفضل تجربة لهم.', 'We’re proud of our clients’ trust and always strive to give them the best experience.'],
            'contact' => ['تواصل معنا', 'Contact us', 'لنبدأ مشروعك القادم معاً', 'Let’s start your next project together', 'اختر طريقة التواصل الأنسب لك، أو أرسل تفاصيل مشروعك وسنعود إليك خلال يوم عمل واحد.', 'Choose the channel that suits you, or send your project details and we’ll get back to you within one business day.'],
        ];
        foreach ($intros as $key => [$eAr, $eEn, $tAr, $tEn, $sAr, $sEn]) {
            Section::create(['key' => $key, 'eyebrow_ar' => $eAr, 'eyebrow_en' => $eEn, 'title_ar' => $tAr, 'title_en' => $tEn, 'subtitle_ar' => $sAr, 'subtitle_en' => $sEn]);
        }

        Section::create([
            'key' => 'cta',
            'title_ar' => 'هل أنت مستعد لإطلاق موقعك؟', 'title_en' => 'Ready to launch your website?',
            'subtitle_ar' => 'تحدث معنا اليوم واحصل على استشارة مجانية. سنساعدك في اختيار الحل الأمثل لمشروعك وتحقيق أهدافك الرقمية.',
            'subtitle_en' => 'Talk to us today and get a free consultation. We’ll help you choose the right solution for your project and reach your digital goals.',
            'primary_text_ar' => 'ابدأ مشروعك الآن', 'primary_text_en' => 'Start your project',
            'secondary_text_ar' => 'راسلنا بالإيميل', 'secondary_text_en' => 'Email us',
            'image_id' => $this->image('desk.webp', 'حاسوب محمول يعرض شيفرة برمجية على مكتب', 'A laptop showing code on a desk', 'خلفية قسم الدعوة'),
        ]);
    }

    /** @param  array<int, array{0: string, 1: string, 2: string}>  $items */
    protected function items(Section $section, array $items): void
    {
        foreach ($items as $i => [$icon, $ar, $en]) {
            $section->items()->create(['icon' => $icon, 'title_ar' => $ar, 'title_en' => $en, 'sort_order' => $i + 1]);
        }
    }

    protected function statistics(): void
    {
        foreach ([
            [37, '+', 'مشروع منجز', 'Projects delivered', 'briefcase'],
            [30, '+', 'عميل راضٍ', 'Happy clients', 'users'],
            [98, '%', 'نسبة رضا العملاء', 'Client satisfaction', 'star'],
            [5, '+', 'سنوات خبرة', 'Years of experience', 'rocket'],
        ] as $i => [$value, $suffix, $ar, $en, $icon]) {
            Statistic::create(['value' => $value, 'suffix' => $suffix, 'label_ar' => $ar, 'label_en' => $en, 'icon' => $icon, 'sort_order' => $i + 1]);
        }
    }

    protected function services(): void
    {
        $services = [
            ['web-design', 'monitor', 'تصميم المواقع', 'Website Design', 'تصميم وبرمجة مواقع إلكترونية احترافية وسريعة.', 'Professional, fast websites — designed and developed end to end.',
                "نصمم ونبرمج مواقع إلكترونية تعكس هوية علامتك التجارية وتحوّل الزوار إلى عملاء. كل موقع نبنيه سريع، متجاوب مع جميع الشاشات، ومهيأ لمحركات البحث من اليوم الأول.\n\n## ماذا تحصل عليه\n\n- تصميم واجهات خاص بعلامتك بدلاً من القوالب الجاهزة\n- موقع متجاوب يعمل بشكل ممتاز على الجوال والتابلت والحاسوب\n- تهيئة أساسية لمحركات البحث (السيو) وسرعة تحميل عالية\n- لوحة تحكم سهلة لتحديث المحتوى بنفسك\n- دعم فني وصيانة بعد الإطلاق\n\n## لمن هذه الخدمة؟\n\nللشركات والمؤسسات ورواد الأعمال الذين يريدون موقعاً تعريفياً احترافياً يبني الثقة ويولّد طلبات حقيقية.",
                "We design and build websites that reflect your brand and turn visitors into customers. Every site we build is fast, responsive on every screen and search-engine ready from day one.\n\n## What you get\n\n- A custom interface designed for your brand instead of a generic template\n- A responsive site that works beautifully on phones, tablets and desktops\n- Core SEO setup and fast loading times\n- An easy dashboard to update your content yourself\n- Technical support and maintenance after launch\n\n## Who is it for?\n\nCompanies, organisations and entrepreneurs who want a professional website that builds trust and generates real enquiries."],
            ['ecommerce', 'cart', 'المتاجر الإلكترونية', 'Online Stores', 'إنشاء متاجر إلكترونية متكاملة وقابلة للنمو.', 'Complete e-commerce stores built to scale with your business.',
                "نبني متاجر إلكترونية متكاملة تمنح عملاءك تجربة شراء سهلة وآمنة، وتمنحك أدوات واضحة لإدارة المنتجات والطلبات والمخزون.\n\n## مميزات المتجر\n\n- ربط مع بوابات الدفع المحلية مثل مدى وApple Pay والبطاقات الائتمانية\n- ربط مع شركات الشحن وتتبع الطلبات\n- إدارة المنتجات والخيارات والعروض وأكواد الخصم\n- تقارير المبيعات وأداء المنتجات\n- تصميم متجاوب وسريع يرفع معدل التحويل\n\nسواء كنت تبدأ متجرك الأول أو تنقل متجرك الحالي، نساعدك على اختيار الحل الأنسب لحجم أعمالك وخطط نموك.",
                "We build complete online stores that give your customers an easy, secure shopping experience and give you clear tools to manage products, orders and inventory.\n\n## Store features\n\n- Local payment gateways such as mada, Apple Pay and credit cards\n- Shipping integrations and order tracking\n- Product options, offers and discount codes\n- Sales and product performance reports\n- A fast, responsive design that increases conversions\n\nWhether you are launching your first store or migrating an existing one, we help you choose the right solution for your size and growth plans."],
            ['business-email', 'inbox', 'البريد الإلكتروني', 'Business Email', 'إعداد وإدارة حلول البريد الإلكتروني للشركات.', 'Setting up and managing professional email solutions for companies.',
                "بريد إلكتروني احترافي باسم نطاق شركتك يعزز ثقة عملائك ويسهّل تنظيم تواصل فريقك.\n\n## ما نقدمه\n\n- إعداد البريد على نطاقك الخاص (name@company.com)\n- ربط مع Google Workspace أو Microsoft 365 أو استضافة بريد مستقلة\n- ضبط سجلات SPF وDKIM وDMARC لضمان وصول الرسائل وعدم ذهابها للبريد المزعج\n- نقل الرسائل من البريد القديم دون فقدان البيانات\n- دعم فني لإضافة الحسابات وإدارتها",
                "Professional email on your company domain builds customer trust and keeps your team's communication organised.\n\n## What we offer\n\n- Email on your own domain (name@company.com)\n- Google Workspace, Microsoft 365 or independent mail hosting\n- SPF, DKIM and DMARC configuration so your messages reach the inbox\n- Migration from your old mailbox without losing data\n- Support for adding and managing accounts"],
            ['hosting', 'server', 'خدمات الاستضافة', 'Hosting Services', 'استضافة المواقع والسيرفرات بحلول آمنة وموثوقة.', 'Secure, reliable hosting for websites and servers.',
                "استضافة سريعة وآمنة تضمن بقاء موقعك متاحاً لعملائك على مدار الساعة.\n\n## تشمل الخدمة\n\n- سيرفرات عالية الأداء مع شهادة SSL مجانية\n- نسخ احتياطي دوري واستعادة سريعة عند الحاجة\n- حماية من الهجمات ومراقبة مستمرة للأداء\n- تسجيل وإدارة أسماء النطاقات (الدومين)\n- نقل موقعك الحالي إلى استضافتنا دون توقف",
                "Fast, secure hosting that keeps your website available to your customers around the clock.\n\n## Included\n\n- High-performance servers with a free SSL certificate\n- Regular backups and quick restores when needed\n- Attack protection and continuous performance monitoring\n- Domain registration and management\n- Migration of your existing website with zero downtime"],
            ['branding', 'pen', 'تصميم الهوية', 'Brand Identity', 'تصميم الشعارات والهوية التجارية.', 'Logo design and complete visual brand identities.',
                "هوية بصرية متكاملة تجعل علامتك التجارية مميزة وسهلة التذكر في كل نقطة تواصل مع عملائك.\n\n## مخرجات الهوية\n\n- تصميم الشعار بعدة نسخ واستخدامات\n- لوحة الألوان والخطوط المعتمدة\n- دليل استخدام الهوية\n- تصاميم المطبوعات والبطاقات والأغلفة\n- قوالب منشورات التواصل الاجتماعي",
                "A complete visual identity that makes your brand distinctive and memorable at every touchpoint.\n\n## Deliverables\n\n- Logo design in several versions and uses\n- An approved colour palette and typography\n- A brand guidelines document\n- Stationery, business cards and covers\n- Social media post templates"],
            ['digital-marketing', 'megaphone', 'التسويق الإلكتروني', 'Digital Marketing', 'حلول تسويق رقمي متكاملة للوصول إلى العملاء.', 'End-to-end digital marketing that puts you in front of customers.',
                "نساعدك على الوصول إلى العملاء المناسبين في الوقت المناسب، بخطط تسويق رقمي قابلة للقياس.\n\n## خدمات التسويق\n\n- تحسين الظهور في محركات البحث (السيو)\n- إدارة الحملات الإعلانية على Google وSnapchat وInstagram وTikTok\n- كتابة المحتوى التسويقي\n- تتبع التحويلات وتقارير أداء شهرية واضحة",
                "We help you reach the right customers at the right time with measurable digital marketing plans.\n\n## Marketing services\n\n- Search engine optimisation (SEO)\n- Ad campaigns on Google, Snapchat, Instagram and TikTok\n- Marketing copywriting\n- Conversion tracking and clear monthly performance reports"],
            ['app-development', 'smartphone', 'تصميم التطبيقات', 'App Design', 'تصميم وبرمجة تطبيقات الجوال.', 'Designing and developing mobile applications.',
                "نصمم ونطور تطبيقات جوال سهلة الاستخدام لأنظمة iOS وAndroid، من الفكرة وحتى النشر في المتاجر.\n\n## مراحل العمل\n\n1. تحليل الفكرة وتحديد المزايا الأساسية\n2. تصميم تجربة المستخدم والواجهات\n3. البرمجة وربط التطبيق بلوحة التحكم والخدمات\n4. الاختبار والنشر على App Store وGoogle Play\n5. التحديثات والدعم بعد الإطلاق",
                "We design and develop easy-to-use mobile apps for iOS and Android, from idea to store release.\n\n## How we work\n\n1. Analysing the idea and defining the core features\n2. UX and interface design\n3. Development and integration with your dashboard and services\n4. Testing and publishing on the App Store and Google Play\n5. Updates and support after launch"],
            ['social-media', 'share', 'إدارة السوشيال ميديا', 'Social Media Management', 'إدارة احترافية لحسابات التواصل الاجتماعي.', 'Professional management of your social media accounts.',
                "إدارة احترافية لحساباتك على منصات التواصل الاجتماعي تبني جمهوراً متفاعلاً حول علامتك التجارية.\n\n## ما نقوم به\n\n- إعداد خطة محتوى شهرية متوافقة مع أهدافك\n- تصميم المنشورات وكتابة النصوص\n- النشر والجدولة والرد على التعليقات\n- تقارير الأداء ونمو الجمهور",
                "Professional management of your social media accounts that builds an engaged audience around your brand.\n\n## What we do\n\n- A monthly content plan aligned with your goals\n- Post design and copywriting\n- Publishing, scheduling and community replies\n- Performance and audience growth reports"],
        ];

        foreach ($services as $i => [$slug, $icon, $tAr, $tEn, $sAr, $sEn, $dAr, $dEn]) {
            Service::create([
                'slug' => $slug, 'icon' => $icon, 'title_ar' => $tAr, 'title_en' => $tEn, 'short_ar' => $sAr, 'short_en' => $sEn,
                'description_ar' => $dAr, 'description_en' => $dEn, 'is_featured' => $i < 4, 'sort_order' => $i + 1,
            ]);
        }
    }

    protected function process(): void
    {
        foreach ([
            ['chat', 'الاستشارة والتخطيط', 'Consulting & planning', 'نفهم أهدافك ونحلل متطلبات مشروعك.', 'We understand your goals and analyse your project requirements.'],
            ['code', 'التصميم والبرمجة', 'Design & development', 'نصمم واجهات عصرية ونطور الموقع بأحدث التقنيات.', 'We design modern interfaces and build with the latest technologies.'],
            ['check-circle', 'المراجعة والاختبار', 'Review & testing', 'نختبر الموقع بالكامل ونضمن الجودة قبل الإطلاق.', 'We test everything thoroughly to guarantee quality before launch.'],
            ['rocket', 'الإطلاق والنشر', 'Launch & deployment', 'نطلق الموقع ونربطه بالدومين والاستضافة.', 'We launch your site and connect it to your domain and hosting.'],
            ['wrench', 'الدعم والصيانة', 'Support & maintenance', 'نوفر دعماً مستمراً وتحديثات دورية.', 'Ongoing support and regular updates after launch.'],
        ] as $i => [$icon, $tAr, $tEn, $dAr, $dEn]) {
            ProcessStep::create(['icon' => $icon, 'title_ar' => $tAr, 'title_en' => $tEn, 'description_ar' => $dAr, 'description_en' => $dEn, 'sort_order' => $i + 1]);
        }
    }

    protected function portfolio(): void
    {
        $categories = [];
        foreach ([
            ['websites', 'مواقع إلكترونية', 'Websites'],
            ['ecommerce', 'متاجر إلكترونية', 'E-commerce'],
            ['platforms', 'منصات رقمية', 'Digital platforms'],
            ['apps', 'تطبيقات', 'Applications'],
            ['other', 'أخرى', 'Other'],
        ] as $i => [$slug, $ar, $en]) {
            $categories[$slug] = PortfolioCategory::create(['slug' => $slug, 'name_ar' => $ar, 'name_en' => $en, 'sort_order' => $i + 1])->id;
        }

        $projects = [
            ['jabi-platform', 'platforms', 'jabi-platform.svg', 'نظام جابي', 'Jabi System',
                'نظام سحابي لإدارة وتحصيل الاشتراكات والمدفوعات مع لوحة تحكم وتقارير لحظية.', 'A cloud system for managing and collecting subscriptions and payments, with a dashboard and real-time reports.',
                "طورنا نظام جابي ليساعد الشركات على أتمتة تحصيل الاشتراكات والفواتير الدورية بدلاً من المتابعة اليدوية.\n\n- لوحة تحكم تعرض التحصيل الشهري والمتأخرات لحظياً\n- تذكيرات تلقائية للعملاء عبر الرسائل والبريد\n- صلاحيات متعددة لفريق المحاسبة\n- تقارير قابلة للتصدير",
                "We built Jabi to help companies automate subscription and recurring invoice collection instead of chasing payments manually.\n\n- A dashboard with real-time monthly collections and overdue amounts\n- Automatic customer reminders via SMS and email\n- Multiple roles for the accounting team\n- Exportable reports",
                ['Laravel', 'Livewire', 'MySQL', 'Tailwind CSS']],
            ['fawateerak', 'websites', 'bills-website.svg', 'موقع تحصيل فواتيرك', 'Fawateerak Collection Website',
                'موقع تعريفي بتصميم داكن أنيق يشرح الخدمة بوضوح ويحوّل الزوار إلى مشتركين.', 'An elegant dark-themed marketing site that explains the service clearly and turns visitors into subscribers.',
                "موقع تعريفي لخدمة تحصيل الفواتير بتصميم داكن يبرز هوية العلامة، مع رحلة واضحة تقود الزائر من فهم الخدمة إلى طلب الاشتراك.",
                "A marketing website for a bill-collection service with a dark design that highlights the brand, and a clear journey that takes visitors from understanding the service to signing up.",
                ['HTML', 'Tailwind CSS', 'JavaScript']],
            ['glow-beauty-store', 'ecommerce', 'glow-beauty-store.svg', 'متجر Glow Beauty', 'Glow Beauty Store',
                'متجر لمستحضرات التجميل بتجربة شراء سلسة وبوابات دفع محلية.', 'A cosmetics store with a smooth checkout experience and local payment gateways.',
                "متجر إلكتروني لمستحضرات التجميل صُمم ليعكس هوية Glow Beauty الناعمة، مع تجربة شراء سريعة على الجوال وربط مع بوابات الدفع وشركات الشحن المحلية.",
                "An online cosmetics store designed around Glow Beauty's soft brand identity, with a fast mobile checkout and integrations with local payment gateways and shipping companies.",
                ['Laravel', 'Tailwind CSS', 'Moyasar']],
            ['digital-news-platform', 'platforms', 'news-platform.svg', 'منصة أخبار رقمية', 'Digital News Platform',
                'منصة إخبارية سريعة بتصنيفات ذكية ولوحة تحرير مرنة لفريق المحتوى.', 'A fast news platform with smart categories and a flexible editorial dashboard.',
                "منصة أخبار رقمية مبنية للسرعة وتحمل الزيارات العالية، مع لوحة تحرير تتيح لفريق المحتوى نشر الأخبار وجدولتها وتصنيفها بسهولة.",
                "A digital news platform built for speed and high traffic, with an editorial dashboard that lets the content team publish, schedule and categorise news easily.",
                ['Laravel', 'Redis', 'MySQL']],
            ['itqan-real-estate', 'websites', 'itqan-realestate.svg', 'الإتقان العقارية', 'Al-Itqan Real Estate',
                'موقع عقاري ببحث متقدم عن الوحدات وصفحات تفصيلية لكل عقار.', 'A real-estate website with advanced unit search and detailed property pages.',
                "موقع لشركة الإتقان العقارية يعرض المشاريع والوحدات المتاحة مع بحث متقدم حسب المدينة والسعر والمساحة، وصفحة تفصيلية لكل عقار مع نموذج حجز معاينة.",
                "A website for Al-Itqan Real Estate showcasing projects and available units, with advanced search by city, price and size, and a detailed page for every property with a viewing-request form.",
                ['Laravel', 'Alpine.js', 'Google Maps']],
            ['uphone-store', 'ecommerce', 'uphone-store.svg', 'متجر Uphone', 'Uphone Store',
                'متجر للأجهزة الذكية والإكسسوارات مع مقارنة المنتجات وتتبع الطلبات.', 'A store for smart devices and accessories with product comparison and order tracking.',
                "متجر إلكتروني لشركة Uphone Technology يتيح مقارنة الأجهزة الذكية، واختيار الإكسسوارات المتوافقة، وتتبع الطلبات حتى وصولها.",
                "An online store for Uphone Technology that lets customers compare smart devices, pick compatible accessories and track their orders to delivery.",
                ['Laravel', 'Livewire', 'Tailwind CSS']],
            ['jabi-app', 'apps', 'jabi-app.svg', 'تطبيق جابي', 'Jabi App',
                'تطبيق جوال لمتابعة الرصيد والفواتير والتنبيهات لحظة بلحظة.', 'A mobile app for tracking balances, invoices and alerts in real time.',
                "تطبيق جوال مرافق لنظام جابي يتيح لأصحاب الأعمال متابعة الرصيد والفواتير المستحقة واستقبال التنبيهات الفورية.",
                "A companion mobile app for the Jabi system that lets business owners track balances and due invoices and receive instant alerts.",
                ['Flutter', 'Laravel API']],
            ['glow-beauty-app', 'apps', 'glow-app.svg', 'تطبيق Glow Beauty', 'Glow Beauty App',
                'تطبيق تسوق يعرض أحدث المنتجات والعروض ويتابع الطلبات بسهولة.', 'A shopping app showcasing the latest products and offers, with easy order tracking.',
                "تطبيق تسوق لمتجر Glow Beauty يعرض المنتجات الجديدة والعروض الحصرية، مع سلة مشتريات متزامنة مع المتجر الإلكتروني.",
                "A shopping app for Glow Beauty that showcases new products and exclusive offers, with a cart synced to the online store.",
                ['Flutter', 'Laravel API']],
        ];

        foreach ($projects as $i => [$slug, $cat, $file, $nAr, $nEn, $sAr, $sEn, $dAr, $dEn, $tech]) {
            PortfolioProject::create([
                'slug' => $slug, 'portfolio_category_id' => $categories[$cat],
                'name_ar' => $nAr, 'name_en' => $nEn, 'short_ar' => $sAr, 'short_en' => $sEn,
                'description_ar' => $dAr, 'description_en' => $dEn, 'technologies' => $tech,
                'image_id' => $this->image($file, "لقطة شاشة لمشروع {$nAr}", "Screenshot of {$nEn}"),
                'is_featured' => $i < 4, 'published_at' => now()->subDays(30 - $i), 'sort_order' => $i + 1,
            ]);
        }
    }

    protected function testimonials(): void
    {
        foreach ([
            ['محمد الغامدي', 'Mohammed Al-Ghamdi', 'مؤسس', 'Founder', 'Uphone Technology', 'Uphone Technology', 'محترف ودقيق وسريع في التسليم. أنصح بالتعامل معه.', 'Professional, precise and fast delivery. I recommend working with him.'],
            ['سارة المالكي', 'Sarah Al-Maliki', 'مديرة متجر', 'Store Manager', 'Glow Beauty', 'Glow Beauty', 'شاب مبدع في عمله. سرعة وإتقان وجودة.', 'Creative in his work. Speed, precision and quality.'],
            ['أحمد العتيبي', 'Ahmed Al-Otaibi', 'المدير التنفيذي', 'CEO', 'الإتقان العقارية', 'Al-Itqan Real Estate', 'متعاون إلى أبعد حد، يفهم احتياجك بسرعة. أنصح بالتعامل معه.', 'Extremely cooperative and quick to understand what you need. Highly recommended.'],
            ['عبدالله النملة', 'Abdullah Al-Namlah', 'الرئيس التنفيذي', 'CEO', 'يوويتي لتقنية المعلومات', 'Yoowity IT', 'مبرمج فاهم، سرعة مع مرونة في العمل وإتقان.', 'A developer who really gets it — fast, flexible and meticulous.'],
            ['يوسف شمعون', 'Yousef Shamoun', 'المؤسس والرئيس التنفيذي', 'Founder & CEO', 'ZenHR', 'ZenHR', 'ما شاء الله، سريع وفاهم شغله. التعامل معه سريع في الإنجاز والتواصل، شيء رائع.', 'Fast and truly knows his craft. Quick delivery and great communication — excellent.'],
        ] as $i => [$nAr, $nEn, $pAr, $pEn, $cAr, $cEn, $bAr, $bEn]) {
            Testimonial::create([
                'name_ar' => $nAr, 'name_en' => $nEn, 'position_ar' => $pAr, 'position_en' => $pEn,
                'company_ar' => $cAr, 'company_en' => $cEn, 'body_ar' => $bAr, 'body_en' => $bEn,
                'rating' => 5, 'sort_order' => $i + 1,
            ]);
        }
    }

    protected function pages(): void
    {
        Page::create([
            'slug' => 'privacy', 'show_in_footer' => true, 'sort_order' => 1,
            'title_ar' => 'سياسة الخصوصية', 'title_en' => 'Privacy Policy',
            'body_ar' => "نحترم في نقطة ويب خصوصيتك. توضح هذه السياسة المعلومات التي نجمعها عند استخدامك لموقعنا أو تواصلك معنا، وكيف نستخدمها ونحميها.\n\n## المعلومات التي نجمعها\n\nنجمع فقط المعلومات التي تختار إرسالها لنا عبر نموذج التواصل أو قنوات التواصل، مثل الاسم ورقم الجوال والبريد الإلكتروني وتفاصيل المشروع.\n\n## كيف نستخدم معلوماتك\n\nنستخدم معلوماتك للرد على استفساراتك وإعداد عروض الأسعار وتقديم الخدمات التي تطلبها فقط، ولا نبيع بياناتك أو نشاركها مع أي طرف ثالث لأغراض تسويقية.\n\n## حماية البيانات\n\nنطبق إجراءات تقنية وتنظيمية مناسبة لحماية معلوماتك من الوصول أو التعديل أو الإفصاح غير المصرح به.\n\n## ملفات تعريف الارتباط\n\nيستخدم الموقع ملفات تعريف الارتباط الضرورية فقط لتشغيله وحماية النماذج، وقد نستخدم أدوات تحليل لتحسين تجربتك.\n\n## حقوقك\n\nيمكنك في أي وقت طلب الاطلاع على بياناتك أو تصحيحها أو حذفها عبر مراسلتنا على mohammed@nuqtahweb.com.",
            'body_en' => "At Nuqtah Web we respect your privacy. This policy explains what information we collect when you use our website or contact us, and how we use and protect it.\n\n## Information we collect\n\nWe only collect the information you choose to send us through the contact form or our communication channels, such as your name, mobile number, email and project details.\n\n## How we use it\n\nWe use your information solely to reply to your enquiries, prepare quotes and deliver the services you request. We do not sell or share your data with third parties for marketing purposes.\n\n## Protecting your data\n\nWe apply reasonable technical and organisational measures to protect your information from unauthorised access, alteration or disclosure.\n\n## Cookies\n\nThe website only uses cookies that are necessary for it to work and to protect forms. We may use analytics tools to improve your experience.\n\n## Your rights\n\nYou can request access to, correction of or deletion of your data at any time by emailing mohammed@nuqtahweb.com.",
        ]);

        Page::create([
            'slug' => 'terms', 'show_in_footer' => true, 'sort_order' => 2,
            'title_ar' => 'الشروط والأحكام', 'title_en' => 'Terms & Conditions',
            'body_ar' => "باستخدامك لموقع نقطة ويب أو طلبك لأي من خدماتنا، فإنك توافق على الشروط التالية.\n\n## استخدام الموقع\n\nيمكنك تصفح الموقع واستخدام محتواه لأغراض شخصية غير تجارية، ولا يجوز نسخ المحتوى أو إعادة نشره دون إذن كتابي.\n\n## عروض الأسعار والمشاريع\n\nيُنفَّذ كل مشروع بموجب عرض سعر أو اتفاقية مكتوبة تحدد نطاق العمل والمدة والتكلفة وشروط الدفع، وتكون لهذه الاتفاقية الأولوية على أي معلومات عامة في الموقع.\n\n## الملكية الفكرية\n\nتنتقل ملكية ملفات المشروع النهائية إلى العميل بعد سداد كامل المستحقات ما لم يُتفق على غير ذلك، ويحق لنقطة ويب عرض المشروع ضمن أعمالها ما لم يعترض العميل كتابياً.\n\n## حدود المسؤولية\n\nنحرص على دقة معلومات الموقع، لكننا لا نضمن خلوها من الأخطاء، ولا نتحمل أي أضرار غير مباشرة ناتجة عن استخدامه.\n\n## التواصل\n\nلأي استفسار حول هذه الشروط، تواصل معنا عبر mohammed@nuqtahweb.com أو واتساب ‎+966 54 053 9883.",
            'body_en' => "By using the Nuqtah Web website or requesting any of our services, you agree to the following terms.\n\n## Using the website\n\nYou may browse the website and use its content for personal, non-commercial purposes. Copying or republishing the content without written permission is not allowed.\n\n## Quotes and projects\n\nEvery project is carried out under a written quote or agreement that defines the scope of work, timeline, cost and payment terms. That agreement prevails over any general information on the website.\n\n## Intellectual property\n\nOwnership of the final project files transfers to the client once all dues are paid, unless agreed otherwise. Nuqtah Web may showcase the project in its portfolio unless the client objects in writing.\n\n## Limitation of liability\n\nWe strive to keep the website's information accurate, but we do not guarantee it is free of errors, and we are not liable for any indirect damage resulting from its use.\n\n## Contact\n\nFor any questions about these terms, contact us at mohammed@nuqtahweb.com or on WhatsApp +966 54 053 9883.",
        ]);
    }

    protected function seo(): void
    {
        foreach ([
            'home' => ['نقطة ويب | تصميم وتطوير مواقع إلكترونية احترافية في السعودية', 'Nuqtah Web | Professional Website Design & Development in Saudi Arabia',
                'نقطة ويب متخصصة في تصميم وتطوير المواقع والمتاجر الإلكترونية والهوية الرقمية وحلول التسويق الرقمي للشركات في السعودية.',
                'Nuqtah Web designs and develops websites, online stores, digital identities and digital marketing solutions for businesses in Saudi Arabia.'],
            'about' => ['من نحن', 'About us', 'تعرّف على نقطة ويب، الشركة السعودية المتخصصة في تصميم وتطوير المواقع الإلكترونية الاحترافية وفريقها وطريقة عملها.', 'Meet Nuqtah Web, the Saudi company specialised in professional website design and development — our team and how we work.'],
            'services' => ['خدماتنا — تصميم المواقع والمتاجر والتسويق الرقمي', 'Our services — websites, online stores and digital marketing', 'تصميم المواقع، المتاجر الإلكترونية، الاستضافة، الهوية البصرية، التسويق الإلكتروني وتطبيقات الجوال من نقطة ويب.', 'Website design, online stores, hosting, brand identity, digital marketing and mobile apps by Nuqtah Web.'],
            'portfolio' => ['أعمالنا — مشاريع مواقع ومتاجر وتطبيقات', 'Our work — websites, stores and apps', 'استعرض مجموعة من مشاريع نقطة ويب في تصميم المواقع والمتاجر الإلكترونية والمنصات الرقمية والتطبيقات.', 'Browse Nuqtah Web projects across websites, online stores, digital platforms and apps.'],
            'contact' => ['تواصل معنا — احصل على استشارة مجانية', 'Contact us — get a free consultation', 'تواصل مع نقطة ويب عبر واتساب أو الهاتف أو البريد الإلكتروني، أو أرسل تفاصيل مشروعك لنعود إليك خلال يوم عمل.', 'Contact Nuqtah Web on WhatsApp, phone or email, or send your project details and we will reply within one business day.'],
        ] as $key => [$tAr, $tEn, $dAr, $dEn]) {
            SeoMetadata::create(['route_key' => $key, 'title_ar' => $tAr, 'title_en' => $tEn, 'description_ar' => $dAr, 'description_en' => $dEn]);
        }
    }
}

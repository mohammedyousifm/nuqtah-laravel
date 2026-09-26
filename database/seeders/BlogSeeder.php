<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\Post;
use App\Models\Section;
use App\Models\SeoMetadata;
use App\Models\User;
use App\Support\MediaService;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(MediaService $media): void
    {
        Section::firstOrCreate(['key' => 'blog_intro'], [
            'eyebrow_ar' => 'المدونة', 'eyebrow_en' => 'Blog',
            'title_ar' => 'أفكار ونصائح لنمو أعمالك رقمياً', 'title_en' => 'Ideas and tips to grow your business online',
            'subtitle_ar' => 'مقالات عملية من فريقنا حول المواقع والمتاجر والتسويق الرقمي.',
            'subtitle_en' => 'Practical articles from our team about websites, online stores and digital marketing.',
        ]);

        SeoMetadata::firstOrCreate(['route_key' => 'blog'], [
            'title_ar' => 'المدونة — نصائح تصميم المواقع والمتاجر والتسويق الرقمي',
            'title_en' => 'Blog — website, e-commerce and digital marketing tips',
            'description_ar' => 'مقالات عملية من نقطة ويب حول تصميم المواقع، سرعة الأداء، المتاجر الإلكترونية وتحسين محركات البحث للشركات في السعودية.',
            'description_en' => 'Practical articles from Nuqtah Web about web design, performance, online stores and SEO for businesses in Saudi Arabia.',
        ]);

        $categories = [];
        foreach ([
            ['guides', 'أدلة عملية', 'Practical guides'],
            ['performance', 'الأداء والسيو', 'Performance & SEO'],
            ['ecommerce', 'التجارة الإلكترونية', 'E-commerce'],
        ] as $i => [$slug, $ar, $en]) {
            $categories[$slug] = BlogCategory::firstOrCreate(['slug' => $slug], ['name_ar' => $ar, 'name_en' => $en, 'sort_order' => $i + 1])->id;
        }

        $author = User::where('role', 'admin')->value('id');
        $image = fn (string $file, string $ar, string $en) => $media->importFile(database_path("seeders/assets/{$file}"), ['title' => $ar, 'alt_ar' => $ar, 'alt_en' => $en])->id;

        $posts = [
            [
                'slug' => 'choosing-a-web-design-company', 'category' => 'guides', 'days' => 21, 'featured' => true,
                'image' => ['meeting.webp', 'جلسة تخطيط لمشروع موقع مع العميل', 'A website planning session with a client'],
                'title_ar' => 'كيف تختار شركة تصميم مواقع مناسبة لمشروعك؟',
                'title_en' => 'How do you choose the right web design company for your project?',
                'excerpt_ar' => 'خمسة معايير تساعدك على اختيار الشريك الرقمي الصحيح وتجنّب الأخطاء المكلفة.',
                'excerpt_en' => 'Five criteria that help you pick the right digital partner and avoid costly mistakes.',
                'body_ar' => "اختيار شركة تصميم المواقع قرار استثماري قبل أن يكون قراراً تقنياً. الموقع الناجح يعمل كموظف مبيعات لا ينام، لذلك يستحق أن تختار شريكك بعناية.\n\n## معايير تستحق التركيز عليها\n\n1. **معرض أعمال حقيقي** بمشاريع مشابهة لمجالك، وروابط يمكنك تجربتها بنفسك.\n2. **فهم لأهدافك التجارية** وليس للتصميم فقط: من هم عملاؤك؟ وما الإجراء الذي تريد منهم اتخاذه؟\n3. **اهتمام بالسرعة والسيو وتجربة الجوال** منذ البداية، لا كإضافات لاحقة.\n4. **جدول زمني واضح** ومراحل تسليم محددة ومكتوبة.\n5. **دعم فني وصيانة** بعد الإطلاق، وملكية كاملة لملفات موقعك.\n\n## أسئلة اسألها قبل التعاقد\n\n- من سيعمل على مشروعي، وكيف سنتواصل؟\n- هل يمكنني تعديل المحتوى بنفسي بعد الإطلاق؟\n- ماذا يشمل السعر، وما الذي يُحسب كتكلفة إضافية؟\n\n> الموقع الرخيص الذي لا يحقق نتائج هو الأغلى في النهاية.\n\nفي نقطة ويب نبدأ كل مشروع بجلسة استشارية مجانية نحدد فيها الأهداف والمتطلبات قبل كتابة أي سطر برمجي.",
                'body_en' => "Choosing a web design company is an investment decision before it is a technical one. A successful website works like a salesperson who never sleeps, so your partner deserves careful selection.\n\n## Criteria worth focusing on\n\n1. **A real portfolio** with projects similar to your field, and live links you can try yourself.\n2. **An understanding of your business goals**, not just design: who are your customers, and what should they do?\n3. **Speed, SEO and the mobile experience** from day one, not as later add-ons.\n4. **A clear timeline** with defined, written delivery milestones.\n5. **Support and maintenance** after launch, and full ownership of your website files.\n\n## Questions to ask before signing\n\n- Who will work on my project, and how will we communicate?\n- Can I edit the content myself after launch?\n- What does the price include, and what counts as extra?\n\n> A cheap website that brings no results ends up being the most expensive one.\n\nAt Nuqtah Web, every project starts with a free consultation where we define goals and requirements before writing a single line of code.",
            ],
            [
                'slug' => 'website-speed-and-sales', 'category' => 'performance', 'days' => 12, 'featured' => false,
                'image' => ['laptop.webp', 'مطور يراجع أداء موقع إلكتروني', 'A developer reviewing a website’s performance'],
                'title_ar' => 'لماذا تؤثر سرعة موقعك مباشرة على مبيعاتك؟',
                'title_en' => 'Why your website speed directly affects your sales',
                'excerpt_ar' => 'كل ثانية تأخير تكلّفك عملاء. تعرّف على أهم أسباب البطء وطرق علاجها.',
                'excerpt_en' => 'Every second of delay costs you customers. Learn the main causes of slowness and how to fix them.',
                'body_ar' => "الزائر اليوم لا ينتظر. إذا تأخر تحميل موقعك لعدة ثوانٍ فإن نسبة كبيرة من الزوار تغادر قبل أن ترى ما تقدمه، وهذا ينعكس مباشرة على المبيعات وترتيبك في محركات البحث، لأن جوجل تعتمد مؤشرات الأداء (Core Web Vitals) ضمن عوامل الترتيب.\n\n## أكثر أسباب البطء شيوعاً\n\n- صور كبيرة الحجم وغير مضغوطة.\n- إضافات وسكربتات خارجية لا حاجة لها.\n- خطوط كثيرة تُحمّل من خوادم خارجية.\n- استضافة ضعيفة أو بعيدة جغرافياً عن جمهورك.\n\n## كيف نعالجها\n\n1. تحويل الصور إلى صيغ حديثة مثل WebP وتقديم مقاس مناسب لكل شاشة.\n2. التحميل الكسول للصور التي تظهر أسفل الصفحة.\n3. تقليل JavaScript إلى الحد الأدنى وتحميل ما يلزم فقط.\n4. اختيار استضافة قريبة من عملائك في السعودية والخليج.\n\nنبني مواقعنا بهذه المبادئ منذ اليوم الأول، لنحقق نتائج ممتازة في اختبارات الأداء وتجربة سريعة لعملائك.",
                'body_en' => "Today's visitors don't wait. If your site takes several seconds to load, a large share of visitors leave before seeing what you offer. That directly affects sales and your search rankings, because Google uses performance metrics (Core Web Vitals) as ranking signals.\n\n## The most common causes of slowness\n\n- Large, uncompressed images.\n- Unnecessary plugins and third-party scripts.\n- Many fonts loaded from external servers.\n- Weak hosting, or hosting far from your audience.\n\n## How we fix them\n\n1. Converting images to modern formats like WebP and serving the right size for each screen.\n2. Lazy-loading images below the fold.\n3. Keeping JavaScript to a minimum and loading only what is needed.\n4. Choosing hosting close to your customers in Saudi Arabia and the Gulf.\n\nWe build our sites on these principles from day one, to achieve excellent performance scores and a fast experience for your customers.",
            ],
            [
                'slug' => 'custom-store-vs-ready-platform', 'category' => 'ecommerce', 'days' => 4, 'featured' => false,
                'image' => ['team.webp', 'فريق يعمل على تطوير متجر إلكتروني', 'A team building an online store'],
                'title_ar' => 'متجر مخصص أم منصة جاهزة؟ دليل أصحاب الأعمال',
                'title_en' => 'Custom store or ready-made platform? A guide for business owners',
                'excerpt_ar' => 'مقارنة واضحة بين الخيارين من حيث التكلفة والمرونة وقابلية النمو.',
                'excerpt_en' => 'A clear comparison of both options in terms of cost, flexibility and scalability.',
                'body_ar' => "المنصات الجاهزة خيار سريع ومناسب للبداية، بينما يمنحك المتجر المخصص مرونة كاملة في التصميم والتكاملات وتجربة العميل. القرار الصحيح يعتمد على مرحلة مشروعك وخططك.\n\n## متى تختار منصة جاهزة؟\n\n- ميزانية محدودة وتريد الإطلاق خلال أيام.\n- عدد منتجات قليل وعمليات بسيطة.\n- لا تحتاج تكاملات خاصة مع أنظمة أخرى.\n\n## متى تختار متجراً مخصصاً؟\n\n- هوية مميزة وتجربة شراء لا تشبه غيرها.\n- تكاملات خاصة مع أنظمة المحاسبة أو المخزون أو الشحن.\n- خطط نمو كبيرة وعدد زيارات مرتفع.\n- الرغبة في امتلاك المنصة بالكامل دون رسوم شهرية على كل عملية.\n\n## نصيحتنا\n\nابدأ بما يناسب مرحلتك الحالية، لكن خطط للانتقال مبكراً: احتفظ ببيانات عملائك ومنتجاتك في صيغ يمكن نقلها.\n\nنساعدك في نقطة ويب على اختيار الحل الأنسب لمرحلتك الحالية، مع خطة واضحة للانتقال عندما يكبر مشروعك.",
                'body_en' => "Ready-made platforms are a fast, suitable option to get started, while a custom store gives you full flexibility in design, integrations and customer experience. The right choice depends on your stage and plans.\n\n## When to choose a ready-made platform\n\n- A limited budget and a launch within days.\n- Few products and simple operations.\n- No special integrations with other systems.\n\n## When to choose a custom store\n\n- A distinctive brand and a unique buying experience.\n- Special integrations with accounting, inventory or shipping systems.\n- Ambitious growth plans and high traffic.\n- Owning the platform outright, with no per-transaction monthly fees.\n\n## Our advice\n\nStart with what fits your current stage, but plan the move early: keep your customer and product data in portable formats.\n\nAt Nuqtah Web we help you choose the best fit for your current stage, with a clear plan to migrate as your business grows.",
            ],
        ];

        foreach ($posts as $data) {
            if (Post::where('slug', $data['slug'])->exists()) {
                continue;
            }
            Post::create([
                'slug' => $data['slug'],
                'blog_category_id' => $categories[$data['category']],
                'author_id' => $author,
                'title_ar' => $data['title_ar'], 'title_en' => $data['title_en'],
                'excerpt_ar' => $data['excerpt_ar'], 'excerpt_en' => $data['excerpt_en'],
                'body_ar' => $data['body_ar'], 'body_en' => $data['body_en'],
                'image_id' => $image(...$data['image']),
                'is_featured' => $data['featured'],
                'published_at' => now()->subDays($data['days']),
            ]);
        }
    }
}

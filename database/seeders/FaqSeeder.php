<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\PortfolioProject;
use App\Models\Section;
use App\Models\Service;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        Section::firstOrCreate(['key' => 'faq_intro'], [
            'eyebrow_ar' => 'الأسئلة الشائعة', 'eyebrow_en' => 'FAQ',
            'title_ar' => 'إجابات لأكثر الأسئلة تكراراً', 'title_en' => 'Answers to the questions we hear most',
            'subtitle_ar' => 'لم تجد إجابتك؟ تواصل معنا وسنرد عليك خلال ساعات.',
            'subtitle_en' => 'Didn’t find your answer? Contact us and we’ll reply within hours.',
        ]);

        // Link portfolio projects to the service they showcase (internal links on service pages).
        $serviceId = Service::pluck('id', 'slug');
        foreach ([
            'jabi-platform' => 'web-design', 'fawateerak' => 'web-design', 'digital-news-platform' => 'web-design',
            'itqan-real-estate' => 'web-design', 'glow-beauty-store' => 'ecommerce', 'uphone-store' => 'ecommerce',
            'jabi-app' => 'app-development', 'glow-beauty-app' => 'app-development',
        ] as $project => $service) {
            PortfolioProject::where('slug', $project)->whereNull('service_id')->update(['service_id' => $serviceId[$service] ?? null]);
        }

        if (Faq::exists()) {
            return;
        }

        $general = [
            ['كم تستغرق مدة تصميم الموقع الإلكتروني؟', 'How long does it take to build a website?',
                'تعتمد المدة على حجم المشروع؛ عادةً يستغرق الموقع التعريفي من أسبوعين إلى أربعة أسابيع، والمتجر الإلكتروني من أربعة إلى ثمانية أسابيع. نحدد جدولاً زمنياً واضحاً ومكتوباً قبل البدء.',
                'It depends on the project size: a business website usually takes two to four weeks, and an online store four to eight weeks. We agree on a clear, written timeline before we start.'],
            ['كم تكلفة تصميم موقع إلكتروني؟', 'How much does a website cost?',
                'تختلف التكلفة حسب عدد الصفحات والمزايا المطلوبة والتكاملات. بعد استشارة مجانية قصيرة نرسل لك عرض سعر مفصّلاً بدون أي التزام.',
                'The cost depends on the number of pages, features and integrations. After a short free consultation we send you a detailed quote with no obligation.'],
            ['هل الموقع متوافق مع الجوال ومحركات البحث؟', 'Will my website work on mobile and be SEO friendly?',
                'نعم. كل موقع نبنيه متجاوب مع جميع الشاشات، وسريع التحميل، ومهيأ لمحركات البحث من اليوم الأول: عناوين ووصف لكل صفحة، وخريطة موقع، وبيانات منظمة.',
                'Yes. Every site we build is responsive on all screens, fast, and SEO-ready from day one: titles and descriptions for every page, a sitemap and structured data.'],
            ['هل يمكنني تعديل محتوى الموقع بنفسي؟', 'Can I edit the website content myself?',
                'نعم، نسلّمك لوحة تحكم سهلة باللغة العربية لتعديل النصوص والصور والخدمات والأعمال والمقالات دون الحاجة لأي خبرة برمجية.',
                'Yes. You get an easy dashboard to edit text, images, services, projects and articles without any coding knowledge.'],
            ['هل تقدمون الاستضافة والدعم بعد الإطلاق؟', 'Do you provide hosting and support after launch?',
                'نعم، نوفر استضافة سريعة وآمنة مع شهادة SSL ونسخ احتياطي، إضافة إلى باقات دعم وصيانة للتحديثات والتعديلات المستمرة.',
                'Yes. We offer fast, secure hosting with SSL and backups, plus support and maintenance plans for ongoing updates and changes.'],
            ['هل تعملون مع عملاء خارج الرياض؟', 'Do you work with clients outside Riyadh?',
                'نعم، نعمل مع عملاء في جميع مدن المملكة ودول الخليج. التواصل يتم عبر واتساب والاجتماعات المرئية بكل سهولة.',
                'Yes. We work with clients across Saudi Arabia and the Gulf, communicating easily over WhatsApp and video calls.'],
        ];
        foreach ($general as $i => [$qAr, $qEn, $aAr, $aEn]) {
            Faq::create(['question_ar' => $qAr, 'question_en' => $qEn, 'answer_ar' => $aAr, 'answer_en' => $aEn, 'show_on_home' => true, 'sort_order' => $i + 1]);
        }

        $perService = [
            'web-design' => [['ماذا أحتاج لتجهيزه قبل بدء تصميم الموقع؟', 'What should I prepare before the website project starts?',
                'يكفي أن تجهز شعارك ونبذة عن نشاطك وخدماتك وأي صور متوفرة. نساعدك في كتابة المحتوى وتنظيم الصفحات إن احتجت.',
                'Your logo, a short description of your business and services, and any photos you have. We can help you write the content and structure the pages.']],
            'ecommerce' => [
                ['هل يدعم المتجر الدفع بمدى وApple Pay؟', 'Does the store support mada and Apple Pay?',
                    'نعم، نربط المتجر ببوابات دفع محلية تدعم مدى وApple Pay والبطاقات الائتمانية، إضافة إلى الدفع عند الاستلام إن رغبت.',
                    'Yes. We connect the store to local payment gateways supporting mada, Apple Pay and credit cards, plus cash on delivery if you want it.'],
                ['هل يمكن ربط المتجر بشركات الشحن؟', 'Can the store connect to shipping companies?',
                    'نعم، نربط المتجر بشركات الشحن المحلية لحساب تكلفة الشحن تلقائياً وتتبع الطلبات حتى وصولها للعميل.',
                    'Yes. We integrate local shipping companies to calculate shipping automatically and track orders until delivery.'],
            ],
            'hosting' => [['هل تشمل الاستضافة شهادة SSL والنسخ الاحتياطي؟', 'Does hosting include SSL and backups?',
                'نعم، تشمل كل خطط الاستضافة شهادة SSL مجانية ونسخاً احتياطياً دورياً ومراقبة مستمرة للأداء.',
                'Yes. All hosting plans include a free SSL certificate, regular backups and continuous performance monitoring.']],
            'digital-marketing' => [['متى تظهر نتائج تحسين محركات البحث؟', 'When will SEO results show?',
                'تبدأ النتائج الأولى عادةً خلال شهرين إلى ثلاثة أشهر، وتتحسن تدريجياً مع المحتوى المستمر وبناء الروابط. نرسل لك تقارير شهرية واضحة.',
                'First results usually appear within two to three months and keep improving with ongoing content and link building. You get clear monthly reports.']],
        ];
        $order = 100;
        foreach ($perService as $slug => $faqs) {
            foreach ($faqs as [$qAr, $qEn, $aAr, $aEn]) {
                Faq::create(['service_id' => $serviceId[$slug] ?? null, 'question_ar' => $qAr, 'question_en' => $qEn, 'answer_ar' => $aAr, 'answer_en' => $aEn, 'show_on_home' => false, 'sort_order' => ++$order]);
            }
        }
    }
}

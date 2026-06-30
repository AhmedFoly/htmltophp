# مشروع HTML to PHP - شركة رقمية

## تاريخ الإنشاء: 19 يونيو 2026

## هيكل المشروع

```
D:\xampp\htdocs\htmltophp\
├── index.php          # الصفحة الرئيسية - هيرو سلايدر + خدمات + مقالات + فريق + آراء + تواصل
├── about.php          # صفحة من نحن - قصة + إحصائيات + رؤية ورسالة + قيم + فريق
├── services.php       # صفحة الخدمات - 6 خدمات + خطوات العمل + باقات أسعار + أسئلة شائعة
├── blog.php           # المدونة - 6 مقالات + تصنيفات + اشتراك بريدي + ترقيم صفحات
├── contact.php        # صفحة تواصل - فورم مع PHP validation + معلومات اتصال + خريطة + أسئلة شائعة
├── single.php         # صفحة مقالة منفردة (dynamic, ?id=N)
├── 404.php            # صفحة خطأ 404
├── article-img.php    # redirect إلى Picsum.photos لكل مقالة (?id=N)
├── index.html         # نسخة HTML قديمة
├── about.html         # نسخة HTML قديمة
├── blog.html          # نسخة HTML قديمة
├── contact.html       # نسخة HTML قديمة
├── services.html      # نسخة HTML قديمة
├── .htaccess          # URL rewriting + حماية + كاش
├── robots.txt         # إرشادات محركات البحث
├── sitemap.xml        # خريطة الموقع
├── includes/
│   ├── config.php         # إعدادات مركزية (ثوابت الموقع)
│   ├── header.php         # الهيدر - شريط تنقل + meta تاجز + JSON-LD
│   ├── footer.php         # الفوتر + سكريبتات ديناميكية
│   └── articles-data.php  # 20 مقالة (array data)
├── images/
│   └── favicon.svg    # أيقونة الموقع
├── css/
│   └── style.css      # 549 سطر تنسيقات
└── js/
    └── script.js      # Owl Carousel + scroll effects + active link fix
```

## التقنيات المستخدمة
- PHP (مع mail() للإرسال)
- Bootstrap 5.3.3 RTL
- Bootstrap Icons
- Owl Carousel 2
- jQuery

## الصفحات بالتفصيل

### index.php
- هيرو سلايدر (3 شرائح) باستخدام Owl Carousel
- سشن "من نحن" مع إحصائيات
- سشن الخدمات (6 خدمات)
- سشن المقالات (3 مقالات)
- سشن فريق العمل (4 أعضاء)
- سشن آراء العملاء (5 آراء)
- سشن تواصل معنا (نموذج اتصال)
- متغيرات: $pageTitle, $pageDescription, $pageCanonical, $currentPage

### about.php
- هيرو الصفحة
- قصة الشركة
- إحصائيات (120+ عميل، 200+ مشروع، 30+ خبير)
- رؤية ورسالة
- قيم الشركة (4 قيم)
- فريق العمل (4 أعضاء)

### services.php
- هيرو الخدمات
- 6 خدمات (تطوير مواقع، تطوير تطبيقات، UX/UI، تسويق، قواعد بيانات، أمن سيبراني)
- خطوات العمل (4 خطوات)
- باقات الأسعار (3 باقات)
- أسئلة شائعة (3 أسئلة)

### blog.php
- هيرو المقالات
- 6 مقالات (تقنية، أمن، AI، إدارة، تسويق، موبايل)
- سايد بار: تصنيفات، أحدث المقالات، اشتراك بريدي
- ترقيم صفحات (3 صفحات)

### contact.php
- هيرو التواصل
- فورم اتصال مع PHP validation (POST)
- حقول: الاسم، الهاتف، البريد، الموضوع (select)، الرسالة
- رسالة نجاح/خطأ
- معلومات الاتصال (عنوان، بريد، هاتف، ساعات العمل)
- روابط التواصل الاجتماعي
- خريطة (placeholder)
- أسئلة شائعة (3 أسئلة)

### includes/header.php
- DOCTYPE html مع lang="ar" dir="rtl"
- meta tags ديناميكية
- bootstrap.rtl.min.css
- bootstrap-icons
- Owl Carousel CSS
- style.css
- شريط تنقل مع active page

### includes/footer.php
- روابط اجتماعية (فيسبوك، تويتر، لينكد إن، انستغرام)
- حقوق النشر مع date('Y')
- jQuery + Owl Carousel JS + Bootstrap JS + script.js

## التغييرات المنجزة

### 19 يونيو 2026 - الموجة الأولى

#### ✅ 1. إنشاء config.php
- ملف `includes/config.php` - إعدادات مركزية للموقع
- ثوابت: SITE_NAME, SITE_URL, SITE_EMAIL, SITE_PHONE, SITE_ADDRESS, SITE_DESCRIPTION, SITE_KEYWORDS
- إعدادات SMTP جاهزة (SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS, SMTP_ENCRYPTION)
- مسارات: BASE_PATH, INCLUDES_PATH
- قيم افتراضية لـ $pageTitle, $pageDescription, $pageCanonical, $pageImage, $currentPage
- تم تحديث `includes/header.php` لعمل require_once للملف
- جميع meta tags تستخدم الثوابت والمتغيرات بدل القيم اليدوية

#### ✅ 2. تحسين mail() في contact.php
- إضافة MIME-Version و Content-Type: text/plain; charset=UTF-8
- Subject مشفر بـ base64 لدعم العربي
- استخدام SITE_EMAIL و SITE_NAME من config.php
- إضافة X-Mailer header

#### ✅ 3-5 (دمجت مع نقاط أخرى)

#### ✅ 6. إزالة novalidate من contact.php
- إزالة novalidate من form
- إضافة class="needs-validation" لتفعيل Bootstrap validation

#### ✅ 7. إنشاء 404.php
- صفحة خطأ 404 مع رسالة ترحيبية
- زر للعودة للرئيسية
- http_response_code(404)

#### ✅ 8. إنشاء .htaccess
- إزالة .php من URL
- ErrorDocument 404
- منع عرض المجلدات (Options -Indexes)
- منع الوصول للملفات الحساسة
- Cache control للملفات الثابتة
- ضغط الملفات (Deflate)

#### ✅ 9. إنشاء robots.txt و sitemap.xml
- robots.txt مع منع الوصول للمجلدات الحساسة
- sitemap.xml مع 5 URLs أساسية

#### ✅ 10. إنشاء single.php
- صفحة مقالة منفردة مع تخطيط كامل
- شير links للمقالات
- رابط العودة للمدونة

#### ✅ 11. Fix active link في JS
- تعديل updateActiveLink لتعمل فقط على index.php
- استخدام الـ hash (#id) مع page name
- إزالة شرط المقارنة الخاطئ مع .php links

#### ✅ 12. إضافة JSON-LD
- Structured data (Organization schema)
- الاسم، URL، البريد، الهاتف، العنوان، الوصف

#### ✅ 13 (مدمج مع 1)

#### ✅ 14. إضافة og:image
- `meta property="og:image"` في header.php
- متغير $pageImage لكل صفحة
- `twitter:card` summary_large_image

#### ✅ 15 (مدمج مع 1)

#### ✅ 16. إضافة favicon
- رابط `link rel="icon"` في header.php
- ملف `images/favicon.svg` - حرف "ش" بتدرج أرجواني

#### ✅ 17 (مدمج مع 6)

#### ✅ 18. السكريبتات dynamic
- footer.php: متغيرات $loadJquery, $loadOwl للتحكم في التحميل
- support لـ $pageScripts[] array لإضافة سكريبتات إضافية
- copyright يستخدم SITE_NAME من config
- الصفحات (about, services, blog, contact, single, 404) تعطل jQuery + Owl إذا مش محتاجاهم

----

### 19 يونيو 2026 - الموجة الثانية (المقالات + الروابط)

#### ✅ 20 مقالة + صور معاينة
- إنشاء `includes/articles-data.php` يحتوي على 20 مقالة ببيانات كاملة
- كل مقالة لها: عنوان، مقتطف، تصنيف، لون، تاريخ، أيقونة Bootstrap، كاتب
- 5 تصنيفات: تقنية (9)، أمن (2)، AI (1)، إدارة (3)، تسويق (3)، تصميم (1)، موبايل (1)
- صور معاينة لكل مقالة: خلفية متدرجة + أيقونة ملونة + دوائر زخرفية

#### ✅ ربط المقالات
- `blog.php` - يعرض 6 مقالات لكل صفحة مع pagination حقيقي
- `index.php` - يعرض آخر 3 مقالات من البيانات
- `single.php?id=N` - صفحة مقالة منفردة تقرأ id من URL
- `article-img.php?id=N` - redirect إلى Picsum.photos بصورة فريدة لكل مقالة

#### ✅ إصلاح الروابط
- روابط "اقرأ المزيد" → `single.php?id=N`
- Pagination → `?page=N` يعمل بشكل صحيح
- Sidebar أحدث المقالات → `single.php?id=N`
- Share links في single.php → URLs حقيقية (Facebook, Twitter, LinkedIn)
- أزرار التنقل بين المقالات (سابق/تالي)

### ملفات جديدة:
- `includes/config.php`
- `includes/articles-data.php`
- `404.php`
- `.htaccess`
- `robots.txt`
- `sitemap.xml`
- `single.php`
- `article-img.php`
- `images/favicon.svg`

### ملفات محدثة:
- `includes/header.php` - config require, og:image, JSON-LD, favicon, ثوابت في meta
- `includes/footer.php` - تحميل شرطي للسكريبتات, SITE_NAME
- `index.php` - require_once config + articles, حلقات ديناميكية للمقالات
- `about.php` - require_once config, SITE_NAME/SITE_URL, loadOwl/loadJquery false
- `services.php` - require_once config, SITE_NAME/SITE_URL, loadOwl/loadJquery false
- `blog.php` - rewritten بالكامل: 20 مقالة من data array + pagination + سايدبار ديناميكي
- `contact.php` - require_once config, UTF-8 mail, SITE_NAME/SITE_URL, no novalidate
- `single.php` - rewritten بالكامل: يقرأ id=N ويعرض المقالة من البيانات
- `js/script.js` - fix active link scroll function
- إضافة `MIME-Version: 1.0` و `Content-Type: text/plain; charset=UTF-8` في الـ headers
- تشفير subject بـ base64 (`=?UTF-8?B?...?=`) لدعم العربي
- استخدام `SITE_EMAIL` و `SITE_NAME` من config.php بدل القيم اليدوية
- إضافة `X-Mailer: PHP/` header
- إضافة `require_once 'includes/config.php'` في بداية الملف
- ملف `includes/config.php` - إعدادات مركزية للموقع
- ثوابت: SITE_NAME, SITE_URL, SITE_EMAIL, SITE_PHONE, SITE_ADDRESS, SITE_DESCRIPTION, SITE_KEYWORDS
- إعدادات SMTP جاهزة (SMTP_HOST, SMTP_PORT, SMTP_USER, SMTP_PASS, SMTP_ENCRYPTION)
- مسارات: BASE_PATH, INCLUDES_PATH
- قيم افتراضية لـ $pageTitle, $pageDescription, $pageCanonical, $pageImage, $currentPage
- تم تحديث `includes/header.php` لعمل require_once للملف
- جميع meta tags تستخدم الثوابت والمتغيرات بدل القيم اليدوية
- إضافة og:image و twitter:card و favicon link

## WordPress - تم التحويل

### تاريخ التحويل: 19 يونيو 2026

تم تثبيت WordPress في نفس المجلد (`/htmltophp`) وإنشاء قالب مخصص `folytheme`.

#### ملخص التثبيت
- WordPress 6.x مثبت ومشتغل على `http://localhost/htmltophp`
- قاعدة البيانات: `htmltophp` (Prefix: `wpht_`)
- حساب admin: `admin` / `admin123`
- Permalinks: `/%postname%/`
- الـ theme مفعل: `FolyTheme - شركتنا`

#### القالب (Theme) - folytheme
ملفات القالب في `wp-content/themes/folytheme/`:

| الملف | النوع (Template Hierarchy) |
|-------|---------------------------|
| `style.css` | تعريف القالب (إجباري) |
| `index.php` | Fallback الرئيسي (إجباري) |
| `front-page.php` | الصفحة الرئيسية (أولوية أعلى من home.php, index.php) |
| `page.php` | الصفحات الثابتة (fallback: page-{slug}.php → page-{id}.php → page.php → index.php) |
| `single.php` | المقالات المفردة (fallback: single-{post_type}.php → single.php → index.php) |
| `archive.php` | صفحات الأرشيف (fallback: category.php → tag.php → archive.php → index.php) |
| `search.php` | نتائج البحث (fallback: search.php → index.php) |
| `404.php` | صفحة الخطأ (fallback: 404.php → index.php) |
| `header.php` | Template part - الهيدر مع شريط التنقل |
| `footer.php` | Template part - الفوتر مع wp_footer() |
| `functions.php` | إعدادات القالب، السكريبتات، القوائم، Customizer |

#### الصفحات التي تم إنشاؤها
- الرئيسية (ID: 9) - تستخدم front-page.php
- من نحن (ID: 5) - slug: /about
- خدماتنا (ID: 6) - slug: /services
- تواصل معنا (ID: 7) - slug: /contact
- المقالات (ID: 8) - slug: /blog (صفحة المدونة)

#### المقالات
- 20 مقالة مستوردة من `includes/articles-data.php` إلى WordPress Posts
- 7 تصنيفات: تقنية، أمن، AI، إدارة، تسويق، تصميم، موبايل
- المقالات IDs: 10-29

#### .htaccess
- محدث ليعمل مع WordPress (RewriteRule → index.php)
- RewriteBase: `/htmltophp/`
- Cache + Compression محتفظ بها

#### ملاحظات
- القالب يدعم `post-thumbnails` - صور المقالات من Library
- القوائم عبر `wp_nav_menu()` مع fallback للروابط الأساسية
- معلومات الاتصال عبر Customizer (Appearance → Customize → معلومات الموقع)
- Form التواصل يحتاج Contact Form 7 (شورتكود في front-page.php)
- النسخة القديمة من الموقع موجودة في: `D:\xampp\htdocs\htmltophp\htmltophp\` كمرجع

## التغييرات المنجزة - 19 يونيو 2026 (الموجة الثالثة - نقل المحتوى الكامل إلى WordPress)

#### ✅ Page Templates مخصصة للصفحات
- `page-about.php` - قالب "من نحن" بقصة الشركة + إحصائيات + رؤية ورسالة + قيم + فريق
- `page-services.php` - قالب "خدماتنا" بـ 6 خدمات + خطوات عمل + باقات أسعار + أسئلة شائعة
- `page-contact.php` - قالب "تواصل معنا" بفورم CF7 + معلومات اتصال + خريطة + أسئلة شائعة
- `page.php` - قالب عام للصفحات الأخرى (يعرض محتوى من المحرر)

#### ✅ تحسين القائمة (Nav Menu)
- إضافة فلتر `nav_menu_link_attributes` في functions.php ليضيف class `nav-link` تلقائياً
- CSS: hover/active بلون أرجواني + خط سفلي للعنصر النشط

#### ✅ إنشاء home.php (صفحة المدونة)
- قالب صفحة المدونة الرئيسية مع:
  - شبكة مقالات (عمودين) + تصنيف + تاريخ + زر "اقرأ المزيد"
  - sidebar: تصنيفات (ديناميكي من WordPress)، أحدث المقالات، اشتراك بريدي

#### ✅ تحسين front-page.php
- إضافة القائمة النقطية المفقودة (100+ مشروع، 30+ خبير، دعم 24/7) في About section
- تعديل التقييم الثالث ليكون 4.5 نجوم (bi-star-half) بدل 5

#### ✅ حذف الملفات القديمة
- HTML: `index.html`, `about.html`, `blog.html`, `contact.html`, `services.html`
- PHP: `about.php`, `services.php`, `contact.php`, `blog.php`, `single.php`, `404.php`, `article-img.php`
- مجلدات: `includes/`, `css/`, `js/`
- تم الاحتفاظ بـ: `images/favicon.svg`, `sitemap.xml`, `robots.txt`, `.htaccess`

## القواعد الأساسية (⚠️ مهم)
- **لا تمسح أي ملف أو مجلد بدون إذن كتابي من صاحب المشروع أولاً**
- أي تغيير في بنية الملفات يتم فقط بعد موافقة صاحب المشروع
- قبل أي تعديل: مراجعة `folyreadme.md` أولاً

## المرجع القديم (PHP Site Reference)
- المسار: `D:\xampp\htdocs\htmltophp\htmltophp\`
- هذا الفولدر يحتوي نسخة كاملة من الموقع القديم (HTML/PHP) قبل التحويل لـ WordPress
- يُستخدم كمرجع عند الحاجة لمقارنة الشكل أو المحتوى أو إعادة أي جزء
- **ممنوع المس or التعديل على هذا الفولدر**

## ملاحظات
- المشروع موقع عربي RTL بالكامل
- القوالب تستخدم `get_header()` و `get_footer()` من WordPress
- معلومات الاتصال عبر Customizer (site_email, site_phone, site_address)
- التصميم يستخدم الأرجواني (#6c5ce7) كلون أساسي
- الـ CSS فيه أنيميشن hover للبطاقات

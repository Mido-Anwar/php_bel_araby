<h1 dir="rtl" align="right">ويسكراشو | Whiscrashow</h1>

<p dir="rtl" align="right">منصة عربية متكاملة لإدارة ونشر المقالات والشروحات التقنية، مع نظام توثيق عربي تفاعلي وسريع للتقنيات والأقسام والمفاهيم البرمجية. مبنية باستخدام Laravel وBlade وAlpine.js، ومصممة بأداء عالٍ وتوافق كامل مع محركات البحث (SEO).</p>

<p dir="rtl" align="right">🌐 <strong>الموقع الرسمي:</strong> <a href="https://whiscrashow.com">whiscrashow.com</a></p>

<hr />

<h2 dir="rtl" align="right">المميزات والأفكار الأساسية</h2>

<h3 dir="rtl" align="right">1. نظام التوثيق البرمجي التفاعلي (Hybrid SPA/SSR)</h3>
<ul dir="rtl" align="right">
  <li><strong>سرعة فائقة + SEO كامل:</strong> يجمع النظام بين التصفح السريع دون إعادة تحميل الصفحة (عبر <code>Alpine.js</code> و<code>fetch</code>) والروابط المباشرة الحقيقية (<code>/docs/{technology}/{concept}</code>) التي تمرّر المحتوى من السيرفر (<code>initialConcept</code>) لتقرأها محركات البحث فوراً.</li>
  <li><strong>تخزين مؤقت ذكي في المتصفح (<code>conceptsCache</code>):</strong> بمجرد فتح أي مفهوم أو دالة، تُحفظ بياناتها في الذاكرة المحلية للمتصفح بحيث يصبح الرجوع إليها لحظياً دون أي طلبات إضافية للسيرفر.</li>
  <li><strong>بحث فوري في الواجهة:</strong> تصفية لحظية للأقسام والمفاهيم والدوال داخل صفحة التوثيق.</li>
  <li><strong>تنظيم هرمي مرن:</strong> تقسيم التوثيق إلى تقنيات (Technologies) ثم أقسام (Sections) ثم مفاهيم ودوال (Concepts) مع عرض الـ <code>syntax</code> ونوع القيمة المُرجعة والوصف.</li>
</ul>

<h3 dir="rtl" align="right">2. استيراد وتوطين التوثيق بالذكاء الاصطناعي (Ollama)</h3>
<ul dir="rtl" align="right">
  <li>يحتوي المشروع على أداة استيراد مخصصة (<code>ImportPhpDocs</code>) ومنطق بذر للبيانات (<code>DocumentationSeeder</code>) لتحويل التوثيق البرمجي وترجمته إلى العربية محلياً باستخدام <strong>Ollama AI</strong>.</li>
  <li><strong>فلسفة المستودع الخفيف:</strong> المستودع يضم <em>الأدوات والفكرة</em> فقط، بينما ملفات البيانات المترجمة الضخمة (<code>database/seeders/data/*.json</code>) تُولَّد محلياً وتُستورد مباشرة إلى قاعدة البيانات دون تثقيل مستودع GitHub.</li>
</ul>

<h3 dir="rtl" align="right">3. إدارة المحتوى والمقالات</h3>
<ul dir="rtl" align="right">
  <li>إدارة المقالات والمسودات ونشرها، مع إمكانية تنظيم المقالات في سلاسل متتابعة.</li>
  <li>كتابة المحتوى بصيغة <code>Markdown</code>، مع تنظيف محتوى التوثيق قبل عرضه لحماية الموقع.</li>
  <li>رفع صور المقالات وتحويلها تلقائياً إلى صيغة <code>WebP</code> وتحجيمها لتحسين سرعة التحميل.</li>
  <li>توليد روابط <code>slug</code> صديقة لمحركات البحث وخريطة موقع <code>XML</code>.</li>
  <li>صفحات ثابتة ونموذج تواصل يعمل عبر البريد الإلكتروني.</li>
</ul>

<h3 dir="rtl" align="right">4. الأمان والصلاحيات (Security)</h3>
<ul dir="rtl" align="right">
  <li><strong>نظام أدوار وصلاحيات (RBAC):</strong> فصل كامل بين دور المشرف (Super Admin) والكاتب (Writer)، مع تقييد إدارة التوثيق والمستخدمين للمشرف.</li>
  <li><strong>مسار تسجيل دخول سري:</strong> تم تغيير مسار الدخول الافتراضي من <code>/login</code> (يعيد <code>404</code> لإبعاد البوتات) إلى مسار مخصص يُضبط عبر ملف <code>.env</code>، مع الإبقاء على اسم الراوت الداخلي <code>login</code> لضمان توافق جميع وظائف Laravel (مثل إعادة تعيين كلمة المرور والـ Middleware).</li>
  <li>تفعيل الحماية القياسية في Laravel: CSRF، تأكيد كلمة المرور، التحقق من البريد الإلكتروني، وتقييد معدل الطلبات (Rate Limiting).</li>
</ul>

<hr />

<h2 dir="rtl" align="right">التقنيات والمتطلبات</h2>

<ul dir="rtl" align="right">
  <li><strong>PHP 8.3</strong> أو أحدث + <strong>Composer</strong>.</li>
  <li><strong>Laravel 13</strong> + <strong>Alpine.js</strong> + <strong>Vite</strong>.</li>
  <li><strong>MySQL</strong> أو <strong>MariaDB</strong>.</li>
  <li><strong>Node.js</strong> و<strong>npm</strong> لبناء ملفات الواجهة.</li>
  <li>امتداد <strong>GD</strong> في PHP مع دعم <code>WebP</code> لمعالجة صور المقالات.</li>
  <li><em>(اختياري)</em> <strong>Ollama</strong> على جهازك المحلي في حال أردت توليد وترجمة ملفات التوثيق بنفسك.</li>
</ul>

<hr />

<h2 dir="rtl" align="right">إعدادات المشرف في ملف البيئة (<code>.env</code>)</h2>

<p dir="rtl" align="right">المتغيرات الثلاثة التالية خاصة بإعدادات المشرف (Admin):</p>

| المتغير | الوظيفة |
| :--- | :--- |
| `ADMIN_EMAIL` / `ADMIN_PASSWORD` | تعيين أول مستخدم في قاعدة البيانات كـ **Super Admin**. |
| `ADMIN_LOGIN_PATH` | مسار دخول سري (Admin URL) غير متوقع لا يعرفه أحد لفتح صفحة تسجيل الدخول. |

```dotenv
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=replace-with-a-strong-password
ADMIN_LOGIN_PATH=secure-admin-portal-8f6c2a
```
</hr>

<p dir="rtl" align="right"><strong>تنبيه هام: قيم قاعدة البيانات داخل ملف <code>.env</code> (مثل اسم قاعدة البيانات واسم المستخدم وكلمة المرور) حساسة وضرورية لتشغيل المشروع، يُرجى ضبطها بما يناسب جهازك وعدم مشاركتها أو رفعها على GitHub.</strong></p>

<h3 dir="rtl" align="right">كيف تجهّز قاعدة البيانات وتربطها بالمشروع (للمبتدئين):</h3>
<ol dir="rtl" align="right">
  <li>افتح برنامج السيرفر المحلي على جهازك (مثل <strong>XAMPP</strong> أو <strong>Laragon</strong>) وشغّل <strong>MySQL</strong>.</li>
  <li>ادخل إلى لوحة التحكم <strong>phpMyAdmin</strong> (عادةً عبر الرابط <code>http://localhost/phpmyadmin</code>).</li>
  <li>اضغط على <strong>New</strong> (جديد)، واكتب اسماً لقاعدة البيانات (مثلاً: <code>whiscrashow_db</code>)، ثم اضغط <strong>Create</strong> (إنشاء).</li>
  <li>افتح ملف <code>.env</code> داخل مجلد المشروع وعدّل القيم التالية لتطابق بيانات جهازك:
    <ul dir="rtl" align="right">
      <li><code>DB_DATABASE=</code> اكتب اسم قاعدة البيانات التي أنشأتها (مثال: <code>whiscrashow_db</code>).</li>
      <li><code>DB_USERNAME=</code> اسم المستخدم الافتراضي على الجهاز المحلي غالباً يكون <code>root</code>.</li>
      <li><code>DB_PASSWORD=</code> اتركه فارغاً إذا كنت تستخدم الإعدادات الافتراضية لـ XAMPP أو Laragon، أو اكتب كلمة المرور الخاصة بك إن كنت قد أضفت واحدة.</li>
    </ul>
  </li>
  <li>احفظ ملف <code>.env</code>، ثم شغّل أمر <code>php artisan migrate</code> في الطرفية (Terminal) لإنشاء الجداول تلقائياً داخل قاعدة البيانات.</li>
</ol>

<hr />

<h2 dir="rtl" align="right">التشغيل محليًا (خطوة بخطوة)</h2>

<h3 dir="rtl" align="right">1. استنساخ المشروع وتثبيت الاعتماديات</h3>

```bash
git clone [https://github.com/Mido-Anwar/php_bel_araby.git](https://github.com/Mido-Anwar/php_bel_araby.git)
cd php_bel_araby
cp .env.example .env
composer install
npm ci
```

<h3 dir="rtl" align="right">2. التهيئة والتشغيل</h3>

<p dir="rtl" align="right">بعد إنشاء قاعدة البيانات وتعديل ملف <code dir="ltr">.env</code> بإعدادات الاتصال ومتغيرات المشرف، نفّذ الأوامر التالية:</p>

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

<p dir="rtl" align="right">أثناء تطوير الواجهة، يمكنك تشغيل Vite في نافذة طرفية منفصلة باستخدام:</p>

```bash
npm run dev
```

<hr />

<h2 dir="rtl" align="right">الترخيص (License)</h2>

<p dir="rtl" align="right">هذا المشروع مفتوح المصدر ومرخّص بموجب رخصة <a href="LICENSE">MIT License</a>. يمكنك استخدام الكود وتعديله وتوزيعه مع الاحتفاظ بإشعار حقوق الملكية الأصلي.</p>
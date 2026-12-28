<h1 dir="rtl" align="right">ويسكراشو | Whiscrashow</h1>

<p dir="rtl" align="right">منصة عربية لإدارة ونشر المقالات والشروحات التقنية، مع توثيق منظم للتقنيات والأقسام والمفاهيم البرمجية. مبنية باستخدام Laravel وBlade.</p>

<p dir="rtl" align="right">🌐 <strong>الموقع الرسمي:</strong> <a href="https://whiscrashow.com">whiscrashow.com</a></p>

<h2 dir="rtl" align="right">المميزات</h2>

<ul dir="rtl" align="right">
  <li>إدارة المقالات والمسودات ونشرها، مع إمكانية تنظيم المقالات في سلاسل.</li>
  <li>إنشاء توثيق للتقنيات وتقسيمه إلى أقسام ومفاهيم ودوال.</li>
  <li>دعم أدوار المشرف والكاتب، مع تقييد إدارة التوثيق والمستخدمين للمشرف.</li>
  <li>كتابة المحتوى بصيغة Markdown، مع تنظيف محتوى التوثيق قبل عرضه.</li>
  <li>رفع صور المقالات وتحويلها إلى WebP وتحجيمها، وإدارة ملفات الوسائط عبر تخزين Laravel.</li>
  <li>إنشاء روابط slug للمحتوى، وتوفير خريطة موقع XML.</li>
  <li>صفحات ثابتة ونموذج للتواصل عبر البريد الإلكتروني.</li>
</ul>

<h2 dir="rtl" align="right">التقنيات والمتطلبات</h2>

<ul dir="rtl" align="right">
  <li>PHP 8.3 أو أحدث، وComposer.</li>
  <li>Laravel 13.</li>
  <li>MySQL أو MariaDB.</li>
  <li>Node.js وnpm لبناء ملفات الواجهة باستخدام Vite.</li>
  <li>امتداد GD في PHP مع دعم WebP لمعالجة صور المقالات.</li>
</ul>

<h2 dir="rtl" align="right">التشغيل محليًا</h2>

<p dir="rtl" align="right">استنسخ المستودع وثبّت اعتماديات PHP وJavaScript:</p>

```bash
git clone https://github.com/Mido-Anwar/php_bel_araby.git
cd php_bel_araby
cp .env.example .env
composer install
npm ci
```

<p dir="rtl" align="right">أنشئ قاعدة بيانات، ثم حدّث ملف <code dir="ltr">.env</code> بإعدادات قاعدة البيانات (<code dir="ltr">DB_*</code>) ورابط التطبيق (<code dir="ltr">APP_URL</code>). قبل تشغيل البذر الأولي، اضبط بيانات المشرف ومسار تسجيل الدخول الخاص به:</p>

```dotenv
ADMIN_EMAIL=admin@example.com
ADMIN_PASSWORD=replace-with-a-strong-password
ADMIN_LOGIN_PATH=secure-admin-portal-8f6c2a
```

<p dir="rtl" align="right">غيّر القيم التجريبية إلى قيم خاصة وآمنة، ولا تشارك ملف <code dir="ltr">.env</code>. ينشئ البذر الأولي دور المشرف والمستخدم المحدد في <code dir="ltr">ADMIN_EMAIL</code> و<code dir="ltr">ADMIN_PASSWORD</code>.</p>

<p dir="rtl" align="right">بعد إعداد البيئة وقاعدة البيانات، نفّذ:</p>

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

<p dir="rtl" align="right">افتح الرابط الذي يعرضه <code dir="ltr">php artisan serve</code>. أثناء تطوير الواجهة، يمكنك تشغيل Vite في نافذة طرفية منفصلة باستخدام:</p>

```bash
npm run dev
```

<h2 dir="rtl" align="right">الاختبارات</h2>

```bash
php artisan test
```

<h2 dir="rtl" align="right">ملاحظات</h2>

<ul dir="rtl" align="right">
  <li>إعدادات البريد الإلكتروني في <code dir="ltr">.env</code> مطلوبة لإرسال رسائل نموذج التواصل.</li>
  <li>ملفات الوسائط العامة تُخزّن على قرص <code dir="ltr">public</code>؛ نفّذ <code dir="ltr">php artisan storage:link</code> لإتاحتها عبر الموقع.</li>
</ul>

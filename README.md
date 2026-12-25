# Future Builders: University Information Portal

<!--
بناة المستقبل: منصة معلومات عن الجامعات
-->

[![Tests](https://github.com/Mainalashram/FutureBuilders-University-Portal/actions/workflows/tests.yml/badge.svg)](https://github.com/Mainalashram/FutureBuilders-University-Portal/actions/workflows/tests.yml)

<!--
شارة الاختبارات: تظهر خضراء على جيت هاب عندما تنجح كل الاختبارات
-->

A portal for international students who want to study in Türkiye: universities, the YÖS and SAT exams, registration dates and articles, in English, Turkish and Arabic.

It is my graduation project in computer engineering, and the enhanced version (V2) of my [first site with the MERN stack](https://github.com/Mainalashram/mern-educational-auth).

<!--
منصة للطلاب الدوليين الراغبين في الدراسة في تركيا: الجامعات وامتحانا اليوس والسات ومواعيد التسجيل والمقالات
بالإنجليزية والتركية والعربية
وهي مشروع تخرجي في هندسة الحاسوب، والنسخة المطوّرة من موقعي الأول
-->

| | |
|---|---|
| ![The home page in English](docs/images/home.webp) | ![The state universities in Turkish](docs/images/universities.webp) |
| ![A university in Arabic](docs/images/arabic.webp) | ![Three pages on a phone](docs/images/phones.webp) |

<!--
أربع صور: الصفحة الرئيسية بالإنجليزية، والجامعات الحكومية بالتركية، وصفحة جامعة بالعربية، وثلاث صفحات على الهاتف
-->

## Features

- State and private universities with their logo, teaching languages, accepted exams, requirements, dates and links
- A YÖS schedule that works out by itself whether a registration is still ahead, open or closed
- Three complete languages. Arabic runs from right to left, and every language has its own articles and news
- Accounts: registration, login, a new password by e-mail, changing and deleting your own account
- A contact form. Its messages arrive in the area of the administrator
- Administrators add, change and delete universities and articles on the site itself
- Usable on a phone, with the keyboard and with reduced motion

<!--
المزايا
1. جامعات حكومية وخاصة مع الشعار ولغات التدريس والامتحانات المقبولة والشروط والمواعيد والروابط
2. جدول مواعيد اليوس يعرف وحده إن كان التسجيل قادمًا أو مفتوحًا أو مغلقًا
3. ثلاث لغات كاملة، والعربية من اليمين إلى اليسار، ولكل لغة مقالاتها وأخبارها
4. الحسابات: التسجيل والدخول وكلمة سر جديدة بالبريد وتعديل الحساب وحذفه
5. نموذج تواصل تصل رسائله إلى قسم المدير
6. يضيف المدير الجامعات والمقالات ويعدّلها ويحذفها من الموقع نفسه
7. يعمل على الهاتف وبلوحة المفاتيح ومع تقليل الحركة
-->

## How it grew

| Year | Step |
|---|---|
| 2020 | The first site, with MongoDB, Express, React and Node.js |
| 2023 | A new start with Laravel: MVC structure, MySQL and the pages for universities and exams |
| 2026 | One layout for all pages, working accounts and forms, three languages, an area for administrators and automatic tests |

<!--
كيف تطوّر المشروع
1. الموقع الأول بتقنيات أخرى
2. بداية جديدة مع لارافيل: بنية منظمة وقاعدة بيانات وصفحات الجامعات والامتحانات
3. قالب واحد لكل الصفحات، وحسابات ونماذج تعمل، وثلاث لغات، وقسم للمدير، واختبارات تلقائية
-->

## Run it

You need PHP 8.1 or newer with [Composer](https://getcomposer.org), and MySQL.

<!--
التشغيل: تلزم لغة البرمجة مع مدير مكتباتها، وقاعدة بيانات
-->

```bash
git clone https://github.com/Mainalashram/FutureBuilders-University-Portal.git
cd FutureBuilders-University-Portal
composer install
php -r "copy('.env.example', '.env');"
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Open http://127.0.0.1:8000. When the database does not exist yet, the command `migrate` offers to create it. Its name and password are in the file `.env`.

<!--
الأوامر بالترتيب: نسخ المشروع، والدخول إلى مجلده، وتثبيت المكتبات، وإنشاء ملف الإعدادات، وإنشاء المفتاح
ثم إنشاء الجداول وملؤها ببيانات أولية، ثم تشغيل الموقع
إن لم تكن قاعدة البيانات موجودة فسيعرض عليك الأمر إنشاءها، واسمها وكلمة سرها في ملف الإعدادات
-->

**Without MySQL:** write `DB_CONNECTION=sqlite` in `.env` and delete the line `DB_DATABASE`. Everything is then kept in one file.

<!--
بدون خادم قاعدة بيانات: غيّر السطر الأول واحذف الثاني، فتُحفظ كل البيانات في ملف واحد
-->

**Administrator:** register on the site, then give the account its rights:

```bash
php artisan user:admin you@example.com
```

On the computer of a developer, `--seed` also creates two sample accounts. They are in [`DatabaseSeeder.php`](database/seeders/DatabaseSeeder.php).

<!--
المدير: أنشئ حسابًا على الموقع ثم امنحه الصلاحية بهذا الأمر مع بريده
وعلى حاسوب المطوّر يُنشأ حسابان للتجربة أيضًا، وهما في الملف المذكور
-->

**E-mails:** at first they are only written into `storage/logs/laravel.log`. To send them for real, fill in the `MAIL_` lines in `.env`.

<!--
رسائل البريد: تُكتب في البداية داخل ملف السجل فقط، ولإرسالها فعلًا املأ أسطر البريد في ملف الإعدادات
-->

## How it works

- **Universities.** [`UniversityController`](app/Http/Controllers/UniversityController.php) fills the four lists, the schedule and the form. [`UniversityRequest`](app/Http/Requests/UniversityRequest.php) checks what the administrator typed: a deadline cannot come before the start, a link has to be a web address and a logo has to be a real picture.
- **Languages.** Every text is in [`lang`](lang). [`SetLocale`](app/Http/Middleware/SetLocale.php) takes the language that the visitor chose, or the one of their browser. A test compares the three languages text by text.
- **Accounts.** Passwords are saved only as a hash. Five wrong passwords stop the login for a minute, a changed password ends the sessions on other computers, and no page tells a stranger who has an account, except the registration form when an address is taken.
- **Rights.** One rule, `manage` in [`AuthServiceProvider`](app/Providers/AuthServiceProvider.php), protects everything that only an administrator may do. No form can set it.
- **Tests.** They open every page in every language and try every form, also with wrong and harmful input. GitHub runs them with SQLite and with MySQL. On your computer: `php artisan test`

<!--
كيف يعمل
1. الجامعات: ملف يملأ القوائم والجدول والنموذج، وملف يفحص ما كتبه المدير، فلا يسبق آخر يوم بداية التسجيل
   ويجب أن يكون الرابط عنوان موقع وأن يكون الشعار صورة حقيقية
2. اللغات: كل النصوص في مجلد واحد، وتُؤخذ اللغة التي اختارها الزائر أو لغة متصفحه، ويقارن اختبار اللغات الثلاث نصًا نصًا
3. الحسابات: تُحفظ بصمة كلمة السر فقط، وخمس محاولات خاطئة توقف الدخول دقيقة، وتغيير كلمة السر ينهي الجلسات على الحواسيب الأخرى
   ولا تكشف أي صفحة لغريب من يملك حسابًا، إلا نموذج التسجيل عندما يكون البريد مستخدمًا
4. الصلاحيات: قاعدة واحدة تحمي كل ما هو للمدير فقط، ولا يستطيع أي نموذج تغييرها
5. الاختبارات: تفتح كل صفحة بكل لغة وتجرّب كل نموذج حتى بمدخلات خاطئة وضارة، ويشغّلها جيت هاب على نوعين من قواعد البيانات
-->

## What comes next

- Filtering the universities that are recognised in a certain country, such as Kuwait or the UAE
- Following the fees and discounts of the private universities
- Confirming the e-mail address of a new account
- An address of its own for every language, so that search engines find all three

<!--
الخطوات القادمة
1. تصفية الجامعات المعترف بها في بلد معيّن، مثل الكويت أو الإمارات
2. متابعة رسوم الجامعات الخاصة وحسوماتها
3. تأكيد البريد الإلكتروني للحساب الجديد
4. عنوان خاص لكل لغة، لتجد محركات البحث اللغات الثلاث
-->

## Built with

PHP, Laravel 10, MySQL, Blade, Bootstrap 5.3. The login follows the structure of Laravel Breeze.

<!--
التقنيات المستخدمة، وبنية الدخول مأخوذة من حزمة لارافيل الجاهزة
-->

---
**Main Alashram** *Computer Engineer & Laravel Developer*

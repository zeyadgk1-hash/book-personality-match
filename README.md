# Book Personality Match

موقع ويب متكامل بيرشّح كتب بناءً على "شخصية القارئ". المستخدم بيجاوب على كويز (الأنواع المفضلة، الـ tropes، أسلوب القراءة، وتقييم كتب قرأها) والموقع بيحسب لكل كتاب نسبة توافق ويعرض أنسب الكتب.

A full-stack web app that recommends books based on a reader's personality quiz.

## التقنيات / Stack

| الطبقة | التقنية |
|---|---|
| Front-end | HTML5, CSS3 (responsive, dark mode), Vanilla JavaScript |
| Back-end | PHP 7.4+ (PDO), sessions, CSRF protection |
| Database | MySQL / MariaDB (12 جدول مترابط، Normalized) |

## التشغيل على XAMPP (خطوة بخطوة)

1. شغّل **Apache** و **MySQL** من XAMPP Control Panel.
2. انسخ فولدر `book-match` كامل إلى `C:\xampp\htdocs\`.
3. افتح **phpMyAdmin** (`http://localhost/phpmyadmin`) واعمل Import للملفات بالترتيب ده:
   1. `database/schema.sql` (بينشئ قاعدة `book_match` والجداول)
   2. `database/seed.sql` (38 كتاب + أنواع + مستخدمين + ريفيوز تجريبية)
4. (اختياري) لو المستخدم/الباسورد بتوع MySQL عندك مختلفين، عدّل `config/config.php`.
5. افتح: **http://localhost/book-match/**

على WAMP نفس الخطوات والفولدر بيكون `C:\wamp64\www\`.

## حسابات تجريبية

| الدور | الإيميل | الباسورد |
|---|---|---|
| Admin | `admin@bookmatch.test` | `Admin@123` |
| قارئ (عنده كويز جاهز) | `sara@example.com` | `Reader@123` |
| قارئ | `omar@example.com` | `Reader@123` |

أي حساب جديد تقدر تعمله من صفحة Sign up.

## المميزات

**للمستخدم**
- تسجيل / دخول / خروج، تعديل البروفايل، تغيير الباسورد، حذف الحساب.
- كويز من 4 خطوات: أنواع مفضلة، tropes، 5 أسئلة شخصية (السرعة، المزاج، العالم، العمق، العاطفة)، وتقييم كتب قرأها.
- تحديد "نوع القارئ" (The Adventurer, The Detective, The Romantic ...).
- توصيات مخصصة بنسبة توافق وأسباب الترشيح وشرح تفصيلي للدرجة، مع فلترة فورية بالنوع.
- تصفح الكتب مع بحث لحظي (AJAX) وفلاتر وترتيب وتقسيم صفحات.
- كتابة وتعديل وحذف تقييمات (CRUD كامل للـ reviews).

**للأدمن** (`/admin`)
- لوحة إحصائيات.
- CRUD كامل للكتب (مع الأنواع والـ tropes وقيم الشخصية)، والأنواع، والـ tropes.
- إدارة المستخدمين (تغيير الدور، حذف) ومراجعة/حذف التقييمات.

## خوارزمية التوصية

لكل كتاب بنحسب نسبة توافق من 0 لـ 100:

| العنصر | الوزن | المعنى |
|---|---|---|
| Genres | 30% | الأنواع اللي القارئ بيحبها |
| Tropes | 20% | الـ tropes المفضلة |
| Personality | 35% | قرب الكتاب من بروفايل القارئ في الأبعاد الخمسة |
| Community | 15% | متوسط تقييم القرّاء (مع smoothing) |

تقييمات القارئ نفسه بتعدّل النتيجة: كتاب قيّمه 4-5 نجوم بيزوّد وزن أنواعه وtropes بتاعته وبيقرّب بروفايله من الكتاب ده، والتقييم المنخفض بيعمل العكس. الكود في `includes/recommender.php`.

## هيكل المشروع

```
book-match/
├── index.php, books.php, book.php, quiz.php, recommendations.php,
│   login.php, register.php, logout.php, profile.php   ← Controllers (المنطق)
├── admin/            ← صفحات الأدمن
├── api/              ← endpoint للبحث اللحظي (JSON)
├── includes/         ← db, auth, helpers, validation, recommender
│   └── models/       ← الاستعلامات (users, books, reviews, taxonomy, preferences)
├── views/            ← قوالب العرض (HTML فقط)
├── assets/css, assets/js
├── config/config.php
└── database/schema.sql, seed.sql
```

المنطق (controllers + models) منفصل تمامًا عن العرض (views).

## الجداول

`users`, `books`, `genres`, `tropes`, `traits`, `book_genres`, `book_tropes`, `book_traits`, `user_genres`, `user_tropes`, `user_traits`, `reviews`

## الأمان

- كل الاستعلامات **Prepared Statements** (PDO).
- الباسوردات متشفّرة بـ `password_hash()` / `password_verify()`.
- حماية **CSRF** على كل الفورمات، و`htmlspecialchars` على كل المخرجات (XSS).
- `session_regenerate_id` عند تسجيل الدخول، وكوكيز `HttpOnly` + `SameSite`.
- تحقق من المدخلات في المتصفح (JS) **وفي السيرفر** (PHP).
- حماية من open redirect في صفحة الدخول.

## ملاحظات

- قبل نشر الموقع على سيرفر حقيقي غيّر `APP_DEBUG` إلى `false` في `config/config.php`.
- بيانات الكتب والتقييمات التجريبية عينة للعرض، وتقدر تعدّلها من لوحة الأدمن.
- إعادة استيراد `schema.sql` بتمسح الجداول وتنشئها من جديد.

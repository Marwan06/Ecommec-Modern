# دليل تشغيل Ecommec Modern ونشره مجانًا

## المعمارية بعد التعديل

- `frontend/`: تطبيق React الحالي للمتجر + واجهة React الجديدة للإدارة داخل `src/admin/`.
- `Backend/`: Laravel 12 مسؤول عن API وتسجيل الدخول وقواعد العمل وقاعدة البيانات.
- Docker يشغّل Laravel وReact على **نفس الدومين** لتفادي مشاكل Cookies بين دومينات مختلفة.
- Render يستضيف التطبيق، TiDB Cloud يستضيف MySQL، وCloudinary يحفظ صور المنتجات بصورة دائمة.

## تشغيل محلي

1. افتح `Backend/.env` محليًا (أنشئه من `.env.example` إن لم يكن موجودًا) وضع بيانات قاعدة البيانات المحلية.
2. داخل `Backend` شغّل `composer install` ثم `php artisan key:generate` ثم `php artisan serve`.
3. داخل `frontend` شغّل `npm ci` ثم `npm run dev`.
4. افتح المتجر على Vite، ولوحة الإدارة على `/admin`.
5. حسابات الإدارة تُقرأ من جدول `user` كما في قاعدة البيانات الحالية.

## تجهيز قاعدة البيانات

- أنشئ TiDB Cloud Starter instance واختر MySQL connection.
- أنشئ قاعدة باسم `laravel_dashboard` ثم استورد `laravel_dashboard.sql` إليها قبل تشغيل التطبيق.
- احتفظ باسم قاعدة البيانات والمضيف والمنفذ واسم المستخدم وكلمة المرور من صفحة Connect.
- لا تضع بيانات الاتصال في GitHub أو داخل ملفات React.

## نشر Render

1. ارفع المشروع إلى مستودع GitHub خاص (Private) بعد مراجعة الملفات الحساسة.
2. في Render اختر **New → Blueprint** واربط المستودع، أو أنشئ Web Service باستخدام Dockerfile الموجود في جذر المشروع.
3. اختر Free للتجربة.
4. أضف Environment Variables التالية في Render:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_KEY`: أنشئ مفتاحًا محليًا بالأمر `php artisan key:generate --show` بعد تثبيت Composer داخل Backend، ثم انسخ القيمة كاملة.
   - `APP_URL=https://YOUR-SERVICE.onrender.com`
   - `DB_CONNECTION=mysql`
   - `DB_HOST` و`DB_USERNAME` و`DB_PASSWORD` من TiDB، واترك `DB_DATABASE=laravel_dashboard`.
   - `DB_PORT=4000` (استخدم المنفذ الذي تعرضه صفحة اتصال TiDB إذا اختلف).
   - `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt`
   - `SESSION_DRIVER=file`, `SESSION_SECURE_COOKIE=true`, `SESSION_SAME_SITE=lax`
   - `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`
5. انشر التطبيق وانتظر اكتمال Docker build.

## حفظ الصور بشكل دائم

Render Free يستخدم نظام ملفات مؤقتًا؛ لذلك صور المنتجات التي تُرفع محليًا قد تختفي عند إعادة التشغيل أو النشر. أنشئ حساب Cloudinary مجاني، ثم أضف:

- `CLOUDINARY_CLOUD_NAME`
- `CLOUDINARY_API_KEY`
- `CLOUDINARY_API_SECRET`

عند وجود القيم الثلاث، سيرفع Laravel صور المنتجات إلى Cloudinary ويحفظ روابط الصور في عمود `products.img`. إذا تركتها فارغة، سيستخدم التخزين المحلي المؤقت.

## لوحة الإدارة

- الرابط: `/admin`
- تسجيل الدخول يتم باستخدام حساب موجود في جدول `user`.
- أقسام React: Overview, Products, Orders, Customers, Team Members, Offers, Reviews, Inventory, Analytics, Settings.
- Laravel Blade القديم محفوظ تحت مسارات `legacy-admin` كمرجع رجوع، ولم يعد هو واجهة لوحة الإدارة الأساسية.

## ملاحظات قبل متجر حقيقي

- Render Free يوقف الخدمة بعد 15 دقيقة بلا زيارات تقريبًا، وقد يستغرق أول طلب بعد ذلك نحو دقيقة.
- Render Free ليس مناسبًا لتشغيل متجر إنتاجي يعتمد عليه العملاء طوال الوقت.
- اختبر تسجيل الدخول، إنشاء طلب، تحديث حالة الطلب، رفع الصور، ومراجعة صلاحيات المستخدم قبل مشاركة الرابط.
- عند بدء الحاوية سيعمل `php artisan migrate --force` لتطبيق التعديلات الجديدة فقط؛ تأكد من استيراد ملف SQL أولًا.
- لا تشغّل `migrate:fresh` على قاعدة البيانات المستوردة؛ هذا الأمر قد يحذف بياناتك.

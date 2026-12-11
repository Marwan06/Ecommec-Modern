# ملخص التعديلات

## ما تم تطويره

1. إضافة لوحة إدارة React جديدة داخل `frontend/src/admin/` بتصميم Responsive وواجهة موحدة.
2. إضافة صفحات Overview وProducts وOrders وCustomers وTeam Members وOffers وReviews وInventory وAnalytics وSettings.
3. ربط صفحات الإدارة بـ Laravel عبر Admin API مع جلسات Laravel والتحقق من تسجيل الدخول.
4. إضافة عمليات عرض وإضافة وتعديل وحذف للمنتجات والعملاء وأعضاء الفريق والعروض والطلبات، وتحديث حالة الطلبات والمراجعات.
5. نقل مسارات لوحة Laravel القديمة إلى بادئة `legacy-admin` للاحتفاظ بها كمرجع، بينما `/admin` أصبح React.
6. توحيد روابط React API والصور لتعمل على نفس الدومين في الإنتاج، مع استمرار Vite proxy للتطوير المحلي.
7. إضافة رفع صور المنتجات إلى Cloudinary عند ضبط مفاتيحه، مع تخزين محلي احتياطي.
8. إضافة migration لتوسيع `products.img` إلى `LONGTEXT` حتى يستوعب روابط الصور الخارجية، وإضافة `remember_token` لجدول `user`.
9. إضافة Dockerfile وRender Blueprint وملفات إعداد الإنتاج.
10. إضافة دليل النشر `DEPLOYMENT_AR.md`.

## التقسيمة

لم يتم نقل Backend إلى مجلد جديد أو دمج frontend معه. بقيت المجلدات الأساسية `Backend/` و`frontend/` كما هي، وأضيفت الملفات المطلوبة فقط.

## ملفات مهمة أضيفت أو تغيرت

- `frontend/src/admin/AdminApp.jsx`
- `frontend/src/admin/admin.css`
- `Backend/app/Http/Controllers/AdminApiController.php`
- `Backend/routes/web.php`
- `Backend/app/Http/Middleware/EnsureNotCustomer.php`
- `Backend/database/migrations/2026_12_11_000001_expand_product_image_storage.php`
- `Backend/database/migrations/2026_12_11_000002_add_remember_token_to_admin_users.php`
- `Dockerfile`
- `docker/entrypoint.sh`
- `render.yaml`
- `.dockerignore`
- `.gitignore`
- `DEPLOYMENT_AR.md`

## فحوصات تمت

- فحص بناء الجملة لملفات PHP المعدلة وملفات PHP في Backend.
- فحص بناء الجملة JSX/JavaScript لكل ملفات `frontend/src`.
- لم يكتمل `npm ci` في بيئة العمل الحالية بسبب انتهاء مهلة الاتصال؛ لذلك يلزم تأكيد `npm run build` عند أول Docker deploy أو محليًا بعد تثبيت الحزم.

## تنبيه أمني

تم استبعاد `Backend/.env` وملف Cookies المحلي وسجلات الجلسات والـ logs وبيانات Git من النسخة المعدلة. لا ترفع أي ملف `.env` أو مفاتيح Cloudinary أو بيانات قاعدة البيانات إلى مستودع عام.

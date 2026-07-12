# Seeders — World Tech Gate

انسخ محتوى `database/seeders/` كامل فوق نفس المسار بمشروعك (استبدل `DatabaseSeeder.php` الموجود).

## الترتيب (مهم جدًا — DatabaseSeeder بيلتزم فيه تلقائيًا)

1. **CategorySeeder** — 5 فئات رئيسية + 2-4 فئات فرعية لكل وحدة (٥ Root + Children).
2. **UserSeeder** — أدمن ثابت (`admin@worldtechgate.test`) + 10 موردين approved (بتقييمات) + 3 pending + 2 rejected
   (كل مورد بمستنداته)، + 15 مشتري approved + 5 pending.
3. **RequestOfferSeeder** — لكل مشتري موثّق: 1-3 طلبات RFQ بحالات متنوعة (draft/published/closed/cancelled)،
   والطلبات المنشورة/المغلقة بتاخد 1-4 عروض من موردين موثّقين عشوائيًا.
4. **DealSeeder** — من الطلبات اللي عندها عروض، ~60% بتتحول لصفقة فعلية: يقبل عرض واحد، البقية ترفض،
   الطلب يقفل، وبتتوزع الصفقات على كل الحالات (awaiting_contract/in_progress/delivered/completed/disputed)
   + عقود NDA موقّعة + عقد تنفيذ بحالة مناسبة + تقييم لكل صفقة completed.
5. **IntegrationSettingSeeder** — 4 إعدادات تكامل (accounting+sms × sandbox+production)، وهو أقصى عدد ممكن
   بسبب `unique(['service_type','environment'])`.

## تشغيل

```bash
php artisan db:seed
```

أو لو بدك تبدأ من قاعدة نضيفة بالكامل:

```bash
php artisan migrate:fresh --seed
```

## ⚠️ نقطة أساسية: الحقول المحسوبة مُحدَّثة يدويًا هون فقط

بما إن الـ **Observers** لسا ما اتبنت (بند معلّق رقم 6 بالملخص الأصلي)، الـ Seeders هون بتحدّث يدويًا
وبشكل صريح داخل الكود نفسه:
- `requests.offers_count`
- `buyer_profiles.total_requests`
- `buyer_profiles.total_deals_completed`
- `supplier_profiles.average_rating` و `total_evaluations`

**هذا التحديث بيصير مرة وحدة وقت الـ seeding بس.** أي عملية إنشاء/تعديل/حذف لاحقة (offer جديد، deal جديد،
تقييم جديد...) من خلال التطبيق نفسه **مش رح تحدّث هالحقول تلقائيًا** لحد ما نبني الـ Observers فعليًا —
دي نفس المشكلة الأصلية المذكورة بالملخص، الـ seeding بس بيعطيك صورة صحيحة وقت التوليد.

## ملاحظة عن الأدوار (Spatie Permission)

الـ Seeders هون **ما بتستخدم `->assignRole()` أو أي استدعاء من Spatie** عمدًا، لتجنّب أي خطأ لو جداول
الصلاحيات (`roles`, `permissions`, `model_has_roles`...) لسا ما اتعملها migrate عندك. لو خلّصتهم، تقدر
تضيف بسهولة بعد إنشاء الأدمن مثلًا:
```php
$admin->assignRole('admin'); // بعد ما تنشئ الدور نفسه أولًا
```

## بيانات تسجيل الدخول للأدمن

```
Email: admin@worldtechgate.test
Password: password   (نفس الباسورد الافتراضي لكل مستخدمي UserFactory)
```

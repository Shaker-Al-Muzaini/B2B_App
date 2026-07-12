# Factories — World Tech Gate

12 Factory كاملة تحت `database/factories/`. انسخهم فوق نفس المسار بمشروعك.

## نقاط مهمة لازم تنتبهلها

### 1. `RequestFactory` استثناء بالاسم
اسم الملف `RequestFactory.php` بس الكلاس بيربط صراحة بموديل `App\Models\Request` عبر:
```php
protected $model = Request::class;
```
هذا ضروري لأن Laravel بشكل افتراضي بيحاول يخمّن اسم الموديل من اسم الفactory (`Request` → `App\Models\Request`)
وده صحيح أصلاً هون، بس حطيتها صراحة تفاديًا لأي التباس مع `Illuminate\Http\Request`.

### 2. Factories بتنشئ سجلات مترابطة فعليًا (Deal, Evaluation)
`DealFactory` و `EvaluationFactory` ما بيستخدموا lazy factory عادي للعلاقات، لأنه لازم:
- `Deal.buyer_profile_id` == `Deal.request.buyer_profile_id`
- `Deal.supplier_profile_id` == `Deal.offer.supplier_profile_id`
- نفس الشي بالنسبة لـ `Evaluation` (لازم تتطابق مع الـ `deal` المرتبط فيها)

لهيك جوّه `definition()` بيتم عمل `->create()` مباشرة للـ Request/Offer/Deal الأساسيين، بدل الاعتماد
على `SomeModel::factory()` وحده (اللي بيولّد IDs عشوائية غير مرتبطة ببعض).

**تنبيه أداء**: هذا يعني `Deal::factory()->count(100)->create()` رح ينشئ فعليًا 100 request + 100 offer
كمان (مش بس 100 deal) — طبيعي ومقصود عشان الاتساق، بس خذها بالحسبان لو عملت seeding لعدد كبير.

### 3. أمثلة استخدام سريعة
```php
// مستخدم مورد موثّق
User::factory()->supplier()->create();

// عرض تم قبوله
Offer::factory()->accepted()->create();

// صفقة مكتملة (بتجهّز تلقائيًا request + offer مرتبطين ومتّسقين)
Deal::factory()->completed()->create();

// تقييم مخفي على صفقة مكتملة جديدة
Evaluation::factory()->hidden()->create();

// عقد NDA موقّع بالكامل
Contract::factory()->nda()->fullySigned()->create();

// إعداد تكامل SMS في بيئة الإنتاج
IntegrationSetting::factory()->sms()->production()->create();
```

### 4. غير مُغطّى فعليًا (تركته يدويًا لأنه يعتمد على قرار عملي)
- `unique(['request_id','supplier_profile_id'])` بجدول `offers` — الـ factory ما بيتفادى التكرار تلقائيًا،
  فلو استخدمت `Offer::factory()->count(N)->create()` لنفس الـ request بشكل متكرر ممكن يصير conflict.
  عند الحاجة لعدة عروض على نفس الطلب، مرّر `supplier_profile_id` مختلف يدويًا لكل عرض.
- `unique(['service_type','environment'])` بجدول `integration_settings` — نفس الملاحظة، أقصى عدد منطقي
  هو 4 صفوف (2 service_type × 2 environment) بدون تكرار.

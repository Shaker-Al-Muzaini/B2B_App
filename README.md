<h1 align="center">
  <img src="./docs/images/11.png" alt="B2B Link" width="100%"/>
</h1>

<h1 align="center">✨ B2B Link – منصة التعاقدات الرقمية B2B التقنية</h1>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>
  <img src="https://img.shields.io/badge/Vue.js-3.x-4FC08D?style=for-the-badge&logo=vuedotjs&logoColor=white"/>
  <img src="https://img.shields.io/badge/TypeScript-5.x-3178C6?style=for-the-badge&logo=typescript&logoColor=white"/>
  <img src="https://img.shields.io/badge/Inertia.js-3.x-9553E9?style=for-the-badge&logo=inertia&logoColor=white"/>
  <img src="https://img.shields.io/badge/TailwindCSS-4.x-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white"/>
  <img src="https://img.shields.io/badge/SQLite-Database-003B57?style=for-the-badge&logo=sqlite&logoColor=white"/>
</p>

<p align="center">
  منصة تعاقدات B2B متكاملة لربط الشركات بمزودي الخدمات التقنية، مبنية على <strong>Laravel 13</strong> و <strong>Vue 3 (Inertia.js)</strong> لدعم المنافسات، العروض، وتوقيع اتفاقيات السرية (NDA) والعقود رقمياً.
</p>

---

## 📸 لقطات المنصة (Screenshots)

### 🏠 الصفحة الرئيسية (Homepage)

![Homepage](./docs/images/11.png)

---

### 📊 لوحة تحكم مزود الخدمة (Supplier Dashboard)

![Supplier Dashboard](./docs/images/14.png)

---

### 🏢 لوحة تحكم المشتري (Buyer Dashboard)

![Buyer Dashboard](./docs/images/12.png)

---

### 📋 إدارة طلبات التسعير (RFQs Management)

![RFQs Management](./docs/images/13.png)

---

## 🚀 المميزات الرئيسية

| الميزة                         | الوصف                                                                                                       |
| ------------------------------ | ----------------------------------------------------------------------------------------------------------- |
| 💼 **Multi-role System**       | نظام مخصص لكل دور بخصائص كاملة: لوحة المشتري (Buyer) ولوحة المزود (Supplier).                               |
| 📋 **RFQs & Proposals**        | طرح طلبات التسعير (RFQs) وتلقي عروض الأسعار من المزودين المعتمدين والمنافسة عليها.                          |
| 🛡️ **Digital NDA & Contracts** | توقيع رقمي إلزامي لاتفاقيات عدم الإفصاح (NDA) وعقود الخدمة لحماية سرية البيانات والملكية الفكرية.           |
| 📂 **Verification Process**    | نظام توثيق متكامل للمزودين يتضمن رفع مستندات الشركة (السجل التجاري، الرقم الضريبي) لمراجعتها وتفعيل الحساب. |
| 🔗 **Integrations (API)**      | تكامل جاهز لربط الأنظمة الخارجية والمحاسبية وإرسال إشعارات SMS عبر أنظمة المحاسبة والرسائل.                 |
| 🔒 **Auth & Passkeys**         | نظام حماية قوي للمصادقة يدعم Passkeys والمصادقة ثنائية العوامل (2FA) عبر Fortify.                           |
| ⚡ **Vite + Inertia.js**       | تجربة تطبيق أحادي الصفحة (SPA) فائقة السرعة مع الحفاظ على أمان وقوة Laravel.                                |

---

## 🏗️ الهيكل البرمجي للمشروع (Architecture)

يعتمد التطبيق على معمارية Laravel الكلاسيكية المنظمة والمقسمة للواجهات باستخدام Inertia.js و Vue 3:

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Settings/
│   │   │   ├── ProfileController.php   # إعدادات الملف الشخصي
│   │   │   └── SecurityController.php  # الأمان والـ Passkeys والـ 2FA
│   │   ├── BuyerController.php         # لوحة تحكم المشتري وإدارة طلباته
│   │   ├── CategoryController.php      # إدارة أقسام وفئات الخدمات التقنية
│   │   ├── MainPagesController.php     # الصفحات العامة (الرئيسية، حول، خدماتنا)
│   │   └── SupplierController.php      # لوحة المزود وتقديم العروض وتوقيع العقود
│   └── Middleware/
│       └── EnsureUserHasRole.php       # وسيط التحقق من نوع حساب المستخدم (role)
│
└── Models/
    ├── User.php               # بيانات المستخدم الأساسية والمصادقة
    ├── BuyerProfile.php       # ملف المشتري والتفاصيل الضريبية والتجارية
    ├── SupplierProfile.php    # ملف المورد وبيانات الاعتماد والتصنيف
    ├── SupplierDocument.php   # المستندات الرسمية المرفوعة للتوثيق
    ├── Category.php           # تصنيفات المشاريع والخدمات التقنية
    ├── Request.php            # طلبات التسعير (RFQs) المنشورة
    ├── Offer.php              # عروض الأسعار (Quotes) المقدمة من الموردين
    ├── Deal.php               # الصفقات المبرمة بين المشتري والمورد
    ├── Contract.php           # عقود التنفيذ الرسمية وحالة التوقيع
    ├── NdaSignature.php       # سجل توقيع اتفاقية عدم الإفصاح رقمياً
    ├── Evaluation.php         # تقييمات صفقات الموردين بعد الاكتمال
    └── IntegrationSetting.php  # إعدادات ربط المحاسبة و الـ SMS
```

---

## 🗃️ نماذج قاعدة البيانات (Database Schema)

```
users (المستخدمين)
├── id, name, email, password, account_type (supplier|buyer|admin)
├── phone, phone_verified, status (pending|active|suspended)
└── two_factor_secret, passkeys...

buyer_profiles (ملفات المشترين)
├── id, user_id → users.id
├── company_name, cr_number, vat_number
└── total_requests, total_deals_completed

supplier_profiles (ملفات الموردين)
├── id, user_id → users.id, category_id → categories.id
├── company_name, commercial_registration, national_id
└── verification_status (draft|pending|approved|rejected), average_rating

supplier_documents (مستندات الموردين للتوثيق)
├── id, supplier_profile_id → supplier_profiles.id
└── file_path, original_name, status (pending|approved|rejected)

requests (طلبات التسعير - RFQs)
├── id, buyer_profile_id → buyer_profiles.id, category_id → categories.id
├── title, description, reference_no, budget_min, budget_max
└── offers_deadline, status (draft|active|closed|cancelled), offers_count

offers (عروض الأسعار)
├── id, supplier_profile_id → supplier_profiles.id, request_id → requests.id
└── price, duration_days, notes, status (pending|accepted|rejected)

deals (الصفقات)
├── id, buyer_profile_id, supplier_profile_id, request_id, offer_id
└── deal_price, final_deadline, status (awaiting_contract|in_progress|delivered|completed|disputed)

contracts (العقود)
├── id, deal_id → deals.id
└── reference_no, file_path, status (draft|signed_by_buyer|signed_by_supplier|fully_signed)
```

---

## 🛠️ التقنيات المستخدمة

### الخلفية (Backend)

| التقنية                       | الإصدار | الغرض                                      |
| ----------------------------- | ------- | ------------------------------------------ |
| **PHP**                       | 8.3+    | لغة البرمجة الأساسية                       |
| **Laravel**                   | 13.x    | إطار العمل الرئيسي                         |
| **Laravel Fortify**           | 1.37+   | المصادقة وإدارة الجلسات والأمان و Passkeys |
| **Inertia.js (Laravel)**      | 3.x     | الجسر لربط Laravel بـ Vue                  |
| **Spatie Laravel Permission** | 8.3+    | إدارة الصلاحيات والأدوار الإضافية          |
| **Laravel Wayfinder**         | 0.1+    | إنشاء مسارات ديناميكية Type-safe           |
| **SQLite**                    | —       | قاعدة البيانات الافتراضية للتطوير          |
| **Pest PHP**                  | 4.7+    | إطار اختبار برمجيات أوتوماتيكي             |

### الواجهة (Frontend)

| التقنية              | الإصدار | الغرض                                                          |
| -------------------- | ------- | -------------------------------------------------------------- |
| **Vue.js**           | 3.5+    | إطار العمل الرئيسي لبناء الواجهات بالـ Composition API         |
| **TypeScript**       | 5.x     | توفير الأمان وتصحيح الأخطاء أثناء التطوير                      |
| **Inertia.js (Vue)** | 3.0+    | تجربة تطبيق أحادي الصفحة (SPA) بدون واجهة برمجة تطبيقات منفصلة |
| **Tailwind CSS**     | 4.x     | مكتبة تنسيق العناصر وتصميم الواجهات                            |
| **Reka UI (Radix)**  | 2.9+    | مكونات UI سهلة التخصيص والوصول                                 |
| **Lucide Vue**       | 1.17+   | الأيقونات المستخدمة في الواجهة                                 |
| **Vite**             | 8.x     | أداة البناء وتجميع الأكواد البرمجية                            |
| **Vue Sonner**       | 2.0+    | نظام التنبيهات والإشعارات الفورية                              |

---

## 📦 التثبيت والتشغيل

### الخطوات الأساسية للتثبيت

```bash
# 1. نسخ المستودع والدخول للمجلد
git clone https://github.com/Shaker-Al-Muzaini/B2B_App.git
cd B2B_App

# 2. تثبيت الحزم والمكونات البرمجية للباك إند والفرونت إند
composer install
npm install

# 3. إعداد البيئة
cp .env.example .env
php artisan key:generate

# 4. إعداد قاعدة البيانات وتهيئة الجداول (SQLite)
touch database/database.sqlite
php artisan migrate:fresh --seed

# 5. تشغيل خادم التطوير (Laravel + Vite معاً)
composer run dev
```

### بيانات تسجيل الدخول الافتراضية للتجربة

- **حساب مسؤول النظام (Admin):**
    - **البريد الإلكتروني:** `admin@b2blink.test`
    - **كلمة المرور:** `password`
- **حساب مزود الخدمة (Supplier):**
    - **البريد الإلكتروني:** `crist.yoshiko@example.org` (أو أي بريد مولد في `UserSeeder`)
    - **كلمة المرور:** `password`
- **حساب مشتري (Buyer):**
    - **البريد الإلكتروني:** `dietrich.erika@example.net` (أو أي بريد مولد في `UserSeeder`)
    - **كلمة المرور:** `password`

---

<p align="center">
  صُنع بـ ❤️ لتمكين الأعمال باستخدام Laravel 13 + Vue 3
</p>

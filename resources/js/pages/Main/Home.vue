<template>
    <Head>
        <title>B2B Link | منصة تعاقدات B2B التقنية</title>
        <meta name="description" content="منصة B2B Link تربط الشركات بمزودي الخدمات التقنية: اطرح مشاريعك، قارن العروض، وقّع عقود NDA رقمياً، واربط أنظمتك عبر API." />
    </Head>

    <!-- قسم الـ Hero مع خلفيات ديناميكية متحركة -->
    <section class="relative bg-white overflow-hidden border-b border-slate-100">
        <!-- شبكة الخلفية -->
        <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(#e5e7eb_1px,transparent_1px)] [background-size:16px_16px] opacity-40 pointer-events-none"></div>

        <!-- الكرات المضيئة المتحركة في الخلفية (Glow Effects) -->
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-blue-100/70 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-pulse-slow"></div>
        <div class="absolute top-1/2 left-1/3 w-72 h-72 bg-purple-100/50 rounded-full mix-blend-multiply filter blur-3xl opacity-60 animate-pulse-slow" style="animation-delay: 2s;"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32 relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <!-- النص والـ CTAs -->
            <div class="max-w-2xl transform transition-all duration-700 translate-y-0 opacity-100">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-50 border border-blue-100 text-blue-700 text-xs font-bold mb-6 animate-fade-in">
                    <span class="w-2 h-2 rounded-full bg-blue-600 animate-ping"></span>
                    منصة B2B المعتمدة لتعاقدات التقنية
                </div>
                <h1 class="text-4xl lg:text-5xl xl:text-6xl font-black text-slate-900 leading-[1.3] tracking-tight">
                    أدر تعاقداتك التقنية <br />
                    <span class="bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">بأمان وموثوقية</span>
                </h1>
                <p class="mt-6 text-lg text-slate-600 leading-relaxed font-semibold">
                    منصة متكاملة تربط الشركات بمزودي الخدمات التقنية. اطرح مشاريعك، قارن العروض، وقّع عقود الـ NDA رقمياً، واربط أنظمتك عبر الـ API بكل سهولة.
                </p>
                <div class="mt-10 flex flex-wrap gap-4">
                    <!-- ربط الزرار بنوع الحساب (Buyer) ليفتح صفحة التسجيل على البطاقة المناسبة -->
                    <Link href="/register?type=buyer" class="group px-8 py-4 bg-blue-600 text-white font-bold text-lg rounded-xl hover:bg-blue-700 shadow-xl shadow-blue-600/20 hover:shadow-blue-600/40 hover:-translate-y-1 transition-all duration-300 flex items-center gap-2">
                        ابدأ كمشتري
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 rotate-180 transform group-hover:translate-x-1 transition-transform duration-300" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                    </Link>
                    <!-- ربط الزرار بنوع الحساب (Supplier) -->
                    <Link href="/register?type=supplier" class="px-8 py-4 bg-white text-slate-700 border-2 border-slate-200 font-bold text-lg rounded-xl hover:border-blue-600 hover:text-blue-600 hover:-translate-y-1 transition-all duration-300">
                        سجل كمزود خدمة
                    </Link>
                </div>
            </div>

            <!-- المجسم التخيلي الثلاثي الأبعاد العائم (Floating 3D Mockup) -->
            <div class="relative hidden lg:block perspective-1000">
                <div class="bg-white rounded-2xl shadow-[0_20px_50px_rgba(15,23,42,0.08)] border border-slate-100 p-6 animate-float hover:pause transition-all duration-500 hover:rotate-0 hover:scale-[1.02] hover:shadow-[0_30px_60px_rgba(15,23,42,0.15)]">

                    <div class="flex items-center justify-between border-b border-slate-100 pb-5 mb-5">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold shadow-md font-sans transform hover:rotate-12 transition-transform">
                                ST
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-slate-800">شركة الحلول الذكية</h3>
                                <p class="text-xs text-slate-500 font-semibold mt-0.5">مشروع تطوير نظام ERP</p>
                            </div>
                        </div>
                        <div class="flex flex-col items-end gap-2">
                            <div class="px-3 py-1.5 bg-green-50 text-green-600 text-[10px] font-bold rounded-full border border-green-200 flex items-center gap-1.5 shadow-sm animate-pulse">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                تم توقيع NDA
                            </div>
                            <span class="text-[10px] text-slate-400 font-sans font-bold">#RFQ-8992</span>
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <div class="flex justify-between text-xs mb-2">
                                <span class="font-bold text-slate-700">مرحلة التعاقد والربط</span>
                                <span class="text-blue-600 font-bold font-sans">75%</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-blue-500 to-indigo-600 w-3/4 rounded-full relative">
                                    <div class="absolute inset-0 bg-white/20 w-full moving-glow"></div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-blue-50/30 rounded-xl border border-blue-100/70 p-4 hover:bg-blue-50 transition-colors duration-300">
                                <p class="text-[10px] text-blue-600 font-bold mb-1">قيمة العرض المعتمد</p>
                                <p class="text-xl font-black text-slate-800 font-sans">$12,500</p>
                            </div>
                            <div class="bg-slate-50 rounded-xl border border-slate-100 p-4 hover:bg-slate-100 transition-colors duration-300">
                                <p class="text-[10px] text-slate-500 font-bold mb-1">المدة الزمنية للتنفيذ</p>
                                <p class="text-xl font-black text-slate-800">45 يوم</p>
                            </div>
                        </div>

                        <div class="bg-slate-50 rounded-xl border border-slate-100 p-3 flex items-center justify-between group/item">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-white rounded-lg border border-slate-200 shadow-sm flex items-center justify-center text-purple-600 group-hover/item:scale-110 group-hover/item:text-purple-700 transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                                </div>
                                <div>
                                    <p class="text-xs font-bold text-slate-800">ربط نظام المحاسبة</p>
                                    <p class="text-[10px] text-slate-500 font-semibold mt-0.5">جاهز للتفعيل عبر API</p>
                                </div>
                            </div>
                            <button class="px-4 py-2 bg-white border border-slate-200 text-xs font-bold text-slate-700 hover:text-white hover:bg-purple-600 hover:border-purple-600 rounded-lg shadow-sm transition-all duration-300">
                                إدارة الربط
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم الأرقام والإحصائيات مع تأثيرات تفاعلية -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-20">
        <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 grid grid-cols-1 md:grid-cols-3 gap-8 text-center divide-y md:divide-y-0 md:divide-x md:divide-x-reverse divide-slate-100">
            <div class="hover:scale-105 transition-transform duration-300 py-4 md:py-0">
                <!-- تم استخدام ?? بدل || لتفادي إخفاء القيمة الحقيقية 0 -->
                <p class="text-4xl font-black text-blue-600 font-sans tracking-tight">{{ stats?.total_suppliers ?? '500+' }}</p>
                <p class="text-slate-500 font-bold mt-2">مزود خدمة موثق</p>
            </div>
            <div class="hover:scale-105 transition-transform duration-300 py-4 md:py-0">
                <p class="text-4xl font-black text-blue-600 font-sans tracking-tight">{{ stats?.active_rfqs ?? '1,200+' }}</p>
                <p class="text-slate-500 font-bold mt-2">طلب تسعير ناجح</p>
            </div>
            <div class="hover:scale-105 transition-transform duration-300 py-4 md:py-0">
                <p class="text-4xl font-black text-green-500 font-sans tracking-tight">100%</p>
                <p class="text-slate-500 font-bold mt-2">تعاقدات محمية بـ NDA</p>
            </div>
        </div>
    </section>

    <!-- قسم شركاء النجاح -->
    <section class="py-16 bg-white border-b border-slate-100 mt-16 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-8">الشركات والجهات التي تثق بمنصتنا</p>
            <div class="flex flex-wrap justify-center items-center gap-12 opacity-50 grayscale hover:grayscale-0 transition-all duration-500">
                <span class="text-2xl font-black text-slate-300 font-sans hover:text-blue-600 transition-colors">TechCorp</span>
                <span class="text-2xl font-black text-slate-300 font-sans hover:text-blue-600 transition-colors">GlobalNet</span>
                <span class="text-2xl font-black text-slate-300 font-sans hover:text-blue-600 transition-colors">CloudSync</span>
                <span class="text-2xl font-black text-slate-300 font-sans hover:text-blue-600 transition-colors">SmartData</span>
                <span class="text-2xl font-black text-slate-300 font-sans hover:text-blue-600 transition-colors">PayGate</span>
            </div>
        </div>
    </section>

    <!-- قسم القطاعات التقنية بتأثير Hover مميز -->
    <section class="py-24 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <h2 class="text-3xl font-black text-slate-900">القطاعات التقنية المتاحة</h2>
                    <p class="text-slate-500 font-semibold mt-2">اختر الفئة الأنسب لمتطلباتك واطرح مشروعك للمنافسة.</p>
                </div>
                <Link href="/resources/js/pages/Main/Services" class="group hidden md:inline-flex items-center text-sm font-bold text-blue-600 hover:text-blue-800 transition-colors">
                    عرض كل القطاعات <span class="mr-1 group-hover:translate-x-[-4px] transition-transform">←</span>
                </Link>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div v-for="category in topCategories" :key="category.id" class="group bg-white p-6 rounded-2xl shadow-sm border border-slate-100 hover:border-blue-300 hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300">
                    <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-2xl mb-4 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                        {{ category.icon || '✦' }}
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ category.name }}</h3>
                    <p class="text-sm text-slate-500 font-semibold mt-3 line-clamp-2 leading-relaxed">{{ category.description || 'تصفح أفضل مزودي الخدمات والشركات المعتمدة في هذا القطاع التقني.' }}</p>
                </div>

                <!-- حالة "لا توجد قطاعات" منفصلة عن حالة التحميل -->
                <div v-if="topCategories && topCategories.length === 0" class="col-span-3 text-center py-12 text-slate-400 font-bold">
                    لا توجد قطاعات متاحة حالياً.
                </div>
            </div>
        </div>
    </section>

    <!-- قسم الميزات مع تأثيرات تحويم وتفاعل الأيقونات (Group Hover) -->
    <section class="py-24 bg-white border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-3xl font-black text-slate-900">لماذا B2B Link؟</h2>
                <p class="text-slate-500 mt-4 text-lg font-semibold">دورة عمل مؤتمتة تجمع بين إدارة الطلبات، الحماية القانونية، والربط البرمجي الشامل.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- ميزة 1 -->
                <div class="bg-[#F8FAFC] p-8 rounded-2xl border border-slate-100 hover:bg-white hover:border-blue-300 hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                        <svg class="w-7 h-7 transform group-hover:rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-blue-600 transition-colors">إدارة الـ RFQs بذكاء</h3>
                    <p class="text-slate-600 leading-relaxed font-semibold text-sm">
                        اطرح متطلبات مشروعك، واستقبل عروض الأسعار من المزودين المعتمدين وقارن بينها في لوحة تحكم واحدة بكل شفافية وسرعة.
                    </p>
                </div>

                <!-- ميزة 2 -->
                <div class="bg-[#F8FAFC] p-8 rounded-2xl border border-slate-100 hover:bg-white hover:border-green-300 hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-green-100 text-green-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-green-500 group-hover:text-white transition-all duration-300">
                        <svg class="w-7 h-7 transform group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-green-600 transition-colors">عقود و NDA تلقائية</h3>
                    <p class="text-slate-600 leading-relaxed font-semibold text-sm">
                        توقيع إلزامي وآمن رقمياً لاتفاقيات عدم الإفصاح (NDA) بين الأطراف لضمان كامل السرية وحقوق الملكية الفكرية.
                    </p>
                </div>

                <!-- ميزة 3 -->
                <div class="bg-[#F8FAFC] p-8 rounded-2xl border border-slate-100 hover:bg-white hover:border-purple-300 hover:shadow-xl hover:-translate-y-1.5 transition-all duration-300 group">
                    <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-purple-600 group-hover:text-white transition-all duration-300">
                        <svg class="w-7 h-7 transform group-hover:-rotate-12 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3 group-hover:text-purple-600 transition-colors">تكامل واسع عبر API</h3>
                    <p class="text-slate-600 leading-relaxed font-semibold text-sm">
                        اربط صفقاتك المنجزة بنجاح مع أنظمتك الداخلية (ERP)، المحاسبة، أو مزودي الـ SMS مباشرة وبشكل مؤتمت بالكامل.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم الدعوة للتسجيل (Bottom CTA) بتأثيرات بصرية جذابة -->
    <section class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600 to-indigo-700"></div>
        <!-- نمط هندسي محلي بـ CSS بدل صورة خارجية غير موثوقة -->
        <div class="absolute top-0 left-0 w-full h-full bg-[linear-gradient(45deg,rgba(255,255,255,0.05)_25%,transparent_25%,transparent_75%,rgba(255,255,255,0.05)_75%,rgba(255,255,255,0.05)),linear-gradient(45deg,rgba(255,255,255,0.05)_25%,transparent_25%,transparent_75%,rgba(255,255,255,0.05)_75%,rgba(255,255,255,0.05))] [background-size:40px_40px] [background-position:0_0,20px_20px] opacity-40"></div>
        <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-blue-500 rounded-full mix-blend-screen filter blur-3xl opacity-40 animate-pulse-slow"></div>

        <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
            <h2 class="text-3xl md:text-4xl font-black text-white mb-6">مستعد لنقل تعاقداتك التقنية للمستوى التالي؟</h2>
            <p class="text-blue-100 font-semibold text-lg mb-10 max-w-2xl mx-auto">انضم إلى مجتمع B2B Link اليوم وابدأ في طرح عروضك وإدارة مشاريعك بكل سهولة وأمان قانوني مطلق.</p>
            <div class="flex flex-wrap justify-center gap-4">
                <Link href="/register" class="px-8 py-4 bg-white text-blue-600 font-black text-lg rounded-xl hover:bg-slate-50 shadow-2xl hover:shadow-white/20 hover:-translate-y-1 active:translate-y-0 transition-all duration-300">
                    إنشاء حساب مجاني
                </Link>
                <Link href="/contact" class="px-8 py-4 bg-blue-800/60 text-white font-bold text-lg rounded-xl hover:bg-blue-900/80 border border-blue-500/50 hover:-translate-y-1 active:translate-y-0 transition-all duration-300">
                    تواصل مع المبيعات
                </Link>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import MainLayout from '../../layouts/MainLayout.vue'

defineProps({
    topCategories: Array,
    stats: Object
})

defineOptions({
    layout: MainLayout
})
</script>

<style>
.perspective-1000 {
    perspective: 1000px;
}

/* 1. تأثير الطفو للمجسم التخيلي */
@keyframes float {
    0% {
        transform: translateY(0px) rotateY(-10deg) rotateX(5deg);
    }
    50% {
        transform: translateY(-15px) rotateY(-6deg) rotateX(3deg);
    }
    100% {
        transform: translateY(0px) rotateY(-10deg) rotateX(5deg);
    }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

/* إيقاف الحركة مؤقتاً عند وضع الماوس لسهولة التفاعل */
.hover\:pause:hover {
    animation-play-state: paused;
}

/* 2. تأثير الوهج البطيء للخلفيات الدائرية */
@keyframes pulse-slow {
    0%, 100% {
        transform: scale(1) translate(0px, 0px);
    }
    50% {
        transform: scale(1.08) translate(10px, -10px);
    }
}

.animate-pulse-slow {
    animation: pulse-slow 8s ease-in-out infinite;
}

/* 3. شريط الوهج المتحرك داخل الـ Progress Bar */
@keyframes moving-glow {
    0% { transform: translateX(100%); }
    100% { transform: translateX(-100%); }
}

.moving-glow {
    animation: moving-glow 2s linear infinite;
    background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
}
</style>

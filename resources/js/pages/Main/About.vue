<template>
    <Head title="عن المنصة" />

    <div class="bg-white py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- القسم الرئيسي -->
            <div class="text-center mb-16">
                <h2 class="text-blue-600 font-bold text-sm tracking-wide uppercase">عن B2B Link</h2>
                <p class="mt-2 text-3xl sm:text-4xl font-black text-slate-900">نحن نبني جسور الثقة في التعاقدات التقنية</p>
                <p class="mt-4 text-lg text-slate-500 max-w-2xl mx-auto font-semibold">
                    منصة رائدة تهدف إلى تمكين الشركات من إدارة مشاريعها التقنية، اختيار أفضل المزودين، وتوثيق الحقوق عبر عقود ذكية.
                </p>
            </div>

            <!-- المميزات -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:border-blue-200 transition-all">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">الأمان والموثوقية</h3>
                    <p class="text-slate-600 font-medium leading-relaxed">نضمن حماية بياناتك ومستنداتك القانونية عبر بروتوكولات تشفير عالية الجودة وعقود NDA موثقة.</p>
                </div>

                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:border-blue-200 transition-all">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">سرعة الإنجاز</h3>
                    <p class="text-slate-600 font-medium leading-relaxed">قلل وقت البحث عن مزودي الخدمة واستقبل عروضاً احترافية تناسب ميزانيتك ومتطلبات مشروعك.</p>
                </div>

                <div class="p-8 rounded-2xl bg-slate-50 border border-slate-100 hover:border-blue-200 transition-all">
                    <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-3">ربط تقني</h3>
                    <p class="text-slate-600 font-medium leading-relaxed">ندعم الربط المباشر عبر API لتسهيل دمج الأنظمة ومتابعة سير العمل بين المشتري والمزود.</p>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import MainLayout from '../../layouts/MainLayout.vue' // تأكد من مسار الـ Layout الصحيح

defineOptions({
    layout: MainLayout
})
</script>

<template>
    <Head>
        <title>نظرة عامة | لوحة تحكم المزود</title>
    </Head>

    <!-- تنبيه استكمال الملف: يظهر فقط لو الحساب لسه مش موثّق أو ناقص مستندات -->
    <div v-if="!user?.is_verified" class="mb-8 bg-amber-50 border border-amber-200 rounded-2xl p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <p class="font-bold text-amber-900">أكمل ملفك الشخصي لتفعيل حسابك بالكامل</p>
                <p class="text-sm text-amber-700 font-semibold mt-1">ارفع مستنداتك الرسمية (السجل التجاري، الهوية الضريبية) عشان تقدر تستقبل طلبات التسعير وتوقّع العقود.</p>
            </div>
        </div>
        <Link href="/supplier/profile" class="shrink-0 px-5 py-2.5 bg-amber-600 text-white text-sm font-bold rounded-xl hover:bg-amber-700 transition-colors whitespace-nowrap">
            إكمال الملف الآن
        </Link>
    </div>

    <!-- بطاقات الإحصائيات -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
        <div
            v-for="card in statCards"
            :key="card.label"
            class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 hover:shadow-md hover:-translate-y-1 transition-all duration-300"
        >
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center" :class="card.bg">
                    <span v-html="card.icon" :class="card.color"></span>
                </div>
                <span v-if="card.trend" class="text-xs font-bold px-2 py-1 rounded-full" :class="card.trend > 0 ? 'text-green-600 bg-green-50' : 'text-slate-500 bg-slate-50'">
                    {{ card.trend > 0 ? '+' : '' }}{{ card.trend }}%
                </span>
            </div>
            <p class="text-3xl font-black text-slate-900 font-sans">{{ card.value }}</p>
            <p class="text-sm text-slate-500 font-bold mt-1">{{ card.label }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- آخر طلبات التسعير -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-bold text-slate-900">آخر طلبات التسعير المتاحة</h2>
                <Link href="/supplier/rfqs" class="text-sm font-bold text-blue-600 hover:text-blue-800 transition-colors">عرض الكل</Link>
            </div>

            <div v-if="recentRfqs && recentRfqs.length > 0" class="space-y-3">
                <div
                    v-for="rfq in recentRfqs"
                    :key="rfq.id"
                    class="flex items-center justify-between p-4 rounded-xl border border-slate-100 hover:border-blue-200 hover:bg-blue-50/30 transition-all duration-300"
                >
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center shrink-0 font-sans font-bold text-xs">
                            {{ rfq.category_icon || '✦' }}
                        </div>
                        <div class="min-w-0">
                            <p class="font-bold text-slate-800 text-sm truncate">{{ rfq.title }}</p>
                            <p class="text-xs text-slate-500 font-semibold mt-0.5">{{ rfq.category_name }} · منذ {{ rfq.posted_since }}</p>
                        </div>
                    </div>
                    <Link :href="`/supplier/rfqs/${rfq.id}`" class="shrink-0 text-xs font-bold text-blue-600 hover:text-blue-800 px-3 py-1.5 rounded-lg hover:bg-blue-100 transition-colors">
                        عرض
                    </Link>
                </div>
            </div>
            <div v-else class="text-center py-10 text-slate-400 font-bold text-sm">
                لا توجد طلبات تسعير متاحة حالياً في قطاعك.
            </div>
        </div>

        <!-- حالة الحساب -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <h2 class="font-bold text-slate-900 mb-6">حالة حسابك</h2>
            <div class="space-y-4">
                <div v-for="step in profileSteps" :key="step.label" class="flex items-center gap-3">
                    <div
                        class="w-6 h-6 rounded-full flex items-center justify-center shrink-0"
                        :class="step.done ? 'bg-green-100 text-green-600' : 'bg-slate-100 text-slate-400'"
                    >
                        <svg v-if="step.done" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        <span v-else class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                    </div>
                    <p class="text-sm font-bold" :class="step.done ? 'text-slate-700' : 'text-slate-400'">{{ step.label }}</p>
                </div>
            </div>
            <Link href="/supplier/profile" class="mt-6 block text-center py-2.5 border-2 border-slate-200 text-slate-700 font-bold text-sm rounded-xl hover:border-blue-600 hover:text-blue-600 transition-all duration-300">
                إدارة الملف الشخصي
            </Link>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import DashboardLayout from '@/Layouts/DashboardLayout.vue'

defineOptions({
    layout: (h, page) => h(DashboardLayout, { pageTitle: 'نظرة عامة' }, () => page)
})

const props = defineProps({
    stats: Object,       // { active_rfqs_count, submitted_quotes, signed_contracts, profile_completion }
    recentRfqs: Array,
    profileSteps: {
        type: Array,
        default: () => ([
            { label: 'البيانات الأساسية', done: true },
            { label: 'بيانات الشركة', done: false },
            { label: 'رفع المستندات الرسمية', done: false },
            { label: 'مراجعة وتوثيق الإدارة', done: false },
        ])
    },
})

const page = usePage()
const user = computed(() => page.props.auth?.user)

const statCards = computed(() => ([
    {
        label: 'طلبات تسعير متاحة',
        value: props.stats?.active_rfqs_count ?? 0,
        icon: '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"></path></svg>',
        bg: 'bg-blue-50', color: 'text-blue-600',
        trend: 8,
    },
    {
        label: 'عروض أسعار مُرسلة',
        value: props.stats?.submitted_quotes ?? 0,
        icon: '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>',
        bg: 'bg-purple-50', color: 'text-purple-600',
    },
    {
        label: 'عقود موقّعة',
        value: props.stats?.signed_contracts ?? 0,
        icon: '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>',
        bg: 'bg-green-50', color: 'text-green-600',
    },
    {
        label: 'اكتمال الملف الشخصي',
        value: `${props.stats?.profile_completion ?? 25}%`,
        icon: '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>',
        bg: 'bg-amber-50', color: 'text-amber-600',
    },
]))
</script>

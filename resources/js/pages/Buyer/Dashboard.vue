<template>
    <Head>
        <title>نظرة عامة | لوحة تحكم المشتري</title>
    </Head>

    <!-- تنبيه استكمال الملف: خاص بالمشتري لتفعيل نشر الطلبات -->
    <div v-if="!user?.is_verified" class="mb-8 bg-amber-50 border border-amber-200 rounded-2xl p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <div class="w-10 h-10 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <div>
                <p class="font-bold text-amber-900">أكمل ملفك الشخصي لتفعيل حسابك بالكامل</p>
                <p class="text-sm text-amber-700 font-semibold mt-1">ارفع مستندات شركتك الرسمية (السجل التجاري، الهوية الضريبية) لتتمكن من نشر طلبات التسعير وتوقّع العقود مع مزودي الخدمات.</p>
            </div>
        </div>
        <Link href="/buyer/profile" class="shrink-0 px-5 py-2.5 bg-amber-600 text-white text-sm font-bold rounded-xl hover:bg-amber-700 transition-colors whitespace-nowrap">
            إكمال الملف الآن
        </Link>
    </div>

    <!-- بطاقات الإحصائيات الخاصة بالمشتري -->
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
        <!-- آخر طلبات التسعير المنشورة بواسطة المشتري -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="font-bold text-slate-900">آخر طلبات التسعير الخاصة بك</h2>
                <Link href="/buyer/requests" class="text-sm font-bold text-blue-600 hover:text-blue-800 transition-colors">عرض الكل</Link>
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
                    <Link :href="`/buyer/requests/${rfq.id}`" class="shrink-0 text-xs font-bold text-blue-600 hover:text-blue-800 px-3 py-1.5 rounded-lg hover:bg-blue-100 transition-colors">
                        عرض التفاصيل والعروض
                    </Link>
                </div>
            </div>
            <div v-else class="text-center py-10 text-slate-400 font-bold text-sm">
                لم تقم بنشر أي طلبات تسعير حتى الآن.
            </div>
        </div>

        <!-- حالة الحساب والتوثيق للمشتري -->
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <h2 class="font-bold text-slate-900 mb-6">حالة حساب المنشأة</h2>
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
            <Link href="/buyer/profile" class="mt-6 block text-center py-2.5 border-2 border-slate-200 text-slate-700 font-bold text-sm rounded-xl hover:border-blue-600 hover:text-blue-600 transition-all duration-300">
                إدارة الملف الشخصي
            </Link>
        </div>
    </div>
</template>

<script setup>
import { computed, h } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import BuyerLayout from '../../Layouts/BuyerLayout.vue'

defineOptions({
    layout: page => h(BuyerLayout, { pageTitle: 'نظرة عامة' }, () => page)
})

const props = defineProps({
    stats: Object,
    recentRfqs: Array,
    profileSteps: {
        type: Array,
        default: () => ([
            { label: 'البيانات الأساسية للمنشأة', done: true },
            { label: 'تفاصيل السجل التجاري', done: false },
            { label: 'رفع المستندات الرسمية', done: false },
            { label: 'مراجعة وتوثيق الإدارة', done: false },
        ])
    },
})

// تعديل مسميات البطاقات لتتوافق مع المشتري وعمله داخل المنصة
const statCards = computed(() => [
    {
        label: 'طلباتي النشطة',
        value: props.stats?.active_rfqs_count ?? 0,
        bg: 'bg-blue-50',
        color: 'text-blue-600',
        trend: 0,
        icon: '📋'
    },
    {
        label: 'عروض الأسعار المستلمة',
        value: props.stats?.submitted_quotes ?? 0,
        bg: 'bg-purple-50',
        color: 'text-purple-600',
        icon: '📥'
    },
    {
        label: 'عقود موقعة ومفعّلة',
        value: props.stats?.signed_contracts ?? 0,
        bg: 'bg-green-50',
        color: 'text-green-600',
        icon: '🛡️'
    },
    {
        label: 'اكتمال ملف المنشأة',
        value: `${props.stats?.profile_completion ?? 25}%`,
        bg: 'bg-amber-50',
        color: 'text-amber-600',
        icon: '🏢'
    }
])
const page = usePage()
const user = computed(() => page.props.auth?.user)
</script>

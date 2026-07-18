<template>
    <Head>
        <title>طلبات التسعير | لوحة تحكم المزود</title>
    </Head>

    <!-- تنبيه: لازم توثيق الحساب قبل التقديم على أي طلب -->
    <div v-if="!user?.is_verified" class="mb-6 bg-amber-50 border border-amber-200 rounded-xl px-5 py-3.5 flex items-center gap-3">
        <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
        <p class="text-sm text-amber-800 font-bold">لازم توثّق حسابك أولاً قبل ما تقدر تتقدّم بعرض سعر على أي طلب.
            <Link href="/supplier/profile" class="underline hover:text-amber-900">إكمال التوثيق</Link>
        </p>
    </div>

    <!-- شريط البحث والفلترة -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6 flex flex-col sm:flex-row gap-4">
        <div class="relative flex-1">
            <svg class="w-5 h-5 text-slate-400 absolute right-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            <input
                v-model="search"
                type="text"
                placeholder="ابحث في طلبات التسعير..."
                class="w-full pr-12 pl-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800"
            />
        </div>
        <select v-model="categoryFilter" class="px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 outline-none font-bold text-slate-700 bg-white">
            <option value="">كل القطاعات</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
        </select>
    </div>

    <!-- قائمة الطلبات -->
    <div v-if="filteredRfqs.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div
            v-for="rfq in filteredRfqs"
            :key="rfq.id"
            class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 hover:border-blue-300 hover:shadow-lg hover:-translate-y-1 transition-all duration-300"
        >
            <div class="flex items-start justify-between mb-4">
                <span class="text-xs font-bold text-blue-600 bg-blue-50 px-3 py-1.5 rounded-full">{{ rfq.category_name }}</span>
                <span class="text-[11px] font-bold text-slate-400 font-sans">#{{ rfq.reference }}</span>
            </div>

            <h3 class="font-bold text-slate-900 text-lg mb-2">{{ rfq.title }}</h3>
            <p class="text-sm text-slate-500 font-semibold leading-relaxed line-clamp-2 mb-5">{{ rfq.description }}</p>

            <div class="grid grid-cols-2 gap-3 mb-5">
                <div class="bg-slate-50 rounded-lg p-3">
                    <p class="text-[10px] text-slate-500 font-bold mb-1">الميزانية التقديرية</p>
                    <p class="text-sm font-black text-slate-800 font-sans">{{ rfq.budget_range || 'غير محدد' }}</p>
                </div>
                <div class="bg-slate-50 rounded-lg p-3">
                    <p class="text-[10px] text-slate-500 font-bold mb-1">آخر موعد للتقديم</p>
                    <p class="text-sm font-black text-slate-800">{{ rfq.deadline }}</p>
                </div>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <span class="text-xs text-slate-400 font-bold">نُشر منذ {{ rfq.posted_since }}</span>
                <Link
                    :href="user?.is_verified ? `/supplier/rfqs/${rfq.id}` : '#'"
                    class="px-5 py-2 text-sm font-bold rounded-xl transition-all duration-300"
                    :class="user?.is_verified
                        ? 'bg-blue-600 text-white hover:bg-blue-700 shadow-md shadow-blue-600/20'
                        : 'bg-slate-100 text-slate-400 cursor-not-allowed'"
                >
                    عرض وتقديم عرض سعر
                </Link>
            </div>
        </div>
    </div>

    <div v-else class="bg-white rounded-2xl border border-slate-100 shadow-sm py-16 text-center">
        <p class="text-slate-400 font-bold">لا توجد طلبات تسعير مطابقة لبحثك حالياً.</p>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import DashboardLayout from '../../Layouts/DashboardLayout.vue'

defineOptions({
    layout: (h, page) => h(DashboardLayout, { pageTitle: 'طلبات التسعير المتاحة' }, () => page)
})

const props = defineProps({
    rfqs: {
        type: Array,
        default: () => []
    },
    categories: {
        type: Array,
        default: () => []
    },
})

const page = usePage()
const user = computed(() => page.props.auth?.user)

const search = ref('')
const categoryFilter = ref('')

const filteredRfqs = computed(() => {
    return props.rfqs.filter(rfq => {
        const matchesSearch = !search.value ||
            rfq.title?.toLowerCase().includes(search.value.toLowerCase()) ||
            rfq.description?.toLowerCase().includes(search.value.toLowerCase())
        const matchesCategory = !categoryFilter.value || rfq.category_id === categoryFilter.value
        return matchesSearch && matchesCategory
    })
})
</script>

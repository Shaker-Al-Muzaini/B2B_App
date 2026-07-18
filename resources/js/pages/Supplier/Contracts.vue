<template>
    <Head>
        <title>العقود و NDA | لوحة تحكم المزود</title>
    </Head>

    <!-- تبويبات الفرز -->
    <div class="flex items-center gap-2 mb-6 bg-white rounded-xl border border-slate-100 shadow-sm p-1.5 w-fit">
        <button
            v-for="tab in tabs"
            :key="tab.value"
            @click="activeTab = tab.value"
            class="px-5 py-2 rounded-lg text-sm font-bold transition-all duration-200"
            :class="activeTab === tab.value ? 'bg-blue-600 text-white shadow-sm' : 'text-slate-500 hover:text-slate-800'"
        >
            {{ tab.label }}
            <span
                class="mr-1.5 text-[11px] font-black"
                :class="activeTab === tab.value ? 'text-blue-100' : 'text-slate-400'"
            >
                ({{ countByStatus(tab.value) }})
            </span>
        </button>
    </div>

    <div v-if="filteredContracts.length > 0" class="space-y-4">
        <div
            v-for="contract in filteredContracts"
            :key="contract.id"
            class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 hover:shadow-md transition-all duration-300"
        >
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0" :class="statusMeta(contract.status).bg">
                        <svg class="w-6 h-6" :class="statusMeta(contract.status).color" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <div>
                        <h3 class="font-bold text-slate-900">{{ contract.title }}</h3>
                        <p class="text-sm text-slate-500 font-semibold mt-1">{{ contract.client_name }} · #{{ contract.reference }}</p>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="text-[11px] font-bold px-2.5 py-1 rounded-full" :class="[statusMeta(contract.status).bg, statusMeta(contract.status).color]">
                                {{ statusMeta(contract.status).label }}
                            </span>
                            <span class="text-[11px] text-slate-400 font-bold">{{ contract.date }}</span>
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a
                        v-if="contract.document_url"
                        :href="contract.document_url"
                        target="_blank"
                        class="px-4 py-2 border-2 border-slate-200 text-slate-700 text-sm font-bold rounded-xl hover:border-blue-600 hover:text-blue-600 transition-all duration-300"
                    >
                        تحميل المستند
                    </a>
                    <Link
                        v-if="contract.status === 'pending_signature'"
                        :href="`/supplier/contracts/${contract.id}/sign`"
                        class="px-4 py-2 bg-blue-600 text-white text-sm font-bold rounded-xl hover:bg-blue-700 shadow-md shadow-blue-600/20 transition-all duration-300"
                    >
                        توقيع الآن
                    </Link>
                </div>
            </div>
        </div>
    </div>

    <div v-else class="bg-white rounded-2xl border border-slate-100 shadow-sm py-16 text-center">
        <p class="text-slate-400 font-bold">لا توجد عقود ضمن هذا التصنيف حالياً.</p>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Head, Link } from '@inertiajs/vue3'
import DashboardLayout from '../../Layouts/DashboardLayout.vue'

defineOptions({
    layout: (h, page) => h(DashboardLayout, { pageTitle: 'العقود و NDA' }, () => page)
})

const props = defineProps({
    contracts: {
        type: Array,
        default: () => []
        // كل عنصر: { id, title, client_name, reference, status, date, document_url }
        // status: 'pending_signature' | 'signed' | 'expired'
    }
})

const tabs = [
    { value: 'all', label: 'الكل' },
    { value: 'pending_signature', label: 'بانتظار التوقيع' },
    { value: 'signed', label: 'موقّعة' },
    { value: 'expired', label: 'منتهية' },
]

const activeTab = ref('all')

const filteredContracts = computed(() => {
    if (activeTab.value === 'all') return props.contracts
    return props.contracts.filter(c => c.status === activeTab.value)
})

function countByStatus(status) {
    if (status === 'all') return props.contracts.length
    return props.contracts.filter(c => c.status === status).length
}

function statusMeta(status) {
    const map = {
        pending_signature: { label: 'بانتظار التوقيع', bg: 'bg-amber-50', color: 'text-amber-600' },
        signed: { label: 'موقّع', bg: 'bg-green-50', color: 'text-green-600' },
        expired: { label: 'منتهي', bg: 'bg-slate-100', color: 'text-slate-500' },
    }
    return map[status] || map.expired
}
</script>

<template>
    <Head>
        <title>طلبات التسعير | لوحة المشتري</title>
    </Head>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
        <h2 class="font-bold text-slate-900 mb-2">طلبات التسعير الخاصة بك</h2>
        <p class="text-slate-500 font-semibold text-sm mb-6">إدارة ومتابعة طلبات التسعير التقنية المنشورة.</p>
        <div class="text-center py-12 text-slate-400 font-bold">
            لا توجد طلبات تسعير نشطة حالياً.
        </div>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import { h } from 'vue'
import BuyerLayout from '../../layouts/BuyerLayout.vue'

defineOptions({
    layout: page => h(BuyerLayout, { pageTitle: 'طلبات التسعير' }, () => page)
})
</script>

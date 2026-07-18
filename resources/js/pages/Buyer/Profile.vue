<template>
    <Head>
        <title>الملف الشخصي | لوحة المشتري</title>
    </Head>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
        <h2 class="font-bold text-slate-900 mb-2">بيانات المنشأة</h2>
        <p class="text-slate-500 font-semibold text-sm mb-6">إدارة وتحديث بيانات ملف المشتري التجاري والضريبي.</p>
        <div class="space-y-4 max-w-lg">
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                <p class="text-xs text-slate-400 font-bold mb-1">اسم المنشأة</p>
                <p class="text-sm font-bold text-slate-800">شركة المشتري الافتراضية</p>
            </div>
            <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                <p class="text-xs text-slate-400 font-bold mb-1">حالة التوثيق</p>
                <p class="text-sm font-bold text-green-600">موثق بالكامل</p>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import { h } from 'vue'
import BuyerLayout from '../../layouts/BuyerLayout.vue'

defineOptions({
    layout: page => h(BuyerLayout, { pageTitle: 'الملف الشخصي' }, () => page)
})
</script>

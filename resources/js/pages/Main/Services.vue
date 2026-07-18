<template>
    <Head title="دليل الخدمات" />

    <div class="bg-[#F8FAFC] py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- العنوان -->
            <div class="text-center mb-16">
                <h1 class="text-4xl font-black text-slate-900">دليل الخدمات والقطاعات التقنية</h1>
                <p class="mt-4 text-lg text-slate-500 font-semibold">استكشف جميع الفئات المتاحة واطرح مشروعك مع أفضل الخبراء</p>
            </div>

            <!-- شبكة الخدمات -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <div v-for="category in categories" :key="category.id"
                     class="group bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:shadow-xl hover:border-blue-300 transition-all duration-300">

                    <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-2xl mb-5 group-hover:scale-110 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                        {{ category.icon || '🛠️' }}
                    </div>

                    <h3 class="text-lg font-bold text-slate-900 group-hover:text-blue-600 transition-colors">{{ category.name }}</h3>
                    <p class="text-sm text-slate-500 font-semibold mt-3 leading-relaxed">
                        {{ category.description || 'خدمات احترافية متكاملة في هذا القطاع.' }}
                    </p>

                    <div class="mt-6">
                        <Link :href="`/categories/${category.id}`" class="text-sm font-bold text-blue-600 flex items-center gap-1 hover:gap-2 transition-all">
                            تصفح الخدمات <span class="text-lg">→</span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3'
import MainLayout from '../../layouts/MainLayout.vue'

defineOptions({ layout: MainLayout })

defineProps({
    categories: Array
})
</script>

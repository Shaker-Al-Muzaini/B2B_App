<template>
    <div class="bg-[#F8FAFC] min-h-screen text-right font-cairo text-slate-800 antialiased selection:bg-blue-500 selection:text-white" dir="rtl">

        <!-- الهيدر الاحترافي مع تأثير الـ Blur والتنقل الناعم -->
        <nav class="bg-white/80 backdrop-blur-xl border-b border-slate-200/80 sticky top-0 z-50 transition-all duration-300 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                <div class="flex items-center gap-12">
                    <!-- الشعار مع حركة تفاعلية عند تمرير الماوس -->
                    <Link href="/" class="flex items-center gap-2 group">
                        <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center shadow-md shadow-blue-600/20 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                            <span class="text-white font-black text-lg leading-none font-sans">B</span>
                        </div>
                        <span class="text-xl font-black text-slate-900 tracking-tight group-hover:text-blue-600 transition-colors duration-300">B2B Link</span>
                    </Link>

                    <!-- روابط التنقل (سطح المكتب) مع تأثير خط سفلي متحرك -->
                    <div class="hidden md:flex items-center gap-8 text-[15px] font-bold text-slate-600">
                        <Link
                            v-for="link in navLinks"
                            :key="link.href"
                            :href="link.href"
                            class="relative py-1 transition-colors after:absolute after:bottom-0 after:right-0 after:h-0.5 after:bg-blue-600 after:transition-all after:duration-300"
                            :class="isActive(link.href)
                                ? 'text-blue-600 after:w-full'
                                : 'hover:text-blue-600 after:w-0 hover:after:w-full'"
                        >
                            {{ link.label }}
                        </Link>
                    </div>
                </div>

                <!-- أزرار الدخول (سطح المكتب) -->
                <div class="hidden md:flex items-center gap-4">
                    <Link href="/login" class="text-[15px] font-bold text-slate-600 hover:text-blue-600 px-2 transition-colors duration-200">تسجيل الدخول</Link>
                    <Link href="/register" class="text-[15px] font-bold bg-blue-600 text-white px-6 py-2.5 rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-600/10 hover:shadow-blue-600/30 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300">
                        جرب المنصة مجاناً
                    </Link>
                </div>

                <!-- زرار قائمة الموبايل -->
                <button
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    class="md:hidden w-10 h-10 flex items-center justify-center rounded-lg text-slate-700 hover:bg-slate-100 transition-colors"
                    aria-label="فتح القائمة"
                >
                    <svg v-if="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- قائمة الموبايل المنسدلة -->
            <Transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0 -translate-y-2"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 -translate-y-2"
            >
                <div v-if="mobileMenuOpen" class="md:hidden border-t border-slate-100 bg-white px-4 py-4 space-y-1">
                    <Link
                        v-for="link in navLinks"
                        :key="link.href"
                        :href="link.href"
                        @click="mobileMenuOpen = false"
                        class="block px-3 py-2.5 rounded-lg text-[15px] font-bold transition-colors"
                        :class="isActive(link.href) ? 'text-blue-600 bg-blue-50' : 'text-slate-600 hover:bg-slate-50'"
                    >
                        {{ link.label }}
                    </Link>
                    <div class="pt-3 mt-3 border-t border-slate-100 flex flex-col gap-2">
                        <Link href="/login" @click="mobileMenuOpen = false" class="px-3 py-2.5 rounded-lg text-[15px] font-bold text-slate-600 hover:bg-slate-50 transition-colors">
                            تسجيل الدخول
                        </Link>
                        <Link href="/register" @click="mobileMenuOpen = false" class="px-3 py-2.5 rounded-lg text-[15px] font-bold bg-blue-600 text-white text-center hover:bg-blue-700 transition-colors">
                            جرب المنصة مجاناً
                        </Link>
                    </div>
                </div>
            </Transition>
        </nav>

        <!-- محتوى الصفحة -->
        <slot />

        <!-- الفوتر -->
        <footer class="bg-white border-t border-slate-200/60 py-10">
            <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 bg-blue-600 rounded-md flex items-center justify-center shadow-sm">
                        <span class="text-white font-bold text-xs font-sans">B</span>
                    </div>
                    <span class="text-lg font-black text-slate-900">B2B Link</span>
                </div>
                <p class="text-sm font-bold text-slate-500">
                    &copy; 2026 جميع الحقوق محفوظة. بوابة التعاقدات الرقمية B2B.
                </p>
            </div>
        </footer>

    </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const mobileMenuOpen = ref(false)

const navLinks = [
    { href: '/', label: 'الرئيسية' },
    { href: '/about', label: 'عن المنصة' },
    { href: '/contact', label: 'اتصل بنا' },
    { href: '/services', label: 'دليل الخدمات' },
]

// تحديد الرابط النشط بناءً على المسار الحالي القادم من Inertia
const page = usePage()
const currentUrl = computed(() => page.url)

function isActive(href) {
    if (href === '/') {
        return currentUrl.value === '/'
    }
    return currentUrl.value.startsWith(href)
}
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap');

.font-cairo {
    font-family: 'Cairo', sans-serif;
}
</style>

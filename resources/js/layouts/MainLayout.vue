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

        <!-- الفوتر الاحترافي الواضح -->
        <footer class="bg-slate-900 text-white mt-0">
            <!-- القسم العلوي من الفوتر -->
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-12">

                    <!-- عمود الشعار والوصف -->
                    <div class="md:col-span-2">
                        <div class="flex items-center gap-3 mb-5">
                            <div class="w-10 h-10 bg-blue-500 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30">
                                <span class="text-white font-black text-xl leading-none font-sans">B</span>
                            </div>
                            <span class="text-2xl font-black tracking-tight">B2B Link</span>
                        </div>
                        <p class="text-slate-400 text-[15px] leading-relaxed max-w-sm">
                            منصة التعاقدات الرقمية B2B المتكاملة لربط الشركات بمزودي الخدمات التقنية. نوفر بيئة آمنة وموثوقة للمنافسات والعقود الرقمية.
                        </p>
                        <div class="flex items-center gap-3 mt-6">
                            <a href="#" class="w-10 h-10 bg-slate-800 hover:bg-blue-600 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/></svg>
                            </a>
                            <a href="#" class="w-10 h-10 bg-slate-800 hover:bg-blue-700 rounded-xl flex items-center justify-center transition-all duration-300 hover:scale-110">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 0 1-2.063-2.065 2.064 2.064 0 1 1 2.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- روابط سريعة -->
                    <div>
                        <h4 class="text-sm font-black text-white uppercase tracking-widest mb-5 text-slate-300">الصفحات</h4>
                        <ul class="space-y-3">
                            <li><Link href="/" class="text-slate-400 hover:text-white text-[15px] font-bold transition-colors duration-200 hover:pr-1">الصفحة الرئيسية</Link></li>
                            <li><Link href="/about" class="text-slate-400 hover:text-white text-[15px] font-bold transition-colors duration-200 hover:pr-1">عن المنصة</Link></li>
                            <li><Link href="/services" class="text-slate-400 hover:text-white text-[15px] font-bold transition-colors duration-200 hover:pr-1">دليل الخدمات</Link></li>
                            <li><Link href="/contact" class="text-slate-400 hover:text-white text-[15px] font-bold transition-colors duration-200 hover:pr-1">تواصل معنا</Link></li>
                        </ul>
                    </div>

                    <!-- انضم إلينا -->
                    <div>
                        <h4 class="text-sm font-black text-white uppercase tracking-widest mb-5 text-slate-300">انضم إلينا</h4>
                        <ul class="space-y-3">
                            <li><Link href="/register" class="text-slate-400 hover:text-white text-[15px] font-bold transition-colors duration-200 hover:pr-1">إنشاء حساب</Link></li>
                            <li><Link href="/login" class="text-slate-400 hover:text-white text-[15px] font-bold transition-colors duration-200 hover:pr-1">تسجيل الدخول</Link></li>
                            <li><Link href="/supplier/dashboard" class="text-slate-400 hover:text-white text-[15px] font-bold transition-colors duration-200 hover:pr-1">بوابة المزود</Link></li>
                            <li><Link href="/buyer/dashboard" class="text-slate-400 hover:text-white text-[15px] font-bold transition-colors duration-200 hover:pr-1">بوابة المشتري</Link></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- الشريط السفلي من الفوتر -->
            <div class="border-t border-slate-800">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col md:flex-row items-center justify-between gap-4">
                    <p class="text-slate-500 text-sm font-bold">
                        &copy; {{ new Date().getFullYear() }} B2B Link — جميع الحقوق محفوظة
                    </p>
                    <p class="text-slate-600 text-sm font-bold flex items-center gap-2">
                        صُنع بـ
                        <svg class="w-4 h-4 text-red-500" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
                        في المملكة العربية السعودية
                    </p>
                </div>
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

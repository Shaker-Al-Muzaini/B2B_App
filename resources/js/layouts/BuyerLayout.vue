<template>
    <div class="min-h-screen bg-slate-100 flex" dir="rtl">

        <!-- Sidebar -->
        <aside class="w-72 bg-white border-l border-slate-200 shadow-md flex flex-col">
            <div class="p-6 border-b flex items-center gap-2">
                <!-- أيقونة تعبيرية تعكس هوية الشركة أو المنصة -->
                <span class="text-2xl">🌐</span>
                <h2 class="text-xl font-black text-slate-800">B2B Link</h2>
            </div>

            <!-- القائمة الجانبية مع الروابط الموحدة والمعدلة للمشتري -->
            <nav class="flex-1 p-4 space-y-2">
                <Link
                    v-for="item in navLinks"
                    :key="item.href"
                    :href="item.href"
                    class="block px-4 py-3 rounded-xl font-bold transition-all duration-200 hover:bg-blue-50"
                    :class="isActive(item.href) ? 'bg-blue-600 text-white shadow-lg shadow-blue-600/20' : 'text-slate-600 hover:text-blue-600'"
                >
                    {{ item.label }}
                </Link>
            </nav>

            <div class="p-4 border-t">
                <Link
                    href="/logout"
                    method="post"
                    as="button"
                    class="w-full bg-red-50 text-red-600 font-bold rounded-xl py-3 hover:bg-red-100 transition-colors flex items-center justify-center gap-2"
                >
                    <span>🚪</span> تسجيل الخروج
                </Link>
            </div>
        </aside>

        <!-- Content -->
        <div class="flex-1 flex flex-col">
            <header class="bg-white border-b border-slate-100 px-8 py-5 flex items-center justify-between">
                <h1 class="text-2xl font-black text-slate-800">{{ pageTitle }}</h1>
                <!-- مساحة مخصصة في المستقبل لوضع اسم المستخدم أو الإشعارات -->
                <div class="flex items-center gap-4">
                    <span class="text-sm font-bold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg">لوحة المشتري</span>
                </div>
            </header>

            <main class="p-8 flex-1 overflow-y-auto">
                <slot />
            </main>
        </div>

    </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3'

defineProps({
    pageTitle: {
        type: String,
        default: 'لوحة التحكم'
    }
})

const page = usePage()

// تم تثبيت وتوحيد الروابط هنا لتتوافق تماماً مع ملف الـ Dashboard
const navLinks = [
    { href: '/buyer/dashboard', label: 'الرئيسية' },
    { href: '/buyer/requests', label: 'طلبات التسعير' },
    { href: '/buyer/contracts', label: 'العقود والـ NDA' },
    { href: '/buyer/profile', label: 'الملف الشخصي' },
]

// دالة التحقق من الرابط النشط لتبديل الألوان بذكاء وسلاسة
function isActive(url) {
    if (url === '/buyer/dashboard') {
        return page.url === url
    }
    return page.url.startsWith(url)
}
</script>

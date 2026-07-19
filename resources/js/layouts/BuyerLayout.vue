<template>
    <div class="min-h-screen bg-slate-100 font-cairo" dir="rtl">
        <!-- flex-row-reverse يضع الـ Sidebar على اليمين في RTL -->
        <div class="flex flex-row-reverse min-h-screen">

            <!-- Sidebar على اليمين -->
            <aside class="w-72 bg-white border-r border-slate-200 shadow-sm flex flex-col shrink-0">
                <div class="p-6 border-b flex items-center gap-3">
                    <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center shadow-md">
                        <span class="text-white font-black text-lg leading-none">B</span>
                    </div>
                    <h2 class="text-xl font-black text-slate-800">B2B Link</h2>
                </div>

                <!-- بطاقة المستخدم -->
                <div class="px-5 py-4 border-b border-slate-100 bg-gradient-to-l from-blue-50/50 to-transparent">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl overflow-hidden shrink-0 border-2 border-white ring-2 ring-blue-100 shadow-sm">
                            <img v-if="user?.avatar" :src="user.avatar" :alt="user?.name" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-sm">
                                {{ userInitials }}
                            </div>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ user?.name || 'مستخدم' }}</p>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                <p class="text-[11px] font-bold text-slate-400">مشتري · نشط</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- القائمة الجانبية -->
                <nav class="flex-1 p-3 space-y-1">
                    <Link
                        v-for="item in navLinks"
                        :key="item.href"
                        :href="item.href"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-sm transition-all duration-200"
                        :class="isActive(item.href)
                            ? 'bg-blue-600 text-white shadow-md shadow-blue-600/25'
                            : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"
                    >
                        <span v-html="item.icon" class="shrink-0 w-5 h-5"></span>
                        {{ item.label }}
                    </Link>
                </nav>

                <div class="p-3 border-t border-slate-100">
                    <Link
                        href="/logout"
                        method="post"
                        as="button"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-red-500 hover:bg-red-50 hover:text-red-600 transition-all duration-200"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        تسجيل الخروج
                    </Link>
                </div>
            </aside>

            <!-- Content -->
            <div class="flex-1 flex flex-col min-w-0">
                <header class="bg-white border-b border-slate-100 px-8 py-5 flex items-center justify-between sticky top-0 z-30">
                    <h1 class="text-2xl font-black text-slate-800">{{ pageTitle }}</h1>
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-bold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg">لوحة المشتري</span>
                    </div>
                </header>

                <main class="p-6 lg:p-8 flex-1 overflow-y-auto">
                    <slot />
                </main>
            </div>

        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

defineProps({
    pageTitle: {
        type: String,
        default: 'لوحة التحكم'
    }
})

const page = usePage()
const user = computed(() => page.props.auth?.user)

const userInitials = computed(() => {
    if (!user.value?.name) return 'م';
    return user.value.name.split(' ').slice(0, 2).map(w => w[0]).join('').toUpperCase()
})

const navLinks = [
    { href: '/buyer/dashboard', label: 'الرئيسية', icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>' },
    { href: '/buyer/requests', label: 'طلبات التسعير', icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>' },
    { href: '/buyer/contracts', label: 'العقود والـ NDA', icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>' },
    { href: '/buyer/profile', label: 'الملف الشخصي', icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>' },
]

function isActive(url) {
    if (url === '/buyer/dashboard') {
        return page.url === url
    }
    return page.url.startsWith(url)
}
</script>

<style>
.font-cairo { font-family: 'Cairo', sans-serif; }
</style>


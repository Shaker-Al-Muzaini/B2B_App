<template>
    <div class="bg-[#F8FAFC] min-h-screen font-cairo text-slate-800 antialiased selection:bg-blue-500 selection:text-white" dir="rtl">
        <div class="flex">
            <!-- الشريط الجانبي (Desktop) -->
            <aside class="hidden lg:flex flex-col w-72 h-screen sticky top-0 bg-white border-l border-slate-200/80 shrink-0">
                <div class="h-20 flex items-center px-6 border-b border-slate-100">
                    <Link href="/" class="flex items-center gap-2 group">
                        <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center shadow-md shadow-blue-600/20 group-hover:scale-110 transition-all duration-300">
                            <span class="text-white font-black text-lg leading-none font-sans">B</span>
                        </div>
                        <span class="text-lg font-black text-slate-900 tracking-tight">B2B Link</span>
                    </Link>
                </div>

                <div class="px-6 py-5 border-b border-slate-100">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center text-white font-bold shadow-sm font-sans shrink-0">
                            {{ userInitials }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ user?.name || 'مستخدم' }}</p>
                            <!-- نص ثابت للمزود -->
                            <p class="text-[11px] font-bold text-slate-400 uppercase">مزود خدمة</p>
                        </div>
                    </div>
                </div>

                <!-- الروابط الخاصة بالمزود فقط -->
                <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto">
                    <Link
                        v-for="link in navLinks"
                        :key="link.href"
                        :href="link.href"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-200"
                        :class="isActive(link.href) ? 'bg-blue-50 text-blue-600 shadow-sm' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"
                    >
                        <span v-html="link.icon" class="shrink-0" :class="isActive(link.href) ? 'text-blue-600' : 'text-slate-400'"></span>
                        {{ link.label }}
                    </Link>
                </nav>

                <div class="p-4 border-t border-slate-100">
                    <Link href="/logout" method="post" as="button" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-red-500 hover:bg-red-50 transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        تسجيل الخروج
                    </Link>
                </div>
            </aside>

            <!-- محتوى الصفحة -->
            <div class="flex-1 min-w-0">
                <header class="h-20 bg-white/80 backdrop-blur-xl border-b border-slate-200/80 sticky top-0 z-30 flex items-center justify-between px-8">
                    <h1 class="text-xl font-black text-slate-900">{{ pageTitle }}</h1>
                </header>
                <main class="p-8">
                    <slot />
                </main>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const props = defineProps({ pageTitle: { type: String, default: 'لوحة تحكم المزود' } })
const page = usePage()
const user = computed(() => page.props.auth?.user)

const userInitials = computed(() => {
    if (!user.value?.name) return 'م';
    return user.value.name.split(' ').slice(0, 2).map(w => w[0]).join('').toUpperCase()
})

// روابط المزود الثابتة
const navLinks = [
    { href: '/supplier/dashboard', label: 'نظرة عامة', icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>' },
    { href: '/supplier/rfqs', label: 'طلبات التسعير', icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>' },
    { href: '/supplier/contracts', label: 'العقود و NDA', icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>' },
    { href: '/supplier/profile', label: 'الملف الشخصي', icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>' },
];

function isActive(href) { return usePage().url.startsWith(href) }
</script>

<style>
.font-cairo { font-family: 'Cairo', sans-serif; }
</style>

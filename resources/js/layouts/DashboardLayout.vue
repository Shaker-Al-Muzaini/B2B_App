<template>
    <div class="bg-[#F8FAFC] min-h-screen font-cairo text-slate-800 antialiased selection:bg-blue-500 selection:text-white" dir="rtl">
        <!-- الغلاف الرئيسي: flex-row-reverse لوضع الـ sidebar على اليمين دائماً في RTL -->
        <div class="flex flex-row-reverse">
            <!-- الشريط الجانبي على اليمين -->
            <aside class="hidden lg:flex flex-col w-72 h-screen sticky top-0 bg-white border-r border-slate-200/80 shrink-0 shadow-sm">
                <!-- شعار المنصة -->
                <div class="h-20 flex items-center px-6 border-b border-slate-100">
                    <Link href="/" class="flex items-center gap-3 group">
                        <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center shadow-md shadow-blue-600/20 group-hover:scale-110 transition-all duration-300">
                            <span class="text-white font-black text-lg leading-none font-sans">B</span>
                        </div>
                        <span class="text-lg font-black text-slate-900 tracking-tight group-hover:text-blue-600 transition-colors">B2B Link</span>
                    </Link>
                </div>

                <!-- بطاقة المستخدم -->
                <div class="px-5 py-4 border-b border-slate-100 bg-gradient-to-l from-blue-50/50 to-transparent">
                    <div class="flex items-center gap-3">
                        <!-- صورة المستخدم أو الأحرف الأولى -->
                        <div class="w-12 h-12 rounded-xl shadow-sm overflow-hidden shrink-0 border-2 border-white ring-2 ring-blue-100">
                            <img v-if="user?.avatar" :src="user.avatar" :alt="user.name" class="w-full h-full object-cover" />
                            <div v-else class="w-full h-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center text-white font-bold text-sm font-sans">
                                {{ userInitials }}
                            </div>
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 truncate">{{ user?.name || 'مستخدم' }}</p>
                            <div class="flex items-center gap-1.5 mt-0.5">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                <p class="text-[11px] font-bold text-slate-400">مزود خدمة · نشط</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- روابط التنقل -->
                <nav class="flex-1 px-3 py-5 space-y-1 overflow-y-auto">
                    <Link
                        v-for="link in navLinks"
                        :key="link.href"
                        :href="link.href"
                        class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-200"
                        :class="isActive(link.href)
                            ? 'bg-blue-600 text-white shadow-md shadow-blue-600/25'
                            : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900'"
                    >
                        <span v-html="link.icon" class="shrink-0 w-5 h-5"></span>
                        {{ link.label }}
                    </Link>
                </nav>

                <!-- تسجيل الخروج -->
                <div class="p-3 border-t border-slate-100">
                    <Link href="/logout" method="post" as="button" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold text-red-500 hover:bg-red-50 hover:text-red-600 transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                        تسجيل الخروج
                    </Link>
                </div>
            </aside>

            <!-- محتوى الصفحة الرئيسي -->
            <div class="flex-1 min-w-0">
                <header class="h-20 bg-white/80 backdrop-blur-xl border-b border-slate-200/80 sticky top-0 z-30 flex items-center justify-between px-8">
                    <h1 class="text-xl font-black text-slate-900">{{ pageTitle }}</h1>
                    <!-- زر القائمة للموبايل -->
                    <button @click="mobileOpen = !mobileOpen" class="lg:hidden w-10 h-10 flex items-center justify-center rounded-lg text-slate-700 hover:bg-slate-100 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </header>
                <main class="p-6 lg:p-8">
                    <slot />
                </main>
            </div>
        </div>

        <!-- قائمة الموبايل المنسدلة من اليمين -->
        <Transition enter-active-class="transition duration-200 ease-out" enter-from-class="opacity-0 translate-x-8" enter-to-class="opacity-100 translate-x-0" leave-active-class="transition duration-150 ease-in" leave-from-class="opacity-100 translate-x-0" leave-to-class="opacity-0 translate-x-8">
            <div v-if="mobileOpen" class="fixed inset-0 z-50 lg:hidden">
                <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="mobileOpen = false"></div>
                <aside class="absolute top-0 right-0 h-full w-72 bg-white shadow-2xl flex flex-col">
                    <div class="h-20 flex items-center px-6 border-b border-slate-100 justify-between">
                        <span class="text-lg font-black text-slate-900">B2B Link</span>
                        <button @click="mobileOpen = false" class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-slate-100">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                    <nav class="flex-1 px-3 py-5 space-y-1">
                        <Link v-for="link in navLinks" :key="link.href" :href="link.href" @click="mobileOpen = false"
                            class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-200"
                            :class="isActive(link.href) ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-50'">
                            <span v-html="link.icon" class="shrink-0 w-5 h-5"></span>
                            {{ link.label }}
                        </Link>
                    </nav>
                </aside>
            </div>
        </Transition>
    </div>
</template>

<script setup>
import { computed, ref } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const props = defineProps({ pageTitle: { type: String, default: 'لوحة تحكم المزود' } })
const page = usePage()
const user = computed(() => page.props.auth?.user)
const mobileOpen = ref(false)

const userInitials = computed(() => {
    if (!user.value?.name) return 'م';
    return user.value.name.split(' ').slice(0, 2).map(w => w[0]).join('').toUpperCase()
})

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

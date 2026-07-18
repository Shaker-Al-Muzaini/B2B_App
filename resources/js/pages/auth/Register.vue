<template>
    <Head>
        <title>إنشاء حساب جديد | B2B Link</title>
    </Head>

    <section class="min-h-[calc(100vh-80px)] bg-[#F8FAFC] flex items-center justify-center py-16 px-4">
        <div class="w-full max-w-xl">
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 sm:p-10">
                <div class="text-center mb-8">
                    <h1 class="text-2xl font-black text-slate-900">إنشاء حساب جديد</h1>
                    <p class="text-slate-500 font-semibold mt-2 text-sm">انضم إلى B2B Link وابدأ رحلتك في التعاقدات التقنية</p>
                </div>

                <!-- اختيار نوع الحساب -->
                <div class="grid grid-cols-2 gap-4 mb-8">
                    <button
                        type="button"
                        @click="form.account_type = 'buyer'"
                        class="p-5 rounded-2xl border-2 text-center transition-all duration-300"
                        :class="form.account_type === 'buyer'
                            ? 'border-blue-600 bg-blue-50 shadow-md shadow-blue-600/10'
                            : 'border-slate-200 hover:border-slate-300'"
                    >
                        <div class="w-12 h-12 mx-auto rounded-xl flex items-center justify-center mb-3 transition-colors"
                             :class="form.account_type === 'buyer' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500'">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
                        </div>
                        <p class="font-bold text-slate-900">مشتري</p>
                        <p class="text-xs text-slate-500 font-semibold mt-1">أطرح مشاريعي التقنية</p>
                    </button>

                    <button
                        type="button"
                        @click="form.account_type = 'supplier'"
                        class="p-5 rounded-2xl border-2 text-center transition-all duration-300"
                        :class="form.account_type === 'supplier'
                            ? 'border-blue-600 bg-blue-50 shadow-md shadow-blue-600/10'
                            : 'border-slate-200 hover:border-slate-300'"
                    >
                        <div class="w-12 h-12 mx-auto rounded-xl flex items-center justify-center mb-3 transition-colors"
                             :class="form.account_type === 'supplier' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-500'">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                        </div>
                        <p class="font-bold text-slate-900">مزود خدمة</p>
                        <p class="text-xs text-slate-500 font-semibold mt-1">أقدّم خدمات تقنية</p>
                    </button>
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">
                            {{ form.account_type === 'supplier' ? 'اسم الشركة / المنشأة' : 'الاسم الكامل' }}
                        </label>
                        <input
                            v-model="form.name"
                            type="text"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800"
                            :placeholder="form.account_type === 'supplier' ? 'مثال: شركة الحلول الذكية' : 'مثال: أحمد محمد'"
                        />
                        <p v-if="form.errors.name" class="text-red-500 text-xs font-bold mt-1.5">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">البريد الإلكتروني</label>
                        <input
                            v-model="form.email"
                            type="email"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800"
                            placeholder="example@company.com"
                            dir="ltr"
                        />
                        <p v-if="form.errors.email" class="text-red-500 text-xs font-bold mt-1.5">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">رقم الجوال</label>
                        <input
                            v-model="form.phone"
                            type="tel"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800"
                            placeholder="05xxxxxxxx"
                            dir="ltr"
                        />
                        <p v-if="form.errors.phone" class="text-red-500 text-xs font-bold mt-1.5">{{ form.errors.phone }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">كلمة المرور</label>
                            <input
                                v-model="form.password"
                                type="password"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800"
                                placeholder="••••••••"
                                dir="ltr"
                            />
                            <p v-if="form.errors.password" class="text-red-500 text-xs font-bold mt-1.5">{{ form.errors.password }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">تأكيد كلمة المرور</label>
                            <input
                                v-model="form.password_confirmation"
                                type="password"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800"
                                placeholder="••••••••"
                                dir="ltr"
                            />
                        </div>
                    </div>

                    <div v-if="form.account_type === 'supplier'" class="flex items-start gap-3 bg-blue-50 border border-blue-100 rounded-xl p-4">
                        <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <p class="text-xs text-blue-800 font-bold leading-relaxed">
                            بعد إنشاء الحساب، هتقدر تكمل بيانات شركتك وترفع مستنداتك الرسمية من صفحة الملف الشخصي داخل لوحة التحكم.
                        </p>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-600/20 hover:shadow-blue-600/40 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:translate-y-0"
                    >
                        {{ form.processing ? 'جاري إنشاء الحساب...' : 'إنشاء الحساب' }}
                    </button>
                </form>

                <p class="text-center text-sm font-semibold text-slate-500 mt-6">
                    لديك حساب بالفعل؟
                    <Link href="/login" class="text-blue-600 font-bold hover:text-blue-800 transition-colors">تسجيل الدخول</Link>
                </p>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import MainLayout from '../../layouts/MainLayout.vue'

defineOptions({
    layout: MainLayout
})

// التعامل مع الـ query parameter بشكل آمن
const getInitialType = () => {
    if (typeof window !== 'undefined') {
        const params = new URLSearchParams(window.location.search)
        return params.get('type') === 'supplier' ? 'supplier' : 'buyer'
    }
    return 'buyer'
}

const form = useForm({
    account_type: getInitialType(),
    name: '',
    email: '',
    phone: '',
    password: '',
    password_confirmation: '',
})

function submit() {
    form.post('/register')
}
</script>

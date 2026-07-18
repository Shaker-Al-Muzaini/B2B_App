<template>
    <Head>
        <title>تسجيل الدخول | B2B Link</title>
    </Head>

    <section class="min-h-[calc(100vh-80px)] bg-[#F8FAFC] flex items-center justify-center py-16 px-4">
        <div class="w-full max-w-md">
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 border border-slate-100 p-8 sm:p-10">
                <div class="text-center mb-8">
                    <div class="w-14 h-14 mx-auto bg-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-600/20 mb-4">
                        <span class="text-white font-black text-2xl leading-none font-sans">B</span>
                    </div>
                    <h1 class="text-2xl font-black text-slate-900">مرحباً بعودتك</h1>
                    <p class="text-slate-500 font-semibold mt-2 text-sm">سجّل دخولك للوصول إلى لوحة التحكم الخاصة بك</p>
                </div>

                <!-- رسالة الحالة (مثل: تم إنشاء الحساب بنجاح) -->
                <div v-if="status" class="mb-6 bg-green-50 border border-green-200 text-green-700 text-sm font-bold rounded-xl px-4 py-3 text-center">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">البريد الإلكتروني</label>
                        <input
                            v-model="form.email"
                            type="email"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800"
                            placeholder="example@company.com"
                            dir="ltr"
                            autofocus
                        />
                        <p v-if="form.errors.email" class="text-red-500 text-xs font-bold mt-1.5">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <label class="block text-sm font-bold text-slate-700">كلمة المرور</label>
                            <Link href="/forgot-password" class="text-xs font-bold text-blue-600 hover:text-blue-800 transition-colors">نسيت كلمة المرور؟</Link>
                        </div>
                        <input
                            v-model="form.password"
                            type="password"
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800"
                            placeholder="••••••••"
                            dir="ltr"
                        />
                        <p v-if="form.errors.password" class="text-red-500 text-xs font-bold mt-1.5">{{ form.errors.password }}</p>
                    </div>

                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input v-model="form.remember" type="checkbox" class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500" />
                        <span class="text-sm font-semibold text-slate-600">تذكرني</span>
                    </label>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="w-full py-3.5 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-600/20 hover:shadow-blue-600/40 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 disabled:opacity-60 disabled:cursor-not-allowed disabled:hover:translate-y-0"
                    >
                        {{ form.processing ? 'جاري الدخول...' : 'تسجيل الدخول' }}
                    </button>
                </form>

                <p class="text-center text-sm font-semibold text-slate-500 mt-6">
                    ليس لديك حساب؟
                    <Link href="/register" class="text-blue-600 font-bold hover:text-blue-800 transition-colors">إنشاء حساب جديد</Link>
                </p>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3'
import MainLayout from '../../Layouts/MainLayout.vue'

defineOptions({
    layout: MainLayout
})

// status تُمرَّر من السيرفر كـ prop (مثلاً بعد التسجيل مباشرة: "تم إنشاء حسابك بنجاح، سجل دخولك الآن")
defineProps({
    status: String
})

const form = useForm({
    email: '',
    password: '',
    remember: false,
})

function submit() {

    form.post('/login', {
        onFinish: () => form.reset('password'),
    })
}
</script>

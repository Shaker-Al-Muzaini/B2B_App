<template>
    <Head>
        <title>الملف الشخصي | لوحة تحكم المزود</title>
    </Head>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- القائمة الجانبية للتبويبات -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-2 sticky top-24">
                <button
                    v-for="tab in tabs"
                    :key="tab.value"
                    @click="activeTab = tab.value"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all duration-200 text-right"
                    :class="activeTab === tab.value ? 'bg-blue-50 text-blue-600' : 'text-slate-600 hover:bg-slate-50'"
                >
                    <span v-html="tab.icon" :class="activeTab === tab.value ? 'text-blue-600' : 'text-slate-400'"></span>
                    {{ tab.label }}
                </button>
            </div>
        </div>

        <!-- محتوى التبويب -->
        <div class="lg:col-span-2 space-y-6">

            <!-- تبويب: بيانات الشركة -->
            <div v-if="activeTab === 'company'" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <h2 class="font-bold text-slate-900 mb-6">بيانات الشركة</h2>
                <form @submit.prevent="submitCompany" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">اسم الشركة</label>
                        <input v-model="companyForm.company_name" type="text" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800" />
                        <p v-if="companyForm.errors.company_name" class="text-red-500 text-xs font-bold mt-1.5">{{ companyForm.errors.company_name }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">القطاع التقني الرئيسي</label>
                        <select v-model="companyForm.category_id" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 outline-none font-semibold text-slate-800 bg-white">
                            <option value="">اختر القطاع</option>
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.name }}</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">نبذة عن الشركة</label>
                        <textarea v-model="companyForm.bio" rows="4" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800 resize-none" placeholder="اكتب نبذة مختصرة عن خدماتك وخبراتك التقنية..."></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">رقم السجل التجاري</label>
                            <input v-model="companyForm.cr_number" type="text" dir="ltr" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800" />
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-slate-700 mb-2">الرقم الضريبي</label>
                            <input v-model="companyForm.tax_number" type="text" dir="ltr" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800" />
                        </div>
                    </div>

                    <button type="submit" :disabled="companyForm.processing" class="px-6 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-md shadow-blue-600/20 transition-all duration-300 disabled:opacity-60">
                        {{ companyForm.processing ? 'جاري الحفظ...' : 'حفظ البيانات' }}
                    </button>
                </form>
            </div>

            <!-- تبويب: المستندات الرسمية -->
            <div v-if="activeTab === 'documents'" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <h2 class="font-bold text-slate-900 mb-2">المستندات الرسمية</h2>
                <p class="text-sm text-slate-500 font-semibold mb-6">ارفع نسخة واضحة من المستندات التالية لتوثيق حسابك والبدء في استقبال طلبات التسعير.</p>

                <div class="space-y-4">
                    <div
                        v-for="doc in documents"
                        :key="doc.key"
                        class="border border-slate-100 rounded-xl p-5"
                    >
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg flex items-center justify-center shrink-0"
                                     :class="doc.uploaded ? 'bg-green-50 text-green-600' : 'bg-slate-100 text-slate-400'">
                                    <svg v-if="doc.uploaded" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                                </div>
                                <div>
                                    <p class="font-bold text-slate-800 text-sm">{{ doc.label }}</p>
                                    <p class="text-xs font-semibold" :class="doc.uploaded ? 'text-green-600' : 'text-slate-400'">
                                        {{ doc.uploaded ? 'تم الرفع بنجاح' : 'لم يُرفع بعد' }}
                                    </p>
                                </div>
                            </div>
                            <span v-if="doc.required" class="text-[10px] font-bold text-red-500 bg-red-50 px-2 py-1 rounded-full">مطلوب</span>
                        </div>

                        <label class="flex items-center justify-center gap-2 border-2 border-dashed border-slate-200 rounded-lg py-4 cursor-pointer hover:border-blue-400 hover:bg-blue-50/30 transition-all duration-300">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                            <span class="text-sm font-bold text-slate-500">{{ doc.uploaded ? 'استبدال الملف' : 'اضغط لرفع الملف (PDF, JPG)' }}</span>
                            <input type="file" class="hidden" accept=".pdf,.jpg,.jpeg,.png" @change="e => handleFileUpload(doc.key, e)" />
                        </label>
                    </div>
                </div>

                <div class="mt-6 bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-start gap-3">
                    <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="text-xs text-blue-800 font-bold leading-relaxed">
                        بعد رفع جميع المستندات المطلوبة، هيتم مراجعتها من فريق B2B Link خلال 24-48 ساعة عمل، وهيوصلك إشعار فور اكتمال التوثيق.
                    </p>
                </div>
            </div>

            <!-- تبويب: إعدادات الحساب -->
            <div v-if="activeTab === 'account'" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 sm:p-8">
                <h2 class="font-bold text-slate-900 mb-6">إعدادات الحساب</h2>
                <form @submit.prevent="submitAccount" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">البريد الإلكتروني</label>
                        <input v-model="accountForm.email" type="email" dir="ltr" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800" />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">رقم الجوال</label>
                        <input v-model="accountForm.phone" type="tel" dir="ltr" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800" />
                    </div>

                    <hr class="border-slate-100 my-6" />

                    <h3 class="font-bold text-slate-800 text-sm mb-1">تغيير كلمة المرور</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <input v-model="accountForm.password" type="password" placeholder="كلمة المرور الجديدة" dir="ltr" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800" />
                        <input v-model="accountForm.password_confirmation" type="password" placeholder="تأكيد كلمة المرور" dir="ltr" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 outline-none transition-all font-semibold text-slate-800" />
                    </div>

                    <button type="submit" :disabled="accountForm.processing" class="px-6 py-3 bg-blue-600 text-white font-bold rounded-xl hover:bg-blue-700 shadow-md shadow-blue-600/20 transition-all duration-300 disabled:opacity-60">
                        {{ accountForm.processing ? 'جاري الحفظ...' : 'حفظ التغييرات' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'
import DashboardLayout from '../../Layouts/DashboardLayout.vue'

defineOptions({
    layout: (h, page) => h(DashboardLayout, { pageTitle: 'الملف الشخصي' }, () => page)
})

const props = defineProps({
    supplier: Object,     // بيانات الشركة الحالية من السيرفر
    categories: {
        type: Array,
        default: () => []
    },
    uploadedDocuments: {
        // مصفوفة أسماء المفاتيح المرفوعة فعلياً، قادمة من السيرفر: ['cr_certificate']
        type: Array,
        default: () => []
    },
})

const tabs = [
    {
        value: 'company', label: 'بيانات الشركة',
        icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2M5 21h2m0 0h10M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 6v-3a1 1 0 011-1h0a1 1 0 011 1v3"></path></svg>',
    },
    {
        value: 'documents', label: 'المستندات الرسمية',
        icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>',
    },
    {
        value: 'account', label: 'إعدادات الحساب',
        icon: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path></svg>',
    },
]

const activeTab = ref('company')

// ---- بيانات الشركة ----
const companyForm = useForm({
    company_name: props.supplier?.company_name || '',
    category_id: props.supplier?.category_id || '',
    bio: props.supplier?.bio || '',
    cr_number: props.supplier?.cr_number || '',
    tax_number: props.supplier?.tax_number || '',
})

function submitCompany() {
    companyForm.post('/supplier/profile/company', {
        preserveScroll: true,
    })
}

// ---- إعدادات الحساب ----
const accountForm = useForm({
    email: props.supplier?.email || '',
    phone: props.supplier?.phone || '',
    password: '',
    password_confirmation: '',
})

function submitAccount() {
    accountForm.post('/supplier/profile/account', {
        preserveScroll: true,
        onSuccess: () => accountForm.reset('password', 'password_confirmation'),
    })
}

// ---- المستندات ----
const documentDefs = [
    { key: 'cr_certificate', label: 'السجل التجاري', required: true },
    { key: 'tax_certificate', label: 'شهادة الهوية الضريبية', required: true },
    { key: 'authorized_signatory_id', label: 'هوية المفوض بالتوقيع', required: false },
]

const documents = ref(
    documentDefs.map(d => ({ ...d, uploaded: props.uploadedDocuments.includes(d.key) }))
)

function handleFileUpload(key, event) {
    const file = event.target.files?.[0]
    if (!file) return

    const uploadForm = useForm({ document: file })
    uploadForm.post(`/supplier/profile/documents/${key}`, {
        preserveScroll: true,
        onSuccess: () => {
            const doc = documents.value.find(d => d.key === key)
            if (doc) doc.uploaded = true
        },
    })
}
</script>

<template>
    <div class="p-6 max-w-7xl mx-auto">
        <!-- الهيدر وأزرار التحكم -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">إدارة الفئات (Categories)</h1>
                <p class="text-sm text-gray-500 mt-1">إضافة، تعديل، وتنظيم الفئات والهيكلية الشجرية للمنصة.</p>
            </div>
            <button
                @click="openCreateModal"
                class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white font-medium rounded-lg hover:bg-indigo-700 transition"
            >
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                إضافة فئة جديدة
            </button>
        </div>

        <!-- شريط البحث والفلترة -->
        <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-100 mb-6 flex flex-col md:flex-row gap-4">
            <div class="flex-1 relative">
                <input
                    v-model="search"
                    type="text"
                    placeholder="ابحث باسم الفئة أو الـ Slug..."
                    class="w-full pl-4 pr-10 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                />
                <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
        </span>
            </div>
            <div class="w-full md:w-64">
                <select
                    v-model="parentIdFilter"
                    class="w-full py-2 px-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                >
                    <option value="">كل الفئات</option>
                    <option value="root">الفئات الرئيسية فقط</option>
                    <option v-for="parent in parentCategories" :key="parent.id" :value="parent.id">
                        فرعي من: {{ parent.name }}
                    </option>
                </select>
            </div>
        </div>

        <!-- جدول عرض البيانات -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <table class="w-full text-right border-collapse">
                <thead>
                <tr class="bg-gray-50 border-b border-gray-100 text-gray-600 text-sm font-semibold">
                    <th class="p-4">الأيقونة</th>
                    <th class="p-4">الاسم</th>
                    <th class="p-4">الـ Slug</th>
                    <th class="p-4">الفئة الأب</th>
                    <th class="p-4">الترتيب</th>
                    <th class="p-4">الحالة</th>
                    <th class="p-4 text-left">العمليات</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                <tr v-for="category in categories.data" :key="category.id" class="hover:bg-gray-50/50 transition">
                    <td class="p-4">
              <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-100 text-gray-600 font-mono text-xs">
                {{ category.icon || '—' }}
              </span>
                    </td>
                    <td class="p-4 font-medium text-gray-900">{{ category.name }}</td>
                    <td class="p-4 text-gray-500 font-mono text-xs">{{ category.slug }}</td>
                    <td class="p-4">
              <span v-if="category.parent" class="px-2 py-1 bg-blue-50 text-blue-700 rounded-md text-xs">
                {{ category.parent.name }}
              </span>
                        <span v-else class="text-gray-400 text-xs">رئيسية (Root)</span>
                    </td>
                    <td class="p-4 text-gray-600">{{ category.sort_order }}</td>
                    <td class="p-4">
              <span :class="category.is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700'" class="px-2 py-1 rounded-md text-xs font-medium">
                {{ category.is_active ? 'نشط' : 'موقف' }}
              </span>
                    </td>
                    <td class="p-4 text-left space-x-2 space-x-reverse">
                        <button @click="openEditModal(category)" class="text-indigo-600 hover:text-indigo-900 font-medium">تعديل</button>
                        <button @click="confirmDelete(category)" class="text-red-600 hover:text-red-900 font-medium">حذف</button>
                    </td>
                </tr>
                <tr v-if="categories.data.length === 0">
                    <td colspan="7" class="p-8 text-center text-gray-400">لا توجد فئات مطابقة للبحث حالياً.</td>
                </tr>
                </tbody>
            </table>

            <!-- الباجينيشن (Pagination) -->
            <div v-if="categories.links.length > 3" class="p-4 border-t border-gray-100 flex items-center justify-center gap-1">
                <component
                    :is="link.url ? 'Link' : 'span'"
                    v-for="(link, index) in categories.links"
                    :key="index"
                    :href="link.url"
                    v-html="link.label"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition"
                    :class="[
            link.active ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-100',
            !link.url ? 'text-gray-300 cursor-not-allowed' : ''
          ]"
                />
            </div>
        </div>

        <!-- Modal: إضافة وتعديل فئة -->
        <div v-if="showFormModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden transform transition-all">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-900">{{ isEditMode ? 'تعديل الفئة' : 'إضافة فئة جديدة' }}</h3>
                    <button @click="showFormModal = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form @submit.prevent="submitForm" class="p-6 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">اسم الفئة</label>
                        <input v-model="form.name" @input="generateSlug" type="text" class="w-full py-2 px-3 border border-gray-300 rounded-lg text-sm" required />
                        <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">الـ Slug (الرابط الفريد)</label>
                        <input v-model="form.slug" type="text" class="w-full py-2 px-3 border border-gray-300 rounded-lg text-sm font-mono text-xs" required />
                        <p v-if="form.errors.slug" class="text-red-500 text-xs mt-1">{{ form.errors.slug }}</p>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">الفئة الأب (إن وجدت)</label>
                        <select v-model="form.parent_id" class="w-full py-2 px-3 border border-gray-300 rounded-lg text-sm">
                            <option :value="null">بدون (فئة رئيسية)</option>
                            <option v-for="parent in parentCategories" :key="parent.id" :value="parent.id" :disabled="isEditMode && parent.id === selectedCategory?.id">
                                {{ parent.name }}
                            </option>
                        </select>
                        <p v-if="form.errors.parent_id" class="text-red-500 text-xs mt-1">{{ form.errors.parent_id }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">الأيقونة (كود أو اسم)</label>
                            <input v-model="form.icon" type="text" class="w-full py-2 px-3 border border-gray-300 rounded-lg text-sm" placeholder="folder-icon" />
                            <p v-if="form.errors.icon" class="text-red-500 text-xs mt-1">{{ form.errors.icon }}</p>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1">ترتيب العرض</label>
                            <input v-model="form.sort_order" type="number" min="0" class="w-full py-2 px-3 border border-gray-300 rounded-lg text-sm" required />
                            <p v-if="form.errors.sort_order" class="text-red-500 text-xs mt-1">{{ form.errors.sort_order }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">الوصف</label>
                        <textarea v-model="form.description" rows="2" class="w-full py-2 px-3 border border-gray-300 rounded-lg text-sm"></textarea>
                        <p v-if="form.errors.description" class="text-red-500 text-xs mt-1">{{ form.errors.description }}</p>
                    </div>

                    <div class="flex items-center gap-2 pt-2">
                        <input v-model="form.is_active" type="checkbox" id="is_active" class="rounded text-indigo-600 focus:ring-indigo-500" />
                        <label id="is_active" class="text-sm font-medium text-gray-700">تفعيل القسم ونشره بالموقع</label>
                    </div>

                    <div class="pt-4 border-t border-gray-100 flex justify-end gap-2">
                        <button type="button" @click="showFormModal = false" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">إلغاء</button>
                        <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-medium hover:bg-indigo-700 disabled:opacity-50">
                            {{ form.processing ? 'جاري الحفظ...' : 'حفظ التغييرات' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal: تأكيد الحذف -->
        <div v-if="showDeleteModal" class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-xl shadow-xl w-full max-w-sm overflow-hidden p-6 text-center">
                <div class="w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.34.192 3 1.732 3z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">هل أنت متأكد من الحذف؟</h3>
                <p class="text-sm text-gray-500 mb-6">سيتم نقل الفئة "{{ selectedCategory?.name }}" إلى سلة المهملات. لا يمكن إتمام العملية إذا كانت تحتوي على فئات فرعية.</p>
                <div class="flex justify-center gap-2">
                    <button @click="showDeleteModal = false" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">إلغاء</button>
                    <button @click="executeDelete" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">تأكيد الحذف النهائي</button>
                </div>
            </div>
        </div>

    </div>
</template>

<script setup>
import { ref, watch } from 'vue'
import { Link, useForm, router } from '@inertiajs/vue3'
import debounce from 'lodash/debounce'

// الاستقبال من الـ Controller
const props = defineProps({
    categories: Object,
    parentCategories: Array,
    filters: Object
})

// متغيرات الفلترة والبحث
const search = ref(props.filters.search || '')
const parentIdFilter = ref(props.filters.parent_id || '')

// حالات الـ Modals البيانات المؤقتة
const showFormModal = ref(false)
const showDeleteModal = ref(false)
const isEditMode = ref(false)
const selectedCategory = ref(null)

// استخدام useForm من Inertia للتحكم بالمدخلات والأخطاء والـ processing تلقائياً
const form = useForm({
    name: '',
    slug: '',
    parent_id: null,
    icon: '',
    sort_order: 0,
    description: '',
    is_active: true
})

// مراقبة حقول البحث والفلترة مع تطبيق Debounce لتفادي إرهاق السيرفر بالطلبات
watch([search, parentIdFilter], debounce(() => {
    router.get(route('categories.index'), {
        search: search.value,
        parent_id: parentIdFilter.value
    }, {
        preserveState: true,
        replace: true
    })
}, 300))

// توليد تلقائي للـ Slug بناءً على الاسم المكتوب
const generateSlug = () => {
    if (!isEditMode.value) {
        form.slug = form.name
            .toLowerCase()
            .replace(/[^a-z0-9\u0600-\u06FF\s]/g, '') // يدعم الحروف العربية والانجليزية والأرقام
            .replace(/\s+/g, '-')
    }
}

// فتح مودال الإضافة وتصفير الفورم
const openCreateModal = () => {
    isEditMode.value = false
    selectedCategory.value = null
    form.reset()
    form.clearErrors()
    showFormModal.value = true
}

// فتح مودال التعديل وتعبئة البيانات القادمة من السطر
const openEditModal = (category) => {
    isEditMode.value = true
    selectedCategory.value = category
    form.clearErrors()

    form.name = category.name
    form.slug = category.slug
    form.parent_id = category.parent_id
    form.icon = category.icon || ''
    form.sort_order = category.sort_order
    form.description = category.description || ''
    form.is_active = !!category.is_active

    showFormModal.value = true
}

// إرسال البيانات (إما إضافة أو تحديث)
const submitForm = () => {
    if (isEditMode.value) {
        form.put(route('categories.update', selectedCategory.value.id), {
            onSuccess: () => showFormModal.value = false
        })
    } else {
        form.post(route('categories.store'), {
            onSuccess: () => showFormModal.value = false
        })
    }
}

// فتح مودال حذف الفئة
const confirmDelete = (category) => {
    selectedCategory.value = category
    showDeleteModal.value = true
}

// تنفيذ طلب الحذف الفعلي للـ Controller عبر الإرسال بـ router
const executeDelete = () => {
    router.delete(route('categories.destroy', selectedCategory.value.id), {
        onSuccess: () => showDeleteModal.value = false
    })
}
</script>

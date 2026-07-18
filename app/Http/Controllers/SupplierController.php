<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contract;
use App\Models\Request as RfqRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class SupplierController extends Controller
{
    /**
     * نظرة عامة - لوحة تحكم المزود الرئيسية
     * GET /supplier/dashboard
     */
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $profile = $user->supplierProfile;

        return Inertia::render('Supplier/Dashboard', [
            'stats' => [
                'active_rfqs_count' => $this->availableRfqsQuery($user)->count(),
                'submitted_quotes' => $user->offers()->count(),
                'signed_contracts' => $user->contracts()->where('contracts.status', 'fully_signed')->count(),
                'profile_completion' => $this->calculateProfileCompletion($user),
            ],
            'recentRfqs' => $this->availableRfqsQuery($user)
                ->latest()
                ->take(5)
                ->get()
                ->map(fn ($rfq) => $this->transformRfq($rfq)),
            'profileSteps' => $this->profileSteps($user),
        ]);
    }

    /**
     * قائمة طلبات التسعير المتاحة
     * GET /supplier/rfqs
     */
    public function rfqsIndex(Request $request)
    {
        $user = Auth::user();

        return Inertia::render('Supplier/Rfqs', [
            'rfqs' => $this->availableRfqsQuery($user)
                ->latest()
                ->get()
                ->map(fn ($rfq) => $this->transformRfq($rfq)),
            'categories' => Category::select('id', 'name')->get(),
        ]);
    }

    /**
     * تفاصيل طلب تسعير معيّن
     * GET /supplier/rfqs/{rfq}
     */
    public function rfqsShow(Request $request, RfqRequest $rfq)
    {
        return Inertia::render('Supplier/RfqShow', [
            'rfq' => $this->transformRfq($rfq, detailed: true),
        ]);
    }

    /**
     * تقديم عرض سعر على طلب تسعير (Offer)
     * POST /supplier/rfqs/{rfq}/quote
     */
    public function submitQuote(Request $request, RfqRequest $rfq)
    {
        $user = Auth::user();

        abort_unless($user->supplierProfile?->isVerified(), 403, 'يجب توثيق الحساب أولاً قبل تقديم عروض الأسعار.');

        $validated = $request->validate([
            'price' => ['required', 'numeric', 'min:0'],
            'duration_days' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $user->supplierProfile->offers()->create([
            'request_id' => $rfq->id,
            ...$validated,
        ]);

        return redirect()->route('supplier.rfqs.index')
            ->with('status', 'تم إرسال عرض السعر بنجاح.');
    }

    /**
     * قائمة العقود
     * GET /supplier/contracts
     */
    public function contractsIndex(Request $request)
    {
        $user = Auth::user();

        return Inertia::render('Supplier/Contracts', [
            'contracts' => $user->contracts()
                ->with(['deal.request.buyerProfile.user']) // جلب العلاقات لعرض اسم العميل والعنوان
                ->latest()
                ->get()
                ->map(fn ($contract) => [
                    'id' => $contract->id,
                    'title' => $contract->deal->request->title ?? 'عقد تنفيذ',
                    'client_name' => $contract->deal->request->buyerProfile->user->name ?? 'غير معروف',
                    'reference' => $contract->reference_no,
                    'status' => $contract->status,
                    'date' => $contract->created_at->format('Y-m-d'),
                    'document_url' => $contract->file_path ? Storage::url($contract->file_path) : null,
                ]),
        ]);
    }

    /**
     * توقيع عقد
     */
    public function signContract(Request $request, Contract $contract)
    {
        $user = Auth::user();

        // التحقق من أن المورد الحالي هو صاحب الصفقة المرتبطة بالعقد
        abort_if($contract->deal?->supplier_profile_id !== $user->supplierProfile?->id, 403);

        $contract->update([
            'status' => 'fully_signed', // بناءً على السكوب الخاص بك fullySigned
            'updated_at' => now(),
        ]);

        return redirect()->route('supplier.contracts.index')
            ->with('status', 'تم توقيع العقد بنجاح.');
    }

    /**
     * صفحة الملف الشخصي
     * GET /supplier/profile
     */
    public function profileEdit(Request $request)
    {
        $user = Auth::user();
        $profile = $user->supplierProfile;

        return Inertia::render('Supplier/Profile', [
            'supplier' => [
                'company_name' => $profile?->company_name,
                'category_id' => $profile?->category_id,
                'bio' => $profile?->bio,
                'cr_number' => $profile?->commercial_registration,
                'tax_number' => $profile?->national_id,
                'email' => $user->email,
                'phone' => $user->phone,
            ],
            'categories' => Category::select('id', 'name')->get(),
            'uploadedDocuments' => $profile ? $profile->documents()->pluck('type') : [],
        ]);
    }

    /**
     * تحديث بيانات الشركة داخل جدول الـ SupplierProfile
     */
    public function updateCompany(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'address' => ['nullable', 'string', 'max:500'],
            'website' => ['nullable', 'url', 'max:255'],
        ]);

        $user->supplierProfile()->updateOrCreate(
            ['user_id' => $user->id],
            $validated
        );

        return back()->with('status', 'تم تحديث بيانات الشركة بنجاح.');
    }

    /**
     * تحديث إعدادات الحساب الأساسية في جدول Users
     */
    public function updateAccount(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['nullable', 'confirmed', 'min:8'],
        ]);

        $user->email = $validated['email'];
        $user->phone = $validated['phone'];

        if (! empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }

        $user->save();

        return back()->with('status', 'تم تحديث إعدادات الحساب بنجاح.');
    }

    /**
     * رفع مستند رسمي وحفظه في جدول الـ SupplierDocuments
     */
    public function uploadDocument(Request $request, string $docType)
    {
        $user = Auth::user();
        $profile = $user->supplierProfile;

        abort_unless($profile, 403, 'يجب إعداد ملف الشركة أولاً قبل رفع المستندات.');

        $request->validate([
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $path = $request->file('document')->store("suppliers/{$user->id}/documents", 'private');

        $profile->documents()->updateOrCreate(
            ['type' => $docType],
            [
                'file_path' => $path,
                'original_name' => $request->file('document')->getClientOriginalName(),
                'file_size' => $request->file('document')->getSize(),
                'status' => 'pending',
            ]
        );

        $this->refreshVerificationStatus($profile);

        return back()->with('status', 'تم رفع المستند بنجاح، بانتظار المراجعة.');
    }

    /**
     * صفحة الأحداث والفعاليات
     */
    public function eventsIndex()
    {
        return Inertia::render('Supplier/Events/Index');
    }

    /*
    |--------------------------------------------------------------------------
    | Private Helpers
    |--------------------------------------------------------------------------
    */

    private function availableRfqsQuery($user)
    {
        $profile = $user->supplierProfile;

        return RfqRequest::openForOffers()
            ->when($profile?->category_id, fn ($q) => $q->where('category_id', $profile->category_id));
    }

    private function transformRfq($rfq, bool $detailed = false): array
    {
        return [
            'id' => $rfq->id,
            'title' => $rfq->title,
            'description' => $rfq->description,
            'reference' => $rfq->reference_no,
            'category_name' => $rfq->category->name ?? null,
            'category_id' => $rfq->category_id,
            'budget_min' => $rfq->budget_min,
            'budget_max' => $rfq->budget_max,
            'deadline' => optional($rfq->offers_deadline)->format('Y-m-d'),
            'posted_since' => $rfq->created_at?->diffForHumans(),
        ];
    }

    private function calculateProfileCompletion($user): int
    {
        $steps = $this->profileSteps($user);
        $done = collect($steps)->where('done', true)->count();

        return $steps ? (int) round(($done / count($steps)) * 100) : 0;
    }

    private function profileSteps($user): array
    {
        $profile = $user->supplierProfile;

        return [
            ['label' => 'البيانات الأساسية', 'done' => true],
            ['label' => 'بيانات الشركة', 'done' => filled($profile?->company_name)],
            ['label' => 'رفع المستندات الرسمية', 'done' => $profile ? $profile->documents()->count() >= 2 : false],
            ['label' => 'مراجعة وتوثيق الإدارة', 'done' => $profile ? $profile->isVerified() : false],
        ];
    }

    private function refreshVerificationStatus($profile): void
    {
        if ($profile->documents()->count() >= 2 && $profile->verification_status === 'draft') {
            $profile->update(['verification_status' => 'pending']);
        }
    }
}

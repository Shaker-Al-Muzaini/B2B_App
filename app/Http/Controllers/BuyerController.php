<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\Offer;
use App\Models\Contract;

class BuyerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // جلب ملف المشتري المرتبط بالمستخدم الحالي
        $profile = $user->buyerProfile;

        // 1. حساب عدد طلبات التسعير (Requests) النشطة المنشورة بواسطة هذا المشتري
        $activeRfqsCount = $profile ? $profile->requests()->where('status', 'active')->count() : 0;

        // 2. حساب عروض الأسعار المستلمة (Offers) المقدمة على طلبات هذا المشتري
        $submittedQuotesCount = 0;
        if ($profile) {
            // جلب معرفات طلبات المشتري الحالي
            $requestIds = $profile->requests()->pluck('id');
            // حساب العروض (Offers) المرتبطة بطلبات المشتري
            $submittedQuotesCount = Offer::whereIn('request_id', $requestIds)->count();
        }

        // 3. حساب عدد العقود (Contracts) الموقعة بالكامل المرتبطة بصفقات (Deals) هذا المشتري
        $signedContractsCount = 0;
        if ($profile) {
            // جلب معرفات الصفقات (Deals) التابعة للمشتري
            $dealIds = $profile->deals()->pluck('id');
            // حساب العقود التي حالتها مكتملة التوقيع (fully_signed) بناءً على الـ Scopes الموجودة في الموديل
            $signedContractsCount = Contract::whereIn('deal_id', $dealIds)
                ->fullySigned()
                ->count();
        }

        // 4. حساب ديناميكي دقيق لنسبة اكتمال ملف المنشأة (شاشتك الحالية)
        $profileCompletion = 25; // نسبة افتراضية للبيانات الأساسية

        $step1 = true;
        $step2 = false;
        $step3 = false;
        $step4 = false;

        if ($profile) {
            // فحص السجل التجاري (تفاصيل السجل التجاري)
            if (!empty($profile->commercial_register) || !empty($profile->cr_number)) {
                $profileCompletion += 25;
                $step2 = true;
            }
            // فحص الملفات المرفوعة (المستندات الرسمية)
            if (!empty($profile->tax_certificate) || !empty($profile->vat_number)) {
                $profileCompletion += 25;
                $step3 = true;
            }
            // فحص توثيق الحساب من قبل الإدارة
            if ($user->is_verified) {
                $profileCompletion += 25;
                $step4 = true;
            }
        }

        $profileSteps = [
            ['label' => 'البيانات الأساسية للمنشأة', 'done' => $step1],
            ['label' => 'تفاصيل السجل التجاري', 'done' => $step2],
            ['label' => 'رفع المستندات الرسمية', 'done' => $step3],
            ['label' => 'مراجعة وتوثيق الإدارة', 'done' => $step4],
        ];

        // 5. جلب آخر 3 طلبات تسعير منشورة من قبل المشتري لعرضها في جدول اللوحة
        $recentRfqs = $profile ? $profile->requests()->latest()->take(3)->get()->map(function($request) {
            return [
                'id' => $request->id,
                'title' => $request->title,
                // جلب اسم القسم والأيقونة عبر علاقة الفئة (Category) المتوفرة في مشروعك
                'category_name' => $request->category?->name ?? 'عام',
                'category_icon' => $request->category?->icon ?? '✦',
                'posted_since' => $request->created_at?->diffForHumans() ?? 'غير محدد',
            ];
        }) : [];

        // إرسال البيانات بشكل متوافق تماماً مع الواجهة الرسومية (Vue Props)
        return Inertia::render('Buyer/Dashboard', [
            'stats' => [
                'active_rfqs_count' => $activeRfqsCount,
                'submitted_quotes' => $submittedQuotesCount,
                'signed_contracts' => $signedContractsCount,
                'profile_completion' => $profileCompletion,
            ],
            'recentRfqs' => $recentRfqs,
            'profileSteps' => $profileSteps
        ]);
    }

    public function requestsIndex()
    {
        $user = Auth::user();
        $profile = $user->buyerProfile;

        // جلب كافة طلبات التسعير التي أنشأها هذا المشتري مع ربطها بالأقسام وعروض الأسعار المستلمة
        $requests = $profile ? $profile->requests()->with(['category'])->withCount('offers')->latest()->get() : [];

        return Inertia::render('Buyer/Requests/Index', [
            'requests' => $requests
        ]);
    }
}

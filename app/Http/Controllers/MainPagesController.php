<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Request as RfqRequest; // لمنع التعارض مع Illuminate\Http\Request
use App\Models\SupplierProfile;
use Inertia\Inertia;
use Inertia\Response;

class MainPagesController extends Controller
{
    /**
     * عرض الصفحة الرئيسية للمنصة (Landing Page)
     */
    public function home(): Response
    {
        // جلب الفئات الرئيسية النشطة فقط لعرضها في الواجهة
        $topCategories = Category::roots()->active()->orderBy('sort_order')->take(6)->get(['id', 'name', 'slug', 'icon', 'description']);

        // إحصائيات سريعة للمنصة (تُحدث لاحقاً تلقائياً)
        $stats = [
            'total_suppliers' => SupplierProfile::approved()->count(),
            'active_rfqs' => RfqRequest::published()->openForOffers()->count(),
        ];

        return Inertia::render('Main/Home', [
            'topCategories' => $topCategories,
            'stats' => $stats,
        ]);
    }

    /**
     * عرض صفحة "من نحن"
     */
    public function about(): Response
    {
        return Inertia::render('Main/About');
    }

    public function services(): Response
    {
        $categories = Category::all();

        return Inertia::render('Main/Services', [
            'categories' => $categories,
        ]);
    }

    /**
     * عرض صفحة "اتصل بنا"
     */
    public function contact(): Response
    {
        return Inertia::render('Main/Contact');
    }
}

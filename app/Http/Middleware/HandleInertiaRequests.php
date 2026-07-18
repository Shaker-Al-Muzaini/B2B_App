<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'account_type' => $request->user()->account_type, // تأكد أن هذا الحقل موجود في جدول users
                    'avatar' => $request->user()->account_type === 'admin' ? '/shaker.png' : null,
                ] : null,
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',

            // رسالة عابرة (Flash) تُقرأ مرة واحدة بعد أي redirect()->with('status', '...')
            // تُستخدم مثلاً في Dashboard.vue بعد التسجيل، أو في أي صفحة بعد نجاح عملية
            'flash' => [
                'status' => fn () => $request->session()->get('status'),
            ],
        ];
    }
}

<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
            ],
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'navigationServices' => fn () => \App\Models\Service::whereNull('parent_id')
                ->with('allChildren')
                ->orderBy('order')
                ->get(),
            'settings' => fn () => \App\Models\Setting::all()->pluck('value', 'key')->toArray(),
            'footerPages' => fn () => \App\Models\Page::where('status', true)->get(['id', 'title', 'slug']),
        ];
    }
}

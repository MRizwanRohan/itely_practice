<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\ServiceService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ServiceController extends Controller
{
    public function __construct(protected ServiceService $serviceService)
    {
    }

    public function index(Request $request)
    {
        $filters = array_merge($request->only(['search']), ['parent_id' => null]);
        $services = $this->serviceService->list($filters, 20);

        return Inertia::render('Services/Index', [
            'services' => $services,
            'filters' => $request->only(['search']),
        ]);
    }

    public function show(string $slug)
    {
        $service = Service::with([
            'children',
            'forms' => function ($query) {
                $query->with('fields')->where('status', 'active');
            },
        ])->where('slug', $slug)->firstOrFail();

        return Inertia::render('Services/Show', [
            'service' => $service,
        ]);
    }
}

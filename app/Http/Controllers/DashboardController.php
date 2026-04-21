<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $submissions = \App\Models\FormSubmission::where('user_id', $user->id)
            ->with(['form.service'])
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'total_requests' => \App\Models\FormSubmission::where('user_id', $user->id)->count(),
            'active_services' => \App\Models\FormSubmission::where('user_id', $user->id)->distinct('form_id')->count(),
            'notifications' => 0, // Placeholder
        ];

        return Inertia::render('Dashboard/Index', [
            'submissions' => $submissions,
            'stats' => $stats,
        ]);
    }
}

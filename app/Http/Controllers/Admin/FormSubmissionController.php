<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FormSubmission;
use App\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FormSubmissionController extends Controller
{
    public function index(Request $request)
    {
        $search      = $request->input('search');
        $serviceId   = $request->input('service_id');
        $readFilter  = $request->input('read_status'); // 'unread' | 'read' | ''

        $submissions = FormSubmission::with(['form.service', 'user', 'values.field'])
            ->when($search, function ($query, $search) {
                $query->where('id', $search)
                    ->orWhereHas('form', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('form.service', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('user', fn ($q) => $q->where('name', 'like', "%{$search}%")
                                                        ->orWhere('email', 'like', "%{$search}%"));
            })
            ->when($serviceId, fn ($q) => $q->whereHas('form.service', fn ($q2) => $q2->where('id', $serviceId)))
            ->when($readFilter === 'unread', fn ($q) => $q->where('is_read', false))
            ->when($readFilter === 'read',   fn ($q) => $q->where('is_read', true))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Submissions/Index', [
            'submissions'  => $submissions,
            'filters'      => $request->only(['search', 'read_status', 'service_id']),
            'services'     => Service::orderBy('name')->get(['id', 'name']),
            'unread_count' => FormSubmission::where('is_read', false)->count(),
        ]);
    }

    /**
     * Mark a single submission as read.
     */
    public function markRead(FormSubmission $submission)
    {
        $submission->update(['is_read' => true]);

        return back();
    }

    /**
     * Mark ALL submissions as read in one query.
     */
    public function markAllRead()
    {
        FormSubmission::where('is_read', false)->update(['is_read' => true]);

        return back();
    }
}

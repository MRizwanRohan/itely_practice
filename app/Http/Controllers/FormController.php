<?php

namespace App\Http\Controllers;

use App\Services\FormBuilderService;
use App\Services\FormSubmissionService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class FormController extends Controller
{
    public function __construct(
        protected FormBuilderService $builderService,
        protected FormSubmissionService $submissionService,
    ) {}

    public function show(string $slug)
    {
        $form = $this->builderService->findBySlug($slug);

        abort_unless($form && $form->status === 'active', 404);

        return Inertia::render('Forms/Render', [
            'form' => $form->load('fields', 'service'),
        ]);
    }

    public function submit(Request $request, string $slug)
    {
        $form = $this->builderService->findBySlug($slug);

        abort_unless($form && $form->status === 'active', 404);

        $submission = $this->submissionService->submit(
            $form,
            $request->all(),
            $request->user(),
        );

        return redirect()->back()->with('success', 'Your submission has been received.');
    }
}

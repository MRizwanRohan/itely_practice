<?php

namespace App\Services;

use App\Models\Form;
use App\Models\FormSubmission;
use App\Models\User;
use App\Repositories\Interfaces\FormSubmissionRepositoryInterface;
use App\Repositories\Interfaces\FormSubmissionValueRepositoryInterface;
use App\Repositories\Interfaces\FormFieldRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\UploadedFile;
use App\Services\ImageUploadService;

class FormSubmissionService
{
    public function __construct(
        protected FormSubmissionRepositoryInterface $submissionRepository,
        protected FormSubmissionValueRepositoryInterface $valueRepository,
        protected FormServiceResolver $resolver,
        protected ImageUploadService $imageUploadService,
    ) {}

    public function submit(Form $form, array $payload, ?User $user = null): FormSubmission
    {
        $fields = $form->fields;
        $validated = Validator::make($payload, $this->buildRules($fields))->validate();

        return DB::transaction(function () use ($form, $validated, $payload, $user, $fields) {
            $submission = $this->submissionRepository->create([
                'form_id' => $form->id,
                'user_id' => $user?->id,
            ]);

            $values = [];

            foreach ($fields as $field) {
                $fieldValue = $this->normalizeValue($field, $payload[$field->name] ?? null);

                $values[] = [
                    'submission_id' => $submission->id,
                    'field_id' => $field->id,
                    'value' => $fieldValue,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            $this->valueRepository->createMany($values);

            $this->resolver->resolve($form)->handle($submission, $validated);

            return $submission;
        });
    }

    protected function buildRules($fields): array
    {
        $rules = [];

        foreach ($fields as $field) {
            $fieldRules = [];

            if (!empty($field->validation_rules)) {
                $fieldRules = is_array($field->validation_rules)
                    ? $field->validation_rules
                    : explode('|', $field->validation_rules);
            }

            if ($field->type === 'file') {
                $fieldRules[] = 'file';
            }

            if ($field->type === 'checkbox' && !in_array('array', $fieldRules, true)) {
                $fieldRules[] = 'array';
            }

            if ($field->is_required && !in_array('required', $fieldRules, true)) {
                array_unshift($fieldRules, 'required');
            }

            if (!empty($fieldRules)) {
                $rules[$field->name] = $fieldRules;
            }
        }

        return $rules;
    }

    protected function normalizeValue($field, $value): ?string
    {
        if ($field->type === 'file' && $value instanceof UploadedFile) {
            return $this->imageUploadService->uploadToPublicDir($value, 'uploads/form-submissions');
        }

        if (is_array($value)) {
            return json_encode($value);
        }

        return $value !== null ? (string) $value : null;
    }
}

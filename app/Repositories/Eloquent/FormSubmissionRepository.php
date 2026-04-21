<?php

namespace App\Repositories\Eloquent;

use App\Models\FormSubmission;
use App\Repositories\Interfaces\FormSubmissionRepositoryInterface;

class FormSubmissionRepository implements FormSubmissionRepositoryInterface
{
    public function create(array $data): FormSubmission
    {
        return FormSubmission::create($data);
    }
}

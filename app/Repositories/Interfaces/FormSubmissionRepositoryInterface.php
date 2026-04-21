<?php

namespace App\Repositories\Interfaces;

use App\Models\FormSubmission;

interface FormSubmissionRepositoryInterface
{
    public function create(array $data): FormSubmission;
}

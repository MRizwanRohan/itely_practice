<?php

namespace App\Repositories\Interfaces;

use App\Models\FormSubmissionValue;

interface FormSubmissionValueRepositoryInterface
{
    public function create(array $data): FormSubmissionValue;
    public function createMany(array $values): void;
}

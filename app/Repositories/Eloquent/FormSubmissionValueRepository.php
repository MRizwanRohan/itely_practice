<?php

namespace App\Repositories\Eloquent;

use App\Models\FormSubmissionValue;
use App\Repositories\Interfaces\FormSubmissionValueRepositoryInterface;

class FormSubmissionValueRepository implements FormSubmissionValueRepositoryInterface
{
    public function create(array $data): FormSubmissionValue
    {
        return FormSubmissionValue::create($data);
    }

    public function createMany(array $values): void
    {
        foreach ($values as $value) {
            $this->create($value);
        }
    }
}

<?php

namespace App\Repositories\Interfaces;

use App\Models\FormField;

interface FormFieldRepositoryInterface
{
    public function create(array $data): FormField;
    public function update(FormField $field, array $data): FormField;
    public function delete(FormField $field): bool;
    public function saveMany(array $fieldsData, int $formId): void;
}

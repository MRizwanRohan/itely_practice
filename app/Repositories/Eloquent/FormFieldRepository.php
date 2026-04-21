<?php

namespace App\Repositories\Eloquent;

use App\Models\FormField;
use App\Repositories\Interfaces\FormFieldRepositoryInterface;
use Illuminate\Support\Facades\DB;

class FormFieldRepository implements FormFieldRepositoryInterface
{
    public function create(array $data): FormField
    {
        return FormField::create($this->normalize($data));
    }

    public function update(FormField $field, array $data): FormField
    {
        $field->update($this->normalize($data));

        return $field;
    }

    public function delete(FormField $field): bool
    {
        return $field->delete();
    }

    public function saveMany(array $fieldsData, int $formId): void
    {
        DB::transaction(function () use ($fieldsData, $formId) {
            $processed = [];

            foreach ($fieldsData as $index => $fieldData) {
                $fieldData['form_id'] = $formId;
                $fieldData['order_index'] = $index + 1;

                if (!empty($fieldData['options']) && is_string($fieldData['options'])) {
                    $fieldData['options'] = json_decode($fieldData['options'], true) ?: [];
                }

                $field = null;
                if (!empty($fieldData['id']) && is_numeric($fieldData['id'])) {
                    $field = FormField::where('form_id', $formId)
                        ->find($fieldData['id']);
                }

                if ($field) {
                    $this->update($field, $fieldData);
                    $processed[] = $field->id;
                    continue;
                }

                $field = $this->create($fieldData);
                $processed[] = $field->id;
            }

            FormField::where('form_id', $formId)
                ->whereNotIn('id', $processed)
                ->delete();
        });
    }

    protected function normalize(array $data): array
    {
        return [
            'form_id' => $data['form_id'],
            'label' => $data['label'],
            'name' => $data['name'],
            'type' => $data['type'],
            'placeholder' => $data['placeholder'] ?? null,
            'column_span' => $data['column_span'] ?? 12,
            'is_required' => isset($data['is_required']) ? (bool) $data['is_required'] : false,
            'order_index' => $data['order_index'] ?? 0,
            'options' => isset($data['options']) ? $data['options'] : null,
            'validation_rules' => $data['validation_rules'] ?? null,
        ];
    }
}

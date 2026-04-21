<?php

namespace App\Services;

use App\Models\Form;
use App\Repositories\Interfaces\FormRepositoryInterface;
use App\Repositories\Interfaces\FormFieldRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FormBuilderService
{
    public function __construct(
        protected FormRepositoryInterface $formRepository,
        protected FormFieldRepositoryInterface $fieldRepository,
    ) {}

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->formRepository->paginate($filters, $perPage);
    }

    public function get(int $id): ?Form
    {
        return $this->formRepository->find($id);
    }

    public function findBySlug(string $slug): ?Form
    {
        return $this->formRepository->findBySlug($slug);
    }

    public function create(array $data): Form
    {
        $form = $this->formRepository->create($data);

        if (!empty($data['fields'])) {
            $this->fieldRepository->saveMany($data['fields'], $form->id);
            $form->load('fields');
        }

        return $form;
    }

    public function update(Form $form, array $data): Form
    {
        $updated = $this->formRepository->update($form, $data);

        if (array_key_exists('fields', $data)) {
            $this->fieldRepository->saveMany($data['fields'] ?? [], $updated->id);
            $updated->load('fields');
        }

        return $updated;
    }

    public function delete(Form $form): bool
    {
        return $this->formRepository->delete($form);
    }
}

<?php

namespace App\Repositories\Eloquent;

use App\Models\Form;
use App\Repositories\Interfaces\FormRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class FormRepository implements FormRepositoryInterface
{
    public function all(): array
    {
        return Form::with('service')->orderBy('name')->get()->toArray();
    }

    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = Form::with(['service', 'fields']);

        if (!empty($filters['service_id'])) {
            $query->where('service_id', $filters['service_id']);
        }

        if (!empty($filters['search'])) {
            $query->where('name', 'like', '%' . $filters['search'] . '%');
        }

        return $query->orderBy('name')->paginate($perPage);
    }

    public function find(int $id): ?Form
    {
        return Form::with(['service', 'fields'])->find($id);
    }

    public function findBySlug(string $slug): ?Form
    {
        return Form::with(['service', 'fields'])->where('slug', $slug)->first();
    }

    public function create(array $data): Form
    {
        return Form::create($data);
    }

    public function update(Form $form, array $data): Form
    {
        $form->update($data);

        return $form;
    }

    public function delete(Form $form): bool
    {
        return $form->delete();
    }
}

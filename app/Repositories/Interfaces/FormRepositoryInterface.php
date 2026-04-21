<?php

namespace App\Repositories\Interfaces;

use App\Models\Form;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface FormRepositoryInterface
{
    public function all(): array;
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator;
    public function find(int $id): ?Form;
    public function findBySlug(string $slug): ?Form;
    public function create(array $data): Form;
    public function update(Form $form, array $data): Form;
    public function delete(Form $form): bool;
}

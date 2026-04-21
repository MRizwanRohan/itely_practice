<?php

namespace App\Services;

use App\Models\Service;
use App\Repositories\Interfaces\ServiceRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ServiceService
{
    public function __construct(protected ServiceRepositoryInterface $serviceRepository)
    {
    }

    public function list(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        return $this->serviceRepository->paginate($filters, $perPage);
    }

    public function get(int $id): ?Service
    {
        return $this->serviceRepository->find($id);
    }

    public function create(array $data): Service
    {
        return $this->serviceRepository->create($data);
    }

    public function update(Service $service, array $data): Service
    {
        return $this->serviceRepository->update($service, $data);
    }

    public function delete(Service $service): bool
    {
        return $this->serviceRepository->delete($service);
    }
}

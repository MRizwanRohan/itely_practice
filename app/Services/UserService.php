<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;

class UserService
{
    public function __construct(
        protected UserRepositoryInterface $userRepository
    ) {}

    public function list(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        return $this->userRepository->paginate($filters, $perPage);
    }

    public function get(int $id): ?User
    {
        return $this->userRepository->find($id);
    }

    public function store(array $data): User
    {
        $role = Arr::pull($data, 'role');
        $user = $this->userRepository->create($data);

        if ($role) {
            $user->syncRoles([$role]);
        }

        return $user;
    }

    public function update(User $user, array $data): User
    {
        $role = Arr::pull($data, 'role');

        if (empty($data['password'])) {
            unset($data['password'], $data['password_confirmation']);
        }

        if (isset($data['email']) && $data['email'] !== $user->email) {
            $user->email_verified_at = null;
        }

        $user = $this->userRepository->update($user, $data);

        if ($role) {
            $user->syncRoles([$role]);
        }

        return $user;
    }

    public function destroy(User $user): bool
    {
        return $this->userRepository->delete($user);
    }
}

<?php

namespace App\Core\Modules\Auth\Repositories;

use App\Core\Base\BaseRepository;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class UserRepository extends BaseRepository
{
    public function __construct(User $model)
    {
        parent::__construct($model);
    }

    public function findByEmail(string $email): ?User
    {
        return $this->model->where('email', $email)->first();
    }

    public function findActiveById(int $id): ?User
    {
        return $this->model->where('id', $id)->where('is_active', true)->first();
    }

    public function getFollowers(int $userId): Collection
    {
        return User::find($userId)?->followers ?? collect();
    }

    public function getFollowing(int $userId): Collection
    {
        return User::find($userId)?->following ?? collect();
    }

    public function follow(int $followerId, int $followingId): void
    {
        $user = $this->findOrFail($followerId);
        $user->following()->syncWithoutDetaching([$followingId]);
    }

    public function unfollow(int $followerId, int $followingId): void
    {
        $user = $this->findOrFail($followerId);
        $user->following()->detach($followingId);
    }

    public function updateLastLogin(int $userId): void
    {
        $this->model->where('id', $userId)->update(['last_login_at' => now()]);
    }
}

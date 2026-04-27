<?php

namespace App\Core\Base;

use App\Core\Contracts\RepositoryInterface;
use App\Core\Contracts\ServiceInterface;

abstract class BaseService implements ServiceInterface
{
    public function __construct(protected RepositoryInterface $repository) {}

    public function getAll(): mixed
    {
        return $this->repository->all();
    }

    public function getById(int $id): mixed
    {
        return $this->repository->findOrFail($id);
    }

    public function create(array $data): mixed
    {
        return $this->repository->create($data);
    }

    public function update(int $id, array $data): mixed
    {
        return $this->repository->update($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }
}

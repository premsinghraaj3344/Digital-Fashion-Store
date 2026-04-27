<?php

namespace App\Core\Contracts;

interface RepositoryInterface
{
    public function all(array $columns = ['*']): mixed;
    public function find(int $id, array $columns = ['*']): mixed;
    public function findOrFail(int $id): mixed;
    public function create(array $data): mixed;
    public function update(int $id, array $data): mixed;
    public function delete(int $id): bool;
    public function paginate(int $perPage = 15): mixed;
}

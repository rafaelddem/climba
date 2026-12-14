<?php

namespace App\Repositories;

use App\Exceptions\RepositoryException;
use App\Models\Task;

class TaskRepository
{
    public function store(array $attributes)
    {
        try {
            return Task::create($attributes);
        } catch (\Throwable $th) {
            throw new RepositoryException();
        }
    }

    public function list(array $filters = [])
    {
        try {
            $status = $filters['status'] ?? null;
            $termo = $filters['termo'] ?? null;

            return Task::query()
                ->when($status, function ($query) use ($status) {
                    $query->where('status', $status);
                })
                ->when($termo, function ($query) use ($termo) {
                    $query->where('title', 'like', '%' . $termo . '%')
                        ->orWhere('description', 'like', '%' . $termo . '%');
                })
                ->get();
        } catch (\Throwable $th) {
            throw new RepositoryException();
        }
    }

    public function update(int $id, array $attributes)
    {
        try {
            $model = Task::findOrFail($id);
            $model->update($attributes);

            return $model;
        } catch (ModelNotFoundException $exception) {
            throw new RepositoryException('The reported record was not found.', $exception->getCode(), $exception);
        } catch (\Throwable $th) {
            throw new RepositoryException();
        }
    }

    public function delete(int $id)
    {
        try {
            Task::findOrFail($id)->delete($id);
        } catch (ModelNotFoundException $exception) {
            throw new RepositoryException('The reported record was not found.', $exception->getCode(), $exception);
        } catch (\Throwable $th) {
            throw new RepositoryException();
        }
    }
}

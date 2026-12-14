<?php

namespace App\Services;

use App\Exceptions\BaseException;
use App\Exceptions\ServiceException;
use App\Http\Resources\TaskResource;
use App\Repositories\TaskRepository;

class TaskService
{
    private TaskRepository $repository;

    public function __construct()
    {
        $this->repository = app(TaskRepository::class);
    }

    public function store(array $input)
    {
        try {
            $task = $this->repository->store($input);

            return new TaskResource($task);
        } catch (BaseException $exception) {
            throw $exception;
        } catch (\Throwable $th) {
            throw new ServiceException();
        }
    }

    public function list(array $filters = [])
    {
        try {
            return TaskResource::collection($this->repository->list($filters));
        } catch (BaseException $exception) {
            throw $exception;
        } catch (\Throwable $th) {
            throw new ServiceException();
        }

        return [];
    }

    public function update(int $id, array $input)
    {
        try {
            $task = $this->repository->update($id, $input);

            return new TaskResource($task);
        } catch (BaseException $exception) {
            throw $exception;
        } catch (\Throwable $th) {
            throw new ServiceException();
        }
    }

    public function delete(int $id)
    {
        try {
            return $this->repository->delete($id);
        } catch (BaseException $exception) {
            throw $exception;
        } catch (\Throwable $th) {
            throw new ServiceException();
        }
    }
}

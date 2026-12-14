<?php

namespace App\Http\Controllers;

use App\Exceptions\BaseException;
use App\Http\Requests\Tasks\StoreRequest;
use App\Http\Requests\Tasks\UpdateRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    const DEFAULT_CONTROLLER_ERROR = 'An error occurred while performing the action. Please try again or contact support.';

    private TaskService $service;

    public function __construct()
    {
        $this->service = app(TaskService::class);
    }

    public function index()
    {
        return view('tasks.index', [
            'itens' => $this->service->list(),
        ]);
    }

    public function list(Request $request)
    {
        try {
            return response()->json([
                'data' => $this->service->list($request->only(['status', 'termo'])),
            ]);
        } catch (BaseException $exception) {
            $message = __($exception->getMessage());
        } catch (\Throwable $th) {
            $message = __(self::DEFAULT_CONTROLLER_ERROR);
        }

        return response()->json(['message' => $message], 500);
    }

    public function store(StoreRequest $request)
    {
        try {
            return response()->json([ 'data' => $this->service->store($request->all()) ], 201);
        } catch (BaseException $exception) {
            $message = __($exception->getMessage());
        } catch (\Throwable $th) {
            $message = __(self::DEFAULT_CONTROLLER_ERROR);
        }

        return response()->json(['message' => $message], 500);
    }

    public function update(int $id, UpdateRequest $request)
    {
        try {
            return response()->json([ 'data' => $this->service->update($id, $request->all()) ], 203);
        } catch (BaseException $exception) {
            $message = __($exception->getMessage());
        } catch (\Throwable $th) {
            $message = __(self::DEFAULT_CONTROLLER_ERROR);
        }

        return response()->json(['message' => $message], 500);
    }

    public function destroy(int $id, Request $request)
    {
        try {
            $this->service->delete($id);

            return response()->json(['message' => 'Data succefully removed'], 204);
        } catch (BaseException $exception) {
            $message = __($exception->getMessage());
        } catch (\Throwable $th) {
            $message = __(self::DEFAULT_CONTROLLER_ERROR);
        }

        return response()->json(['message' => $message], 500);
    }
}

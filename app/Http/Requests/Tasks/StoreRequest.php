<?php

namespace App\Http\Requests\Tasks;

use App\Enums\TaskStatus;
use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => 'required|between:3,50',
            'description' => 'nullable',
            'date' => 'nullable|date',
            'status' => 'nullable|in:' . implode(',', TaskStatus::values()),
        ];
    }
}

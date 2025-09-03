<?php

namespace App\Http\Requests\TaskRequest;

use App\Enums\TaskPriorityLevels;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateTaskRequest extends formRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'status' => [
                'required',
                'string',
                Rule::in(array_column(TaskPriorityLevels::cases(), 'value')),
            ],
        ];
    }
}

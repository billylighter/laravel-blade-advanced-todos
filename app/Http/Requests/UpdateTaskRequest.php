<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required',
            'description' => 'nullable',
            'status_id' => 'required|exists:statuses,id',
            'tags' => 'array',
            'tags.*' => 'exists:tags,id',
        ];
    }
}

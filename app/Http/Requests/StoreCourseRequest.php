<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'instructor_id' => ['sometimes', 'integer', 'exists:users,id'],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:512'],
            'capacity' => ['required', 'integer', 'min:1'],
            'price' => ['required', 'numeric', 'min:0'],
            'status' => ['sometimes', 'in:in_progress,completed,cancelled'],
        ];
    }
}

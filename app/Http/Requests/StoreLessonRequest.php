<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pool_id' => ['required', 'integer', 'exists:pools,id'],
            'date' => ['nullable', 'date'],
            'starts_at' => ['required', 'date_format:H:i,H:i:s'],
            'ends_at' => ['required', 'date_format:H:i,H:i:s', 'after:starts_at'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreIncidentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pool_id' => ['required', 'integer', 'exists:pools,id'],
            'lesson_id' => ['nullable', 'integer', 'exists:lessons,id'],
            'visit_id' => ['nullable', 'integer', 'exists:visits,id'],
            'type' => ['required', 'in:overcapacity,injury,technical,other'],
            'happened_at' => ['nullable', 'string', 'max:32'],
            'description' => ['required', 'string', 'max:512'],
        ];
    }
}

<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePoolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'capacity' => ['sometimes', 'required', 'integer', 'min:1'],
            'water_temperature' => ['sometimes', 'nullable', 'numeric', 'between:0,50'],
            'type' => ['sometimes', 'required', 'in:indoor,outdoor'],
            'is_active' => ['sometimes', 'required', 'boolean'],
        ];
    }
}

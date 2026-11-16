<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOpeningHourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'open_from' => is_string($this->open_from) ? substr($this->open_from, 0, 5) : $this->open_from,
            'open_to' => is_string($this->open_to) ? substr($this->open_to, 0, 5) : $this->open_to,
        ]);
    }

    public function rules(): array
    {
        return [
            'open_from' => ['required', 'date_format:H:i'],
            'open_to' => ['required', 'date_format:H:i', 'after:open_from'],
        ];
    }
}

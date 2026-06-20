<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SensorStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'node_id' => ['required', 'string', 'max:50'],
            'suhu' => ['required', 'numeric', 'between:-40,125'],
            'kelembapan' => ['required', 'numeric', 'between:0,100'],
            'asap' => ['required', 'integer', 'min:0'],
            'status' => ['nullable', 'in:online,offline'],
        ];
    }
}

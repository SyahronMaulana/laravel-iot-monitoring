<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class NodeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $nodeId = $this->route('node')?->id;

        return [
            'node_id' => ['required', 'string', 'max:50', 'unique:nodes,node_id,'.$nodeId],
            'nama_node' => ['required', 'string', 'max:120'],
            'lokasi' => ['nullable', 'string', 'max:160'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }
}

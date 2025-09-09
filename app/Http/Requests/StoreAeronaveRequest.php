<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAeronaveRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ida' => 'required|intenger|min:1|max:50|',
            'modelo' => 'required|string|max:250',
            'tripulacao' => 'required|integer|min:1|max:10000',
            'prefixo' => 'required|string|max:10',
            'datafab' => 'required|date',
            'foto' => 'nullable|string'
        ];
    }
}
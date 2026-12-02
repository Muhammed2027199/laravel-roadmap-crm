<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ClientRequest extends FormRequest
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
        $is_update = $this->isMethod('PUT') || $this->isMethod('PATCH');

        return [
            'name' => $is_update
                ? ['sometimes', 'required', 'string', 'max:255']
                : ['required', 'string', 'max:255'],

            'email' => $is_update
                ? ['sometimes', 'required', 'email', Rule::unique('clients', 'email')->ignore($this->route('client'))]
                : ['required', 'email', 'unique:clients,email'],

            'phone' => $is_update
                ? ['sometimes', 'nullable', 'string', 'max:30']
                : ['nullable', 'string', 'max:30'],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}

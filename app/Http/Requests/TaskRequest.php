<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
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
            'title' => ['required', 'string', 'min:8', 'max:200'],
            'description' => ['required', 'string', 'min:8', 'max:500'],
            'long_description' => ['required', 'string', 'min:8', 'max:500'],
            'completed' => ['nullable','boolean'],
        ];
    }

    protected function prepareForValidation()
    {

        $this->merge([
            // If 'completed' checkbox is missing, set it explicitly to false
            'completed' => $this->has('completed') ? (bool) $this->completed : false,
        ]);

    }
}

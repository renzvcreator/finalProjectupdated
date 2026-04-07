<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAlumniRequest extends FormRequest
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
            'full_name' => 'required|string|max:255',
            'course' => 'required|string|max:255',
            'year_graduated' => 'required|integer|min:1900|max:' . (date('Y') + 10),
            'email' => 'required|email|max:255|unique:alumnis,email,' . $this->route('alumni')->id,
            'phone' => 'nullable|string|max:25|regex:/^[0-9+\-\s()]+$/',
        ];
    }
}

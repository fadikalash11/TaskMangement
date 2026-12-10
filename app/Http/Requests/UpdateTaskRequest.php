<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest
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
            'title'=>'required|string|max:40',
    'description'=>'nullable|string|max:255',
    'priority'=>'required|integer|between:1,5'
        ];
    }

        public function messages(): array{
            return [
'title.required'=>'دخل الحقل يا حمار مهم هاد ',
'title.string'=>'لازم يكون نص يا حمار',
'description.required'=>'دخل الحقل يا حمار مهم هاد ',
'description.string'=>'لازم يكون نص يا حمار',
'priority.required'=>'دخل الحقل يا حمار مهم هاد ',
'priority.integer'=>'لازم يكون رقم يا حمار',
'priority.between'=>'لازم يكون بين 1 و 5 يا حمار',


            ];
    
}
}
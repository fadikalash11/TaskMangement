<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTaskRequest extends FormRequest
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
        return ['title'=>'required|string|max:40',
    'description'=>'nullable|string|max:255',
  'priority'=>'required|in:high,medium,low'
            
        ];
    }


    public function messages(): array 
    {
        return [
'title.required'=>' حط النص يا حمار',
'description.nullable'=>' lkkkkkkkkkk'


        ];
    }
}

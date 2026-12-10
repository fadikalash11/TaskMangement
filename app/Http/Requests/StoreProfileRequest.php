<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProfileRequest extends FormRequest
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
            'phone' => 'required|string',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'bio' => 'nullable|string',
            'image'=>'required|image|mimes:png,jpg,jpeg,gif|max:2048'

            //
        ];
    }

    public function messages(): array
    {

    return[
'user_id.required' =>' User id is required',    
'phone.string' =>'most phone string ',
'address.string' =>'most address string ',
'date_of_birth.nullable' =>'date of birth is required',
'bio.string' =>'bio must be string and not more than 255 characters',

    ];
    }
}

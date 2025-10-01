<?php

namespace App\Http\Requests\AddNewPost;

use Illuminate\Foundation\Http\FormRequest;

class AddNewPostRequest extends FormRequest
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
            'vehicle_category' => ['required','string','max:255'],
            'vehicle_type' => ['required','string','max:255'],
            'vehicle_brand' => ['required','string','max:255'],
            'vehicle_model' => ['required','string','max:255'],
            'manufacture_year' => ['required','date'],
            'register_year' => ['required','date'],
            'register_number' => ['required','string','max:255'],
            'mileage' => ['required','integer'],
            'previous_owners_count' => ['required','integer'],
            'document_type' => ['required','string','max:255'],
        ];
    }
}

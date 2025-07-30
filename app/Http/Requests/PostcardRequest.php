<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostcardRequest extends FormRequest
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
            "recipient_name" => ["required", "string", "max:255"],
            "street_1" => ["required", "string", "max:255"],
            "street_2" => ["nullable", "string", "max:255"],
            "city" => ["required", "string", "max:50"],
            "state" => ["required", "string", "max:50"],
            "zip_code" => ["required", "string", "max:10"],
            "message" => ["required", "min:3"],
            "cover_text" => ["nullable", "string", "max:50"]
        ];
    }
}

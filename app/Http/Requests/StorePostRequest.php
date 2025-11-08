<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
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
            //
            "title" => "required|string|min:2",
            "body" => ["required", "string", "min:2"],
            // "tags" => "required|array",
            // "tags.*" => "string|min:2",
        ];
    }


    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a title for your post.',
            'title.string' => 'The title must be a valid text string.',
            'title.min' => 'The post body must be at least :min characters long.',

            'body.required' => 'Please write something in the body of your post.',
            'body.string' => 'The body must be valid text.',
            'body.min' => 'The post body must be at least :min characters long.',
        ];
    }
}

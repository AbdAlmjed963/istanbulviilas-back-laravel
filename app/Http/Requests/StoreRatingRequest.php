<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

/**
 * Class StoreRatingRequest
 * Handles validation for property ratings.
 * Ensures that all responses are returned in English for API consistency.
 */
class StoreRatingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Accessible by public visitors.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'visitor_name' => ['nullable', 'string', 'max:100'],
            'stars'        => ['required', 'integer', 'min:1', 'max:5'],
            'comment'      => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Custom validation messages in English.
     * These messages will always be returned in English.
     */
    public function messages(): array
    {
        return [
            'stars.required' => 'The stars field is required.',
            'stars.integer'  => 'The rating must be a valid integer.',
            'stars.min'      => 'The minimum rating allowed is 1 star.',
            'stars.max'      => 'The maximum rating allowed is 5 stars.',
            'visitor_name.string' => 'The visitor name must be a string.',
            'comment.max'    => 'The comment may not be greater than 1000 characters.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     * Throws an exception with a unified JSON structure in English.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status'  => false,
            'message' => 'The given data was invalid.', 
            'errors'  => $validator->errors()
        ], 422));
    }
}
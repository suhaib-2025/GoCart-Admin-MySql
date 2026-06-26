<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBannerRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'img_file' => ['required_without:img_url', 'nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'img_url' => ['required_without:img_file', 'nullable', 'string', 'max:255'],
            'redirect_type' => ['required', 'string', 'in:none,product,category,url'],
            'redirect_id' => ['nullable', 'required_if:redirect_type,product,category', 'integer'],
            'redirect_url' => ['nullable', 'required_if:redirect_type,url', 'url', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'string', 'in:active,inactive'],
            'display_order' => ['required', 'integer', 'min:0'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'img_file.required_without' => 'Please upload an image file or provide an image URL.',
            'img_url.required_without' => 'Please provide an image URL or upload an image file.',
            'redirect_id.required_if' => 'The redirect ID is required when redirect type is set to product or category.',
            'redirect_url.required_if' => 'The redirect URL is required when redirect type is set to URL.',
        ];
    }
}

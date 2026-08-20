<?php

namespace App\Http\Requests\Review;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'restaurant_id' => ['required', 'exists:restaurants,id'],
            'order_id' => ['nullable', 'exists:orders,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['nullable', 'string', 'max:255'],
            'comment' => ['required', 'string', 'min:10', 'max:2000'],
            'food_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'service_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'ambiance_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'value_rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'visit_type' => ['nullable', 'in:dine_in,takeout,delivery'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'restaurant_id.required' => 'Restaurant is required.',
            'restaurant_id.exists' => 'Selected restaurant does not exist.',
            'order_id.exists' => 'Selected order does not exist.',
            'rating.required' => 'Rating is required.',
            'rating.integer' => 'Rating must be an integer.',
            'rating.min' => 'Rating must be at least 1.',
            'rating.max' => 'Rating cannot exceed 5.',
            'title.max' => 'Title cannot exceed 255 characters.',
            'comment.required' => 'Review comment is required.',
            'comment.min' => 'Review comment must be at least 10 characters.',
            'comment.max' => 'Review comment cannot exceed 2000 characters.',
            'food_rating.integer' => 'Food rating must be an integer.',
            'food_rating.min' => 'Food rating must be at least 1.',
            'food_rating.max' => 'Food rating cannot exceed 5.',
            'service_rating.integer' => 'Service rating must be an integer.',
            'service_rating.min' => 'Service rating must be at least 1.',
            'service_rating.max' => 'Service rating cannot exceed 5.',
            'ambiance_rating.integer' => 'Ambiance rating must be an integer.',
            'ambiance_rating.min' => 'Ambiance rating must be at least 1.',
            'ambiance_rating.max' => 'Ambiance rating cannot exceed 5.',
            'value_rating.integer' => 'Value rating must be an integer.',
            'value_rating.min' => 'Value rating must be at least 1.',
            'value_rating.max' => 'Value rating cannot exceed 5.',
            'visit_type.in' => 'Visit type must be one of: dine_in, takeout, delivery.',
            'images.array' => 'Images must be an array.',
            'images.max' => 'You can upload a maximum of 5 images.',
            'images.*.image' => 'Each image must be an image file.',
            'images.*.mimes' => 'Images must be JPEG, PNG, JPG, or WebP files.',
            'images.*.max' => 'Each image file size cannot exceed 2MB.',
        ];
    }
}

<?php

namespace App\Http\Requests\Menu;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'restaurant_id' => ['required', 'exists:restaurants,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999.99'],
            'discount_price' => ['nullable', 'numeric', 'min:0', 'max:99999.99', 'lt:price'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'is_vegetarian' => ['boolean'],
            'is_vegan' => ['boolean'],
            'is_gluten_free' => ['boolean'],
            'is_spicy' => ['boolean'],
            'is_featured' => ['boolean'],
            'is_available' => ['boolean'],
            'preparation_time' => ['nullable', 'integer', 'min:1', 'max:480'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['string', 'max:50'],
            'ingredients' => ['nullable', 'array'],
            'ingredients.*' => ['string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'restaurant_id.required' => 'Restaurant is required.',
            'restaurant_id.exists' => 'Selected restaurant does not exist.',
            'category_id.required' => 'Category is required.',
            'category_id.exists' => 'Selected category does not exist.',
            'name.required' => 'Menu item name is required.',
            'name.max' => 'Menu item name cannot exceed 255 characters.',
            'description.max' => 'Description cannot exceed 2000 characters.',
            'price.required' => 'Price is required.',
            'price.numeric' => 'Price must be a valid number.',
            'price.min' => 'Price cannot be negative.',
            'discount_price.numeric' => 'Discount price must be a valid number.',
            'discount_price.lt' => 'Discount price must be less than the regular price.',
            'image.image' => 'Image must be an image file.',
            'image.mimes' => 'Image must be a JPEG, PNG, JPG, or WebP file.',
            'image.max' => 'Image file size cannot exceed 2MB.',
            'is_vegetarian.boolean' => 'Is vegetarian must be a boolean value.',
            'is_vegan.boolean' => 'Is vegan must be a boolean value.',
            'is_gluten_free.boolean' => 'Is gluten free must be a boolean value.',
            'is_spicy.boolean' => 'Is spicy must be a boolean value.',
            'is_featured.boolean' => 'Is featured must be a boolean value.',
            'is_available.boolean' => 'Is available must be a boolean value.',
            'preparation_time.integer' => 'Preparation time must be an integer.',
            'preparation_time.min' => 'Preparation time must be at least 1 minute.',
            'preparation_time.max' => 'Preparation time cannot exceed 480 minutes.',
            'sort_order.integer' => 'Sort order must be an integer.',
            'sort_order.min' => 'Sort order cannot be negative.',
            'tags.array' => 'Tags must be an array.',
            'ingredients.array' => 'Ingredients must be an array.',
        ];
    }
}

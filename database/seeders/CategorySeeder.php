<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'kathmandu-momo-house' => [
                ['name' => 'Starters', 'slug' => 'starters', 'description' => 'Appetizers and snacks', 'sort_order' => 1],
                ['name' => 'Momo (Signature)', 'slug' => 'momo-signature', 'description' => 'Our signature momo collection', 'sort_order' => 2],
                ['name' => 'Main Course', 'slug' => 'main-course', 'description' => 'Hearty main dishes', 'sort_order' => 3],
                ['name' => 'Rice & Biryani', 'slug' => 'rice-biryani', 'description' => 'Rice dishes and biryani', 'sort_order' => 4],
                ['name' => 'Noodles', 'slug' => 'noodles', 'description' => 'Chowmein, thukpa and more', 'sort_order' => 5],
                ['name' => 'Drinks', 'slug' => 'drinks', 'description' => 'Refreshing beverages', 'sort_order' => 6],
                ['name' => 'Desserts', 'slug' => 'desserts', 'description' => 'Sweet endings', 'sort_order' => 7],
            ],
            'the-thakali-kitchen' => [
                ['name' => 'Thakali Sets', 'slug' => 'thakali-sets', 'description' => 'Complete Thakali meal sets', 'sort_order' => 1],
                ['name' => 'Dal Bhat', 'slug' => 'dal-bhat', 'description' => 'Traditional dal bhat varieties', 'sort_order' => 2],
                ['name' => 'Appetizers', 'slug' => 'appetizers', 'description' => 'Start your meal right', 'sort_order' => 3],
                ['name' => 'Main Course', 'slug' => 'main-course', 'description' => 'Flavorful main dishes', 'sort_order' => 4],
                ['name' => 'Pickles & Sides', 'slug' => 'pickles-sides', 'description' => 'Traditional accompaniments', 'sort_order' => 5],
                ['name' => 'Beverages', 'slug' => 'beverages', 'description' => 'Drinks and refreshments', 'sort_order' => 6],
            ],
            'himalayan-brew-cafe' => [
                ['name' => 'Coffee', 'slug' => 'coffee', 'description' => 'Specialty coffee drinks', 'sort_order' => 1],
                ['name' => 'Tea', 'slug' => 'tea', 'description' => 'Premium teas and herbal infusions', 'sort_order' => 2],
                ['name' => 'Pastries & Bakes', 'slug' => 'pastries-bakes', 'description' => 'Fresh baked goods daily', 'sort_order' => 3],
                ['name' => 'Brunch', 'slug' => 'brunch', 'description' => 'All-day brunch items', 'sort_order' => 4],
                ['name' => 'Smoothies & Juices', 'slug' => 'smoothies-juices', 'description' => 'Fresh and healthy blends', 'sort_order' => 5],
            ],
            'newari-bhansa' => [
                ['name' => 'Samay Baji', 'slug' => 'samay-baji', 'description' => 'Traditional Newari platter', 'sort_order' => 1],
                ['name' => 'Chatamari & Wo', 'slug' => 'chatamari-wo', 'description' => 'Newari pizza and pancakes', 'sort_order' => 2],
                ['name' => 'Meat Specialties', 'slug' => 'meat-specialties', 'description' => 'Newari meat preparations', 'sort_order' => 3],
                ['name' => 'Rice & Sides', 'slug' => 'rice-sides', 'description' => 'Rice dishes and accompaniments', 'sort_order' => 4],
                ['name' => 'Drinks', 'slug' => 'drinks', 'description' => 'Traditional and modern beverages', 'sort_order' => 5],
            ],
            'urban-bites' => [
                ['name' => 'Burgers', 'slug' => 'burgers', 'description' => 'Gourmet and classic burgers', 'sort_order' => 1],
                ['name' => 'Fries & Sides', 'slug' => 'fries-sides', 'description' => 'Loaded fries and sides', 'sort_order' => 2],
                ['name' => 'Wraps', 'slug' => 'wraps', 'description' => 'Flavorful wraps and rolls', 'sort_order' => 3],
                ['name' => 'Drinks', 'slug' => 'drinks', 'description' => 'Cold drinks and shakes', 'sort_order' => 4],
                ['name' => 'Combos', 'slug' => 'combos', 'description' => 'Value combo meals', 'sort_order' => 5],
            ],
            'cafe-patan' => [
                ['name' => 'Coffee & Espresso', 'slug' => 'coffee-espresso', 'description' => 'Artisan coffee and espresso', 'sort_order' => 1],
                ['name' => 'Tea & Herbal', 'slug' => 'tea-herbal', 'description' => 'Premium teas and herbal infusions', 'sort_order' => 2],
                ['name' => 'All-Day Breakfast', 'slug' => 'all-day-breakfast', 'description' => 'Breakfast served all day', 'sort_order' => 3],
                ['name' => 'Sandwiches & Panini', 'slug' => 'sandwiches-panini', 'description' => 'Grilled sandwiches and panini', 'sort_order' => 4],
                ['name' => 'Pasta', 'slug' => 'pasta', 'description' => 'Italian pasta dishes', 'sort_order' => 5],
                ['name' => 'Desserts', 'slug' => 'desserts', 'description' => 'Homemade desserts', 'sort_order' => 6],
            ],
            'sekuwa-station' => [
                ['name' => 'Sekuwa (Signature)', 'slug' => 'sekuwa-signature', 'description' => 'Wood-fired sekuwa specials', 'sort_order' => 1],
                ['name' => 'Grilled Items', 'slug' => 'grilled-items', 'description' => 'Various grilled meats', 'sort_order' => 2],
                ['name' => 'Side Dishes', 'slug' => 'side-dishes', 'description' => 'Complementary sides', 'sort_order' => 3],
                ['name' => 'Rice & Bread', 'slug' => 'rice-bread', 'description' => 'Rice and bread options', 'sort_order' => 4],
                ['name' => 'Drinks', 'slug' => 'drinks', 'description' => 'Refreshing beverages', 'sort_order' => 5],
            ],
            'terai-kitchen' => [
                ['name' => 'Litti Chokha', 'slug' => 'litti-chokha', 'description' => 'Signature litti with chokha', 'sort_order' => 1],
                ['name' => 'Bhojpuri Specials', 'slug' => 'bhojpuri-specials', 'description' => 'Traditional Bhojpuri dishes', 'sort_order' => 2],
                ['name' => 'Thali', 'slug' => 'thali', 'description' => 'Complete meal thalis', 'sort_order' => 3],
                ['name' => 'Snacks', 'slug' => 'snacks', 'description' => 'Light bites and snacks', 'sort_order' => 4],
                ['name' => 'Drinks', 'slug' => 'drinks', 'description' => 'Refreshing drinks', 'sort_order' => 5],
            ],
        ];

        foreach ($categories as $slug => $cats) {
            $restaurant = Restaurant::where('slug', $slug)->first();
            if (!$restaurant) continue;

            foreach ($cats as $cat) {
                Category::updateOrCreate(
                    ['restaurant_id' => $restaurant->id, 'slug' => $cat['slug']],
                    [
                        'name' => $cat['name'],
                        'description' => $cat['description'],
                        'sort_order' => $cat['sort_order'],
                        'is_active' => true,
                    ]
                );
            }
        }

        $this->command->info('Categories seeded successfully.');
    }
}

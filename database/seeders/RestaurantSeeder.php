<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\User;
use App\Models\RestaurantUser;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = [
            [
                'owner_email' => 'ram@demo.com',
                'name' => 'Kathmandu Momo House',
                'slug' => 'kathmandu-momo-house',
                'description' => 'Authentic Kathmandu-style momos handmade with love since 1995. Our secret family recipes bring the taste of old Kathmandu to your table.',
                'cuisine' => 'Nepali, Momo',
                'address' => 'Thamel, Kathmandu',
                'city' => 'Kathmandu',
                'phone' => '+977-1-4567890',
                'email' => 'info@kathmandumomo.com',
                'price_range' => '$$',
                'rating' => 4.7,
                'total_reviews' => 342,
                'total_followers' => 1250,
                'is_verified' => true,
                'is_featured' => true,
                'is_active' => true,
                'status' => 'active',
                'opening_hours' => [
                    'monday' => '10:00-22:00',
                    'tuesday' => '10:00-22:00',
                    'wednesday' => '10:00-22:00',
                    'thursday' => '10:00-22:00',
                    'friday' => '10:00-23:00',
                    'saturday' => '10:00-23:00',
                    'sunday' => '11:00-21:00',
                ],
                'amenities' => ['WiFi', 'Parking', 'AC', 'Delivery'],
                'payment_methods' => ['cash', 'card', 'esewa', 'khalti'],
                'latitude' => 27.7152,
                'longitude' => 85.3126,
            ],
            [
                'owner_email' => 'sita@demo.com',
                'name' => 'The Thakali Kitchen',
                'slug' => 'the-thakali-kitchen',
                'description' => 'Experience the authentic flavors of the Thakali dal bhat, the most complete meal in the world. Fresh, organic, and prepared with traditional methods.',
                'cuisine' => 'Thakali',
                'address' => 'Lazimpat, Kathmandu',
                'city' => 'Kathmandu',
                'phone' => '+977-1-4567891',
                'email' => 'info@thakalikitchen.com',
                'price_range' => '$$$',
                'rating' => 4.8,
                'total_reviews' => 287,
                'total_followers' => 980,
                'is_verified' => true,
                'is_featured' => true,
                'is_active' => true,
                'status' => 'active',
                'opening_hours' => [
                    'monday' => '11:00-22:00',
                    'tuesday' => '11:00-22:00',
                    'wednesday' => '11:00-22:00',
                    'thursday' => '11:00-22:00',
                    'friday' => '11:00-23:00',
                    'saturday' => '11:00-23:00',
                    'sunday' => '11:00-21:30',
                ],
                'amenities' => ['WiFi', 'Parking', 'AC', 'Outdoor Seating'],
                'payment_methods' => ['cash', 'card', 'esewa', 'khalti'],
                'latitude' => 27.7185,
                'longitude' => 85.3230,
            ],
            [
                'owner_email' => 'hari@demo.com',
                'name' => 'Himalayan Brew Cafe',
                'slug' => 'himalayan-brew-cafe',
                'description' => 'Mountain-inspired cafe serving handcrafted coffee, organic teas, and fresh pastries. Work, relax, or meet friends over a perfect brew.',
                'cuisine' => 'Cafe, Coffee',
                'address' => 'Jhamsikhel, Lalitpur',
                'city' => 'Lalitpur',
                'phone' => '+977-1-5567890',
                'email' => 'info@himalayanbrew.com',
                'price_range' => '$$',
                'rating' => 4.5,
                'total_reviews' => 198,
                'total_followers' => 720,
                'is_verified' => true,
                'is_featured' => false,
                'is_active' => true,
                'status' => 'active',
                'opening_hours' => [
                    'monday' => '07:00-21:00',
                    'tuesday' => '07:00-21:00',
                    'wednesday' => '07:00-21:00',
                    'thursday' => '07:00-21:00',
                    'friday' => '07:00-22:00',
                    'saturday' => '08:00-22:00',
                    'sunday' => '08:00-20:00',
                ],
                'amenities' => ['WiFi', 'Power Outlets', 'AC', 'Quiet Zone'],
                'payment_methods' => ['cash', 'card', 'esewa'],
                'latitude' => 27.6710,
                'longitude' => 85.3260,
            ],
            [
                'owner_email' => 'maya@demo.com',
                'name' => 'Newari Bhansa',
                'slug' => 'newari-bhansa',
                'description' => 'Celebrating the rich culinary heritage of Newar cuisine. From iconic Chatamari to authentic Wo and traditional Samay Baji.',
                'cuisine' => 'Newari',
                'address' => 'Patan Durbar Square, Lalitpur',
                'city' => 'Lalitpur',
                'phone' => '+977-1-5567891',
                'email' => 'info@newaribhansa.com',
                'price_range' => '$$',
                'rating' => 4.6,
                'total_reviews' => 215,
                'total_followers' => 850,
                'is_verified' => true,
                'is_featured' => false,
                'is_active' => true,
                'status' => 'active',
                'opening_hours' => [
                    'monday' => '10:00-21:30',
                    'tuesday' => '10:00-21:30',
                    'wednesday' => '10:00-21:30',
                    'thursday' => '10:00-21:30',
                    'friday' => '10:00-22:00',
                    'saturday' => '10:00-22:00',
                    'sunday' => '10:00-21:00',
                ],
                'amenities' => ['WiFi', 'Traditional Seating', 'Cultural Ambiance'],
                'payment_methods' => ['cash', 'card', 'khalti'],
                'latitude' => 27.6728,
                'longitude' => 85.3262,
            ],
            [
                'owner_email' => 'bikash@demo.com',
                'name' => 'Urban Bites',
                'slug' => 'urban-bites',
                'description' => 'Modern urban eatery serving gourmet burgers, loaded fries, and creative fast food with a Nepali twist.',
                'cuisine' => 'Fast Food, Burgers',
                'address' => 'New Baneshwor, Kathmandu',
                'city' => 'Kathmandu',
                'phone' => '+977-1-4567892',
                'email' => 'info@urbanbites.com',
                'price_range' => '$',
                'rating' => 4.3,
                'total_reviews' => 156,
                'total_followers' => 540,
                'is_verified' => true,
                'is_featured' => false,
                'is_active' => true,
                'status' => 'active',
                'opening_hours' => [
                    'monday' => '10:00-23:00',
                    'tuesday' => '10:00-23:00',
                    'wednesday' => '10:00-23:00',
                    'thursday' => '10:00-23:00',
                    'friday' => '10:00-00:00',
                    'saturday' => '10:00-00:00',
                    'sunday' => '11:00-22:00',
                ],
                'amenities' => ['WiFi', 'AC', 'Delivery', 'Takeaway'],
                'payment_methods' => ['cash', 'card', 'esewa', 'khalti'],
                'latitude' => 27.6990,
                'longitude' => 85.3470,
            ],
            [
                'owner_email' => 'anjali@demo.com',
                'name' => 'Cafe Patan',
                'slug' => 'cafe-patan',
                'description' => 'Artisan cafe in the heart of Patan. Specialty coffees, fresh bakes, and continental brunch in a heritage setting.',
                'cuisine' => 'Cafe, Continental',
                'address' => 'Mahabouddha, Lalitpur',
                'city' => 'Lalitpur',
                'phone' => '+977-1-5567892',
                'email' => 'info@cafepatan.com',
                'price_range' => '$$$',
                'rating' => 4.9,
                'total_reviews' => 412,
                'total_followers' => 1580,
                'is_verified' => true,
                'is_featured' => true,
                'is_active' => true,
                'status' => 'active',
                'opening_hours' => [
                    'monday' => '07:30-21:00',
                    'tuesday' => '07:30-21:00',
                    'wednesday' => '07:30-21:00',
                    'thursday' => '07:30-21:00',
                    'friday' => '07:30-22:00',
                    'saturday' => '08:00-22:00',
                    'sunday' => '08:00-20:30',
                ],
                'amenities' => ['WiFi', 'Outdoor Seating', 'Heritage Building', 'Power Outlets'],
                'payment_methods' => ['cash', 'card', 'esewa', 'khalti', 'ime'],
                'latitude' => 27.6715,
                'longitude' => 85.3280,
            ],
            [
                'owner_email' => 'deepak@demo.com',
                'name' => 'Sekuwa Station',
                'slug' => 'sekuwa-station',
                'description' => "Nepal's beloved sekuwa grilled to perfection over traditional wood fire. Spicy, smoky, and absolutely irresistible.",
                'cuisine' => 'Sekuwa, BBQ',
                'address' => 'Koteshwor, Kathmandu',
                'city' => 'Kathmandu',
                'phone' => '+977-1-4567893',
                'email' => 'info@sekuwastation.com',
                'price_range' => '$$',
                'rating' => 4.4,
                'total_reviews' => 178,
                'total_followers' => 620,
                'is_verified' => true,
                'is_featured' => false,
                'is_active' => true,
                'status' => 'active',
                'opening_hours' => [
                    'monday' => '11:00-22:00',
                    'tuesday' => '11:00-22:00',
                    'wednesday' => '11:00-22:00',
                    'thursday' => '11:00-22:00',
                    'friday' => '11:00-23:00',
                    'saturday' => '11:00-23:00',
                    'sunday' => '12:00-21:00',
                ],
                'amenities' => ['Parking', 'Outdoor Seating', 'Family Friendly'],
                'payment_methods' => ['cash', 'card'],
                'latitude' => 27.6805,
                'longitude' => 85.3530,
            ],
            [
                'owner_email' => 'priya@demo.com',
                'name' => 'Terai Kitchen',
                'slug' => 'terai-kitchen',
                'description' => 'Authentic Terai cuisine featuring legendary litti chokha, thhekua, and traditional Bhojpuri delicacies.',
                'cuisine' => 'Terai, Bhojpuri',
                'address' => 'Baneshwor, Kathmandu',
                'city' => 'Kathmandu',
                'phone' => '+977-1-4567894',
                'email' => 'info@teraikitchen.com',
                'price_range' => '$',
                'rating' => 4.2,
                'total_reviews' => 134,
                'total_followers' => 380,
                'is_verified' => false,
                'is_featured' => false,
                'is_active' => true,
                'status' => 'active',
                'opening_hours' => [
                    'monday' => '09:00-21:00',
                    'tuesday' => '09:00-21:00',
                    'wednesday' => '09:00-21:00',
                    'thursday' => '09:00-21:00',
                    'friday' => '09:00-22:00',
                    'saturday' => '09:00-22:00',
                    'sunday' => '10:00-20:00',
                ],
                'amenities' => ['Parking', 'Takeaway', 'Family Friendly'],
                'payment_methods' => ['cash'],
                'latitude' => 27.6930,
                'longitude' => 85.3450,
            ],
        ];

        foreach ($restaurants as $index => $data) {
            $owner = User::where('email', $data['owner_email'])->first();
            unset($data['owner_email']);

            $data['user_id'] = $owner->id;

            $restaurant = Restaurant::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            RestaurantUser::updateOrCreate(
                ['restaurant_id' => $restaurant->id, 'user_id' => $owner->id],
                ['role' => 'owner', 'is_active' => true]
            );

            if ($index === 0) {
                $manager = User::where('email', 'rajesh@demo.com')->first();
                if ($manager) {
                    RestaurantUser::updateOrCreate(
                        ['restaurant_id' => $restaurant->id, 'user_id' => $manager->id],
                        ['role' => 'manager', 'is_active' => true]
                    );
                }
                $staff = User::where('email', 'suman@demo.com')->first();
                if ($staff) {
                    RestaurantUser::updateOrCreate(
                        ['restaurant_id' => $restaurant->id, 'user_id' => $staff->id],
                        ['role' => 'staff', 'is_active' => true]
                    );
                }
            }

            if ($index === 1) {
                $manager = User::where('email', 'nirmal@demo.com')->first();
                if ($manager) {
                    RestaurantUser::updateOrCreate(
                        ['restaurant_id' => $restaurant->id, 'user_id' => $manager->id],
                        ['role' => 'manager', 'is_active' => true]
                    );
                }
                $staff = User::where('email', 'kamala@demo.com')->first();
                if ($staff) {
                    RestaurantUser::updateOrCreate(
                        ['restaurant_id' => $restaurant->id, 'user_id' => $staff->id],
                        ['role' => 'staff', 'is_active' => true]
                    );
                }
            }

            if ($index === 2) {
                $staff = User::where('email', 'ram2@demo.com')->first();
                if ($staff) {
                    RestaurantUser::updateOrCreate(
                        ['restaurant_id' => $restaurant->id, 'user_id' => $staff->id],
                        ['role' => 'staff', 'is_active' => true]
                    );
                }
            }
        }

        $this->command->info('Restaurants seeded successfully.');
    }
}

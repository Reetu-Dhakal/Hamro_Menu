<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\RestaurantPost;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $posts = [
            [
                'restaurant' => 'kathmandu-momo-house',
                'author_email' => 'ram@demo.com',
                'title' => 'New! Chocolate Momo is Here!',
                'content' => 'We are excited to introduce our newest creation - Chocolate Momo! A sweet twist on our classic momo, filled with rich dark chocolate and dusted with powdered sugar. Perfect for dessert lovers. Come try it today!',
                'type' => 'announcement',
                'is_pinned' => true,
                'likes_count' => 124,
                'comments_count' => 32,
            ],
            [
                'restaurant' => 'kathmandu-momo-house',
                'author_email' => 'ram@demo.com',
                'title' => 'Weekend Special: Jhol Momo Combo',
                'content' => 'Every Friday to Sunday, get our signature Jhol Momo with a cold drink for just Rs. 280! The perfect weekend treat. Available for dine-in only.',
                'type' => 'offer',
                'is_pinned' => false,
                'likes_count' => 89,
                'comments_count' => 18,
            ],
            [
                'restaurant' => 'the-thakali-kitchen',
                'author_email' => 'sita@demo.com',
                'title' => 'Dal Bhat Power 24 Hour!',
                'content' => 'Did you know? Our Classic Thakali Dal Bhat comes with unlimited refills of rice and dal. Eat as much as you want, feel energized all day! Come experience the complete meal.',
                'type' => 'post',
                'is_pinned' => true,
                'likes_count' => 156,
                'comments_count' => 41,
            ],
            [
                'restaurant' => 'himalayan-brew-cafe',
                'author_email' => 'hari@demo.com',
                'title' => 'New Masala Coffee Launch!',
                'content' => 'Try our new signature Masala Coffee - espresso infused with Nepali masala spices. A unique blend of Italian coffee tradition and Nepali flavors. Available now!',
                'type' => 'announcement',
                'is_pinned' => true,
                'likes_count' => 98,
                'comments_count' => 25,
            ],
            [
                'restaurant' => 'newari-bhansa',
                'author_email' => 'maya@demo.com',
                'title' => 'Yomari Season is Here!',
                'content' => 'The Yomari season has arrived! Our freshly made Yomari, filled with jaggery and sesame, is available for a limited time. Do not miss this Newari delicacy!',
                'type' => 'announcement',
                'is_pinned' => true,
                'likes_count' => 203,
                'comments_count' => 57,
            ],
            [
                'restaurant' => 'urban-bites',
                'author_email' => 'bikash@demo.com',
                'title' => 'Momo Burger: East Meets West!',
                'content' => 'Our Momo Burger is taking Kathmandu by storm! A fusion of traditional momo flavors in a burger format. Have you tried it yet? Tag us in your photos!',
                'type' => 'announcement',
                'is_pinned' => false,
                'likes_count' => 145,
                'comments_count' => 38,
            ],
            [
                'restaurant' => 'urban-bites',
                'author_email' => 'bikash@demo.com',
                'title' => 'Party Pack Deal!',
                'content' => 'Planning a gathering? Our Party Pack comes with 4 burgers of your choice, large fries, and 4 drinks for just Rs. 1500! Order now for your next party.',
                'type' => 'offer',
                'is_pinned' => false,
                'likes_count' => 67,
                'comments_count' => 12,
            ],
            [
                'restaurant' => 'cafe-patan',
                'author_email' => 'anjali@demo.com',
                'title' => 'Brunch is Served All Day!',
                'content' => 'Who says brunch has a time limit? At Cafe Patan, enjoy our all-day breakfast menu featuring Eggs Benedict, Shakshuka, and the Nepali Breakfast Plate. Every day, 7:30 AM onwards.',
                'type' => 'post',
                'is_pinned' => true,
                'likes_count' => 178,
                'comments_count' => 44,
            ],
            [
                'restaurant' => 'cafe-patan',
                'author_email' => 'anjali@demo.com',
                'title' => 'Live Music This Friday!',
                'content' => 'Join us this Friday evening for live acoustic music by local artists. Enjoy great coffee, delicious food, and beautiful melodies in our heritage courtyard. 6 PM onwards.',
                'type' => 'event',
                'is_pinned' => false,
                'likes_count' => 234,
                'comments_count' => 62,
            ],
            [
                'restaurant' => 'sekuwa-station',
                'author_email' => 'deepak@demo.com',
                'title' => 'Mutton Sekuwa: The King of Grills!',
                'content' => 'Our Mutton Sekuwa, slow-grilled over traditional wood fire, is not just food - it is an experience. Rich, smoky, and absolutely divine. Pair it with our craft beer for the perfect evening.',
                'type' => 'post',
                'is_pinned' => true,
                'likes_count' => 112,
                'comments_count' => 29,
            ],
            [
                'restaurant' => 'terai-kitchen',
                'author_email' => 'priya@demo.com',
                'title' => 'Authentic Litti Chokha Arrives!',
                'content' => 'Missing the taste of home? Our authentic Litti Chokha brings the flavors of Terai to Kathmandu. Baked wheat balls with spiced gram flour, served with roasted eggplant chokha. A must-try!',
                'type' => 'announcement',
                'is_pinned' => true,
                'likes_count' => 87,
                'comments_count' => 21,
            ],
            [
                'restaurant' => 'kathmandu-momo-house',
                'author_email' => 'rajesh@demo.com',
                'title' => 'Thank You for 300+ Reviews!',
                'content' => 'We are humbled to have crossed 300 reviews with a 4.7 rating! Thank you, Kathmandu, for your love and support. We promise to keep serving the best momos in town.',
                'type' => 'post',
                'is_pinned' => false,
                'likes_count' => 256,
                'comments_count' => 73,
            ],
            [
                'restaurant' => 'the-thakali-kitchen',
                'author_email' => 'sita@demo.com',
                'title' => 'Organic Ingredients Promise',
                'content' => 'We source our vegetables from local organic farms in Nuwakot. Our lentils come from the best fields of Thak. Every bite of our dal bhat is a taste of Nepal\'s finest produce.',
                'type' => 'post',
                'is_pinned' => false,
                'likes_count' => 134,
                'comments_count' => 28,
            ],
        ];

        foreach ($posts as $postData) {
            $restaurant = Restaurant::where('slug', $postData['restaurant'])->first();
            if (!$restaurant) continue;

            $author = User::where('email', $postData['author_email'])->first();
            if (!$author) continue;

            $createdAt = fake()->dateTimeBetween('-45 days', 'now');

            RestaurantPost::create([
                'restaurant_id' => $restaurant->id,
                'user_id' => $author->id,
                'title' => $postData['title'],
                'content' => $postData['content'],
                'type' => $postData['type'],
                'image' => null,
                'video_url' => null,
                'is_pinned' => $postData['is_pinned'],
                'likes_count' => $postData['likes_count'],
                'comments_count' => $postData['comments_count'],
                'is_active' => true,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);
        }

        $this->command->info('Posts seeded successfully.');
    }
}

<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $restaurants = Restaurant::all();
        $customers = User::where('role', 'customer')->get();

        $guestReviews = [
            'Bikram Chhetri', 'Sunita Poudel', 'Arjun Karki', 'Reshma Gurung',
            'Nischal Maharjan', 'Pratik Shrestha', 'Asha Rai', 'Deepak Thapa',
        ];

        $reviews = [
            [
                'restaurant' => 'kathmandu-momo-house',
                'user_email' => 'aarav@demo.com',
                'rating' => 5.0,
                'comment' => 'Best momos in Kathmandu, hands down! The jhol momo is absolutely incredible. The broth is so flavorful and the momos are perfectly steamed.',
                'owner_reply' => 'Thank you so much, Aarav! We are glad you loved our Jhol Momo. It is one of our family recipes passed down for generations. Hope to see you again soon!',
            ],
            [
                'restaurant' => 'kathmandu-momo-house',
                'user_email' => 'sneha@demo.com',
                'rating' => 4.5,
                'comment' => 'The kothey momo was crispy and delicious. Great ambiance too. Would definitely come back!',
                'owner_reply' => null,
            ],
            [
                'restaurant' => 'kathmandu-momo-house',
                'guest_name' => 'Bikram Chhetri',
                'rating' => 4.0,
                'comment' => 'Tried the chocolate momo for the first time. It was a unique experience! The regular steam momo is also solid.',
                'owner_reply' => 'Thanks for trying our Chocolate Momo, Bikram! It is our playful take on the classic. Come back for more!',
            ],
            [
                'restaurant' => 'kathmandu-momo-house',
                'user_email' => 'rohit@demo.com',
                'rating' => 5.0,
                'comment' => 'I have been coming here for years. The quality has never dropped. The C momo is my favorite - perfectly spicy!',
                'owner_reply' => null,
            ],
            [
                'restaurant' => 'the-thakali-kitchen',
                'user_email' => 'aarav@demo.com',
                'rating' => 5.0,
                'comment' => 'The dal bhat here is truly the most complete meal. Every item on the plate has its own distinct flavor. This is what Nepali food is all about.',
                'owner_reply' => 'Thank you, Aarav! Dal bhat power 24 hour! We are honored to share authentic Thakali cuisine with you.',
            ],
            [
                'restaurant' => 'the-thakali-kitchen',
                'user_email' => 'sneha@demo.com',
                'rating' => 4.5,
                'comment' => 'Amazing gundruk soup! The mutton dal bhat was also very flavorful. A bit pricey but worth every rupee.',
                'owner_reply' => null,
            ],
            [
                'restaurant' => 'the-thakali-kitchen',
                'guest_name' => 'Sunita Poudel',
                'rating' => 4.0,
                'comment' => 'Good food, authentic taste. The sel roti was freshly made and crispy. Service could be a bit faster.',
                'owner_reply' => 'Thank you for your feedback, Sunita. We are working on improving our service speed. Hope to serve you better next time!',
            ],
            [
                'restaurant' => 'himalayan-brew-cafe',
                'user_email' => 'rohit@demo.com',
                'rating' => 5.0,
                'comment' => 'The perfect cafe to work from! Great coffee, fast WiFi, and a peaceful atmosphere. The masala coffee is a must-try.',
                'owner_reply' => null,
            ],
            [
                'restaurant' => 'himalayan-brew-cafe',
                'user_email' => 'sneha@demo.com',
                'rating' => 4.0,
                'comment' => 'Love the ambiance and the butter tea. The cinnamon rolls are heavenly. A bit small portions though.',
                'owner_reply' => 'Thank you, Sneha! We are glad you enjoyed the butter tea. We will consider increasing our pastry sizes!',
            ],
            [
                'restaurant' => 'himalayan-brew-cafe',
                'guest_name' => 'Arjun Karki',
                'rating' => 4.5,
                'comment' => 'Best coffee in Lalitpur. The pour over is excellent and the avocado toast is always fresh.',
                'owner_reply' => null,
            ],
            [
                'restaurant' => 'newari-bhansa',
                'user_email' => 'aarav@demo.com',
                'rating' => 5.0,
                'comment' => 'The samay baji here is the most authentic I have had outside of a Newari household. Every element is prepared with care. The choila is also fantastic.',
                'owner_reply' => 'Dhanyabad, Aarav! Our chef is a proud Newari and takes great pride in authentic preparation. Glad it shows!',
            ],
            [
                'restaurant' => 'newari-bhansa',
                'guest_name' => 'Reshma Gurung',
                'rating' => 4.5,
                'comment' => 'Amazing chatamari! It really is like Nepali pizza. The aloo wo was also delicious.',
                'owner_reply' => null,
            ],
            [
                'restaurant' => 'urban-bites',
                'user_email' => 'sneha@demo.com',
                'rating' => 4.0,
                'comment' => 'The momo burger is genius! Such a creative fusion. Fries were perfectly seasoned. Great value for money.',
                'owner_reply' => null,
            ],
            [
                'restaurant' => 'urban-bites',
                'guest_name' => 'Nischal Maharjan',
                'rating' => 3.5,
                'comment' => 'Good fast food. The loaded cheese fries were amazing but the burger could use more sauce.',
                'owner_reply' => 'Thanks for the feedback, Nischal! We have noted your suggestion about the sauce.',
            ],
            [
                'restaurant' => 'urban-bites',
                'user_email' => 'rohit@demo.com',
                'rating' => 4.5,
                'comment' => 'Best value burgers in town! The combo meal is a steal. Will definitely order again.',
                'owner_reply' => null,
            ],
            [
                'restaurant' => 'cafe-patan',
                'user_email' => 'aarav@demo.com',
                'rating' => 5.0,
                'comment' => 'This cafe is a gem! The heritage building adds so much character. The pour over coffee is some of the best I have ever had. The tiramisu is divine.',
                'owner_reply' => 'Thank you so much, Aarav! We put a lot of love into our coffee and desserts. Your kind words mean the world to us.',
            ],
            [
                'restaurant' => 'cafe-patan',
                'user_email' => 'sneha@demo.com',
                'rating' => 5.0,
                'comment' => 'Absolutely magical place! Had the eggs Benedict for brunch and it was perfect. The ambiance is unmatched.',
                'owner_reply' => null,
            ],
            [
                'restaurant' => 'cafe-patan',
                'guest_name' => 'Pratik Shrestha',
                'rating' => 4.5,
                'comment' => 'Beautiful cafe with excellent food. The pesto pasta was fresh and flavorful. A bit crowded on weekends.',
                'owner_reply' => 'Thanks, Pratik! Weekend crowds are a compliment. We recommend reservations for a smoother experience.',
            ],
            [
                'restaurant' => 'sekuwa-station',
                'user_email' => 'rohit@demo.com',
                'rating' => 4.5,
                'comment' => 'The chicken sekuwa here is incredible! You can really taste the wood fire. The smoky flavor is addictive.',
                'owner_reply' => null,
            ],
            [
                'restaurant' => 'sekuwa-station',
                'guest_name' => 'Asha Rai',
                'rating' => 4.0,
                'comment' => 'Great sekuwa! The mutton version was excellent. Nice outdoor seating area too.',
                'owner_reply' => null,
            ],
            [
                'restaurant' => 'sekuwa-station',
                'user_email' => 'aarav@demo.com',
                'rating' => 4.5,
                'comment' => 'Best sekuwa in Kathmandu! The pork belly sekuwa was divine. The aloo sadeko is the perfect side.',
                'owner_reply' => 'Thank you, Aarav! Our wood-fire grill is what makes the difference. Come back soon!',
            ],
            [
                'restaurant' => 'terai-kitchen',
                'user_email' => 'sneha@demo.com',
                'rating' => 4.0,
                'comment' => 'Authentic litti chokha! Reminded me of my visits to Janakpur. The thhekua was a nice surprise.',
                'owner_reply' => null,
            ],
            [
                'restaurant' => 'terai-kitchen',
                'guest_name' => 'Deepak Thapa',
                'rating' => 4.5,
                'comment' => 'Finally, authentic Terai food in Kathmandu! The masala litti was spicy and delicious.',
                'owner_reply' => 'Thank you, Deepak! We bring the taste of Terai to the valley. Hope to serve you again!',
            ],
            [
                'restaurant' => 'terai-kitchen',
                'user_email' => 'rohit@demo.com',
                'rating' => 3.5,
                'comment' => 'Good food but the place is a bit small. The dhuska was crispy and tasty though.',
                'owner_reply' => null,
            ],
        ];

        $createdDates = [];
        foreach ($reviews as $index => $reviewData) {
            $restaurant = Restaurant::where('slug', $reviewData['restaurant'])->first();
            if (!$restaurant) continue;

            $user = null;
            if (isset($reviewData['user_email'])) {
                $user = User::where('email', $reviewData['user_email'])->first();
            }

            $createdAt = fake()->dateTimeBetween('-60 days', 'now');

            Review::create([
                'restaurant_id' => $restaurant->id,
                'user_id' => $user?->id,
                'menu_item_id' => null,
                'order_id' => null,
                'rating' => $reviewData['rating'],
                'comment' => $reviewData['comment'],
                'photos' => null,
                'owner_reply' => $reviewData['owner_reply'],
                'is_approved' => true,
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            $restaurant->update([
                'total_reviews' => $restaurant->reviews()->count(),
            ]);
        }

        $this->command->info('Reviews seeded successfully.');
    }
}

<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $allItems = [
            'kathmandu-momo-house' => [
                ['category' => 'momo-signature', 'name' => 'Steam Momo', 'slug' => 'steam-momo', 'description' => 'Classic steamed momos filled with spiced chicken, served with our signature tomato achar. A Kathmandu street food classic.', 'price' => 180, 'is_popular' => true, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'momo-signature', 'name' => 'Jhol Momo', 'slug' => 'jhol-momo', 'description' => 'Steamed momos swimming in a tangy, spicy sesame and tomato broth. A true Kathmandu original.', 'price' => 220, 'is_popular' => true, 'is_vegetarian' => false, 'spice_level' => 3],
                ['category' => 'momo-signature', 'name' => 'Fry Momo', 'slug' => 'fry-momo', 'description' => 'Golden crispy fried momos, perfectly crunchy on the outside and juicy inside.', 'price' => 200, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'momo-signature', 'name' => 'Kothey Momo', 'slug' => 'kothey-momo', 'description' => 'Pan-fried dumplings with a crispy golden bottom, served with spicy dipping sauce.', 'price' => 220, 'is_featured' => true, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'momo-signature', 'name' => 'C Momo', 'slug' => 'c-momo', 'description' => 'Chili momos tossed in a fiery Schezwan-style sauce with onions, peppers, and aromatic spices.', 'price' => 230, 'is_vegetarian' => false, 'spice_level' => 4],
                ['category' => 'momo-signature', 'name' => 'Veg Momo', 'slug' => 'veg-momo', 'description' => 'Steamed vegetable momos filled with fresh cabbage, carrots, and paneer. A vegetarian delight.', 'price' => 160, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 1],
                ['category' => 'momo-signature', 'name' => 'Chocolate Momo', 'slug' => 'chocolate-momo', 'description' => 'A modern twist! Sweet momos filled with rich chocolate, dusted with powdered sugar.', 'price' => 250, 'is_featured' => true, 'is_vegetarian' => true, 'spice_level' => 0],
                ['category' => 'starters', 'name' => 'Chicken Chatamari', 'slug' => 'chicken-chatamari-kmh', 'description' => 'Crispy rice crepe topped with seasoned minced chicken, onions, and fresh herbs.', 'price' => 220, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'noodles', 'name' => 'Thukpa', 'slug' => 'thukpa-kmh', 'description' => 'Hearty Tibetan-style noodle soup with vegetables and your choice of meat.', 'price' => 180, 'is_vegetarian' => false, 'spice_level' => 2, 'is_gluten_free' => false],
                ['category' => 'noodles', 'name' => 'Chowmein', 'slug' => 'chowmein-kmh', 'description' => 'Stir-fried noodles with fresh vegetables and your choice of meat, tossed in soy and garlic.', 'price' => 160, 'is_vegetarian' => false, 'spice_level' => 1],
                ['category' => 'rice-biryani', 'name' => 'Fried Rice', 'slug' => 'fried-rice-kmh', 'description' => 'Wok-fried rice with vegetables, egg, and aromatic spices.', 'price' => 180, 'is_vegetarian' => false, 'spice_level' => 1],
                ['category' => 'main-course', 'name' => 'Butter Chicken', 'slug' => 'butter-chicken-kmh', 'description' => 'Creamy tomato-based curry with tender chicken pieces. Rich, mild, and perfect with rice.', 'price' => 320, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'drinks', 'name' => 'Lassi', 'slug' => 'lassi-kmh', 'description' => 'Refreshing traditional yogurt drink, sweet or salted.', 'price' => 120, 'is_vegetarian' => true, 'is_gluten_free' => true, 'spice_level' => 0],
                ['category' => 'drinks', 'name' => 'Masala Tea', 'slug' => 'masala-tea-kmh', 'description' => 'Aromatic Nepali masala tea brewed with cardamom, ginger, and cinnamon.', 'price' => 60, 'is_vegetarian' => true, 'is_vegan' => true, 'is_gluten_free' => true, 'spice_level' => 0],
                ['category' => 'desserts', 'name' => 'Gulab Jamun', 'slug' => 'gulab-jamun-kmh', 'description' => 'Soft milk dumplings soaked in rose-flavored sugar syrup. Served warm.', 'price' => 100, 'is_vegetarian' => true, 'spice_level' => 0],
            ],
            'the-thakali-kitchen' => [
                ['category' => 'thakali-sets', 'name' => 'Classic Thakali Dal Bhat', 'slug' => 'classic-thakali-dal-bhat', 'description' => 'The complete Thakali experience. Steamed rice, lentil soup, seasonal vegetables, pickle, and salad.', 'price' => 450, 'is_popular' => true, 'is_featured' => true, 'is_vegetarian' => true, 'spice_level' => 2],
                ['category' => 'thakali-sets', 'name' => 'Veg Thakali Set', 'slug' => 'veg-thakali-set', 'description' => 'Pure vegetarian Thakali set with ghee, seasonal greens, and traditional pickles.', 'price' => 350, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 1],
                ['category' => 'dal-bhat', 'name' => 'Chicken Dal Bhat', 'slug' => 'chicken-dal-bhat', 'description' => 'Dal bhat with tender chicken curry, cooked in traditional Nepali spices.', 'price' => 520, 'is_popular' => true, 'is_vegetarian' => false, 'spice_level' => 3],
                ['category' => 'dal-bhat', 'name' => 'Mutton Dal Bhat', 'slug' => 'mutton-dal-bhat', 'description' => 'Dal bhat with slow-cooked mutton in a rich, aromatic gravy.', 'price' => 620, 'is_vegetarian' => false, 'spice_level' => 3],
                ['category' => 'appetizers', 'name' => 'Aloo Tama', 'slug' => 'aloo-tama-ttk', 'description' => 'A tangy and spicy soup made with bamboo shoots, potatoes, and black-eyed peas.', 'price' => 180, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 2],
                ['category' => 'appetizers', 'name' => 'Gundruk Soup', 'slug' => 'gundruk-soup-ttk', 'description' => 'Fermented leafy green soup, a Nepali superfood. Sour, savory, and deeply comforting.', 'price' => 150, 'is_vegetarian' => true, 'is_vegan' => true, 'is_gluten_free' => true, 'spice_level' => 1],
                ['category' => 'pickles-sides', 'name' => 'Sel Roti', 'slug' => 'sel-roti-ttk', 'description' => 'Traditional Nepali rice doughnut, crispy and slightly sweet. A festival favorite.', 'price' => 80, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 0],
                ['category' => 'pickles-sides', 'name' => 'Tomato Achar', 'slug' => 'tomato-achar-ttk', 'description' => 'Freshly ground tomato and sesame pickle. A perfect accompaniment to dal bhat.', 'price' => 60, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 3],
                ['category' => 'main-course', 'name' => 'Chicken Sekuwa', 'slug' => 'chicken-sekuwa-ttk', 'description' => 'Grilled chicken marinated in traditional Nepali spices. Smoky and flavorful.', 'price' => 380, 'is_vegetarian' => false, 'spice_level' => 3],
                ['category' => 'main-course', 'name' => 'Masu ko Jhol', 'slug' => 'masu-ko-jhol-ttk', 'description' => 'Traditional Nepali meat curry with a light, flavorful broth.', 'price' => 350, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'beverages', 'name' => 'Thakali Chiya', 'slug' => 'thakali-chiya', 'description' => 'Traditional milk tea brewed with cardamom and ginger, the Thakali way.', 'price' => 50, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 0],
                ['category' => 'beverages', 'name' => 'Aloo Wati', 'slug' => 'aloo-wati', 'description' => 'Refreshing potato-based traditional drink, lightly salted.', 'price' => 70, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 0],
            ],
            'himalayan-brew-cafe' => [
                ['category' => 'coffee', 'name' => 'Himalayan Espresso', 'slug' => 'himalayan-espresso', 'description' => 'Bold, single-origin espresso from Nepali highlands. Rich crema, deep flavor.', 'price' => 150, 'is_popular' => true, 'is_vegetarian' => true, 'is_vegan' => true, 'is_gluten_free' => true, 'spice_level' => 0],
                ['category' => 'coffee', 'name' => 'Cafe Latte', 'slug' => 'cafe-latte-hbc', 'description' => 'Smooth espresso with steamed milk and a thin layer of foam. Classic comfort.', 'price' => 200, 'is_vegetarian' => true, 'is_vegan' => false, 'is_gluten_free' => true, 'spice_level' => 0],
                ['category' => 'coffee', 'name' => 'Cappuccino', 'slug' => 'cappuccino-hbc', 'description' => 'Equal parts espresso, steamed milk, and thick foam. Italian tradition, Himalayan beans.', 'price' => 200, 'is_vegetarian' => true, 'spice_level' => 0],
                ['category' => 'coffee', 'name' => 'Masala Coffee', 'slug' => 'masala-coffee', 'description' => 'Our signature! Espresso infused with Nepali masala spices. Unique and warming.', 'price' => 220, 'is_popular' => true, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 1],
                ['category' => 'tea', 'name' => 'Himalayan Green Tea', 'slug' => 'himalayan-green-tea', 'description' => 'Organic green tea sourced from Ilam. Light, refreshing, and full of antioxidants.', 'price' => 120, 'is_vegetarian' => true, 'is_vegan' => true, 'is_gluten_free' => true, 'spice_level' => 0],
                ['category' => 'tea', 'name' => 'Butter Tea', 'slug' => 'butter-tea', 'description' => 'Traditional Sherpa-style tea with yak butter and salt. An acquired taste, a Himalayan staple.', 'price' => 180, 'is_vegetarian' => true, 'is_vegan' => false, 'spice_level' => 0],
                ['category' => 'pastries-bakes', 'name' => 'Cinnamon Roll', 'slug' => 'cinnamon-roll-hbc', 'description' => 'Warm, freshly baked cinnamon roll with cream cheese frosting.', 'price' => 180, 'is_vegetarian' => true, 'spice_level' => 0],
                ['category' => 'pastries-bakes', 'name' => 'Chocolate Croissant', 'slug' => 'chocolate-croissant-hbc', 'description' => 'Flaky, buttery pastry filled with rich dark chocolate. Perfect with coffee.', 'price' => 200, 'is_vegetarian' => true, 'spice_level' => 0],
                ['category' => 'brunch', 'name' => 'Avocado Toast', 'slug' => 'avocado-toast', 'description' => 'Sourdough toast topped with smashed avocado, poached egg, and chili flakes.', 'price' => 320, 'is_vegetarian' => true, 'spice_level' => 1],
                ['category' => 'brunch', 'name' => 'Nepali Breakfast Plate', 'slug' => 'nepali-breakfast-plate', 'description' => 'Sel roti, aloo tama, boiled egg, and masala tea. A Nepali morning feast.', 'price' => 280, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'smoothies-juices', 'name' => 'Mixed Fruit Smoothie', 'slug' => 'mixed-fruit-smoothie', 'description' => 'Fresh seasonal fruits blended with yogurt and honey. Naturally sweet.', 'price' => 220, 'is_vegetarian' => true, 'is_gluten_free' => true, 'spice_level' => 0],
                ['category' => 'smoothies-juices', 'name' => 'Lassi Shake', 'slug' => 'lassi-shake', 'description' => 'Thick yogurt shake with mango, cardamom, and a touch of saffron.', 'price' => 200, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 0],
            ],
            'newari-bhansa' => [
                ['category' => 'samay-baji', 'name' => 'Samay Baji', 'slug' => 'samay-baji-nb', 'description' => 'The iconic Newari platter. Beaten rice, marinated buffalo, boiled egg, soybeans, and traditional pickles.', 'price' => 450, 'is_popular' => true, 'is_featured' => true, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'chatamari-wo', 'name' => 'Chatamari', 'slug' => 'chatamari-nb', 'description' => "Nepali rice crepe topped with minced meat, egg, and fresh herbs. Newari pizza, anyone?", 'price' => 220, 'is_popular' => true, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'chatamari-wo', 'name' => 'Plain Wo', 'slug' => 'plain-wo', 'description' => 'Thick lentil pancake, crispy on the outside, soft inside. Served with achar.', 'price' => 120, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 1],
                ['category' => 'chatamari-wo', 'name' => 'Aloo Wo', 'slug' => 'aloo-wo', 'description' => 'Lentil pancake filled with spiced potato mixture. Hearty and satisfying.', 'price' => 150, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 2],
                ['category' => 'meat-specialties', 'name' => 'Choila', 'slug' => 'choila-nb', 'description' => 'Spicy grilled buffalo meat marinated in mustard oil and Nepali spices.', 'price' => 320, 'is_popular' => true, 'is_vegetarian' => false, 'spice_level' => 4],
                ['category' => 'meat-specialties', 'name' => 'Yomari', 'slug' => 'yomari-nb', 'description' => 'Sweet steamed rice flour dumplings filled with jaggery and sesame. A Newari delicacy.', 'price' => 180, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 0],
                ['category' => 'meat-specialties', 'name' => 'Kachila', 'slug' => 'kachila-nb', 'description' => 'Minced raw buffalo meat seasoned with ginger, garlic, and spices. Bold and authentic.', 'price' => 280, 'is_vegetarian' => false, 'is_gluten_free' => true, 'spice_level' => 3],
                ['category' => 'rice-sides', 'name' => 'Chiura (Beaten Rice)', 'slug' => 'chiura-nb', 'description' => 'Flattened rice flakes, a Newari staple. Light, crispy, and perfect with sides.', 'price' => 80, 'is_vegetarian' => true, 'is_vegan' => true, 'is_gluten_free' => true, 'spice_level' => 0],
                ['category' => 'rice-sides', 'name' => 'Wai Wai Sadeko', 'slug' => 'wai-wai-sadeko', 'description' => 'Instant noodles tossed with onions, tomatoes, chilies, and spices. A Nepali street snack.', 'price' => 120, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 3],
                ['category' => 'drinks', 'name' => 'Thwon (Newari Rice Beer)', 'slug' => 'thwon-nb', 'description' => 'Traditional homemade rice beer. Slightly sweet, naturally fermented. 18+ only.', 'price' => 150, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 0],
                ['category' => 'drinks', 'name' => 'Aila (Newari Spirit)', 'slug' => 'aila-nb', 'description' => 'Traditional Newari distilled spirit. Strong, aromatic, and ceremonial.', 'price' => 200, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 0],
            ],
            'urban-bites' => [
                ['category' => 'burgers', 'name' => 'Classic Urban Burger', 'slug' => 'classic-urban-burger', 'description' => 'Juicy beef patty with lettuce, tomato, cheese, and our secret Urban sauce.', 'price' => 280, 'is_popular' => true, 'is_vegetarian' => false, 'spice_level' => 1],
                ['category' => 'burgers', 'name' => 'Spicy Chicken Burger', 'slug' => 'spicy-chicken-burger', 'description' => 'Crispy fried chicken with spicy mayo, pickles, and fresh coleslaw.', 'price' => 260, 'is_vegetarian' => false, 'spice_level' => 3],
                ['category' => 'burgers', 'name' => 'Veggie Delight Burger', 'slug' => 'veggie-delight-burger', 'description' => 'Plant-based patty with avocado, sprouts, and tangy sauce. A guilt-free treat.', 'price' => 250, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 1],
                ['category' => 'burgers', 'name' => 'Momo Burger', 'slug' => 'momo-burger', 'description' => 'Nepali twist! Fried momo patty with pickled vegetables and sesame sauce.', 'price' => 270, 'is_featured' => true, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'fries-sides', 'name' => 'Loaded Cheese Fries', 'slug' => 'loaded-cheese-fries', 'description' => 'Crispy fries drowned in melted cheese sauce with jalapenos and bacon bits.', 'price' => 220, 'is_popular' => true, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'fries-sides', 'name' => 'Masala Fries', 'slug' => 'masala-fries', 'description' => 'Golden fries tossed in a blend of Nepali masala spices. Addictively good.', 'price' => 180, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 2],
                ['category' => 'wraps', 'name' => 'Chicken Shawarma Wrap', 'slug' => 'chicken-shawarma-wrap', 'description' => 'Grilled chicken wrapped in warm roti with garlic sauce, pickles, and fresh veggies.', 'price' => 250, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'wraps', 'name' => 'Paneer Tikka Wrap', 'slug' => 'paneer-tikka-wrap', 'description' => 'Grilled paneer cubes with mint chutney and onions in a soft wrap.', 'price' => 230, 'is_vegetarian' => true, 'spice_level' => 2],
                ['category' => 'drinks', 'name' => 'Oreo Milkshake', 'slug' => 'oreo-milkshake-ub', 'description' => 'Thick and creamy Oreo cookie milkshake topped with whipped cream.', 'price' => 180, 'is_vegetarian' => true, 'spice_level' => 0],
                ['category' => 'drinks', 'name' => 'Mango Lassi', 'slug' => 'mango-lassi-ub', 'description' => 'Sweet and refreshing mango yogurt drink. A summer essential.', 'price' => 150, 'is_vegetarian' => true, 'is_vegan' => false, 'spice_level' => 0],
                ['category' => 'combos', 'name' => 'Urban Combo Meal', 'slug' => 'urban-combo-meal', 'description' => 'Classic burger + masala fries + drink. The complete Urban experience.', 'price' => 450, 'is_popular' => true, 'is_vegetarian' => false, 'spice_level' => 1],
                ['category' => 'combos', 'name' => 'Party Pack (4 Burgers)', 'slug' => 'party-pack', 'description' => 'Four burgers of your choice with large fries and four drinks. Perfect for groups.', 'price' => 1500, 'is_vegetarian' => false, 'spice_level' => 1],
            ],
            'cafe-patan' => [
                ['category' => 'coffee-espresso', 'name' => 'Pour Over Coffee', 'slug' => 'pour-over-coffee', 'description' => 'Single-origin pour over, brewed to order. Clean, bright, and complex.', 'price' => 250, 'is_popular' => true, 'is_vegetarian' => true, 'is_vegan' => true, 'is_gluten_free' => true, 'spice_level' => 0],
                ['category' => 'coffee-espresso', 'name' => 'Flat White', 'slug' => 'flat-white-cp', 'description' => 'Velvety microfoam over a double shot of espresso. Smooth and balanced.', 'price' => 250, 'is_vegetarian' => true, 'spice_level' => 0],
                ['category' => 'coffee-espresso', 'name' => 'Affogato', 'slug' => 'affogato-cp', 'description' => 'A scoop of vanilla gelato drowned in a shot of hot espresso. Pure indulgence.', 'price' => 280, 'is_vegetarian' => true, 'spice_level' => 0],
                ['category' => 'tea-herbal', 'name' => 'Earl Grey', 'slug' => 'earl-grey-cp', 'description' => 'Classic bergamot-infused black tea. Fragrant and elegant.', 'price' => 180, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 0],
                ['category' => 'tea-herbal', 'name' => 'Chamomile Honey', 'slug' => 'chamomile-honey', 'description' => 'Soothing chamomile tea with a drizzle of local honey. Perfect for unwinding.', 'price' => 180, 'is_vegetarian' => true, 'is_vegan' => false, 'spice_level' => 0],
                ['category' => 'all-day-breakfast', 'name' => 'Eggs Benedict', 'slug' => 'eggs-benedict-cp', 'description' => 'Poached eggs on English muffins with hollandaise sauce and smoked salmon.', 'price' => 420, 'is_popular' => true, 'is_vegetarian' => false, 'spice_level' => 0],
                ['category' => 'all-day-breakfast', 'name' => 'Shakshuka', 'slug' => 'shakshuka-cp', 'description' => 'Eggs poached in spiced tomato sauce with crusty sourdough. Middle Eastern brunch classic.', 'price' => 380, 'is_vegetarian' => true, 'spice_level' => 2],
                ['category' => 'sandwiches-panini', 'name' => 'Caprese Panini', 'slug' => 'caprese-panini', 'description' => 'Fresh mozzarella, tomatoes, and basil pesto on pressed ciabatta.', 'price' => 320, 'is_vegetarian' => true, 'spice_level' => 0],
                ['category' => 'sandwiches-panini', 'name' => 'Grilled Chicken Club', 'slug' => 'grilled-chicken-club', 'description' => 'Grilled chicken, bacon, lettuce, tomato, and mayo on sourdough. A club classic.', 'price' => 380, 'is_vegetarian' => false, 'spice_level' => 0],
                ['category' => 'pasta', 'name' => 'Pesto Pasta', 'slug' => 'pesto-pasta-cp', 'description' => 'Al dente penne tossed in fresh basil pesto with cherry tomatoes and pine nuts.', 'price' => 350, 'is_vegetarian' => true, 'is_vegan' => false, 'spice_level' => 1],
                ['category' => 'pasta', 'name' => 'Aglio Olio', 'slug' => 'aglio-olio-cp', 'description' => 'Spaghetti with garlic, chili flakes, olive oil, and fresh parsley. Simple perfection.', 'price' => 320, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 2],
                ['category' => 'desserts', 'name' => 'Tiramisu', 'slug' => 'tiramisu-cp', 'description' => 'Classic Italian dessert with layers of coffee-soaked ladyfingers and mascarpone cream.', 'price' => 320, 'is_vegetarian' => true, 'spice_level' => 0],
                ['category' => 'desserts', 'name' => 'Blueberry Cheesecake', 'slug' => 'blueberry-cheesecake-cp', 'description' => 'Creamy New York-style cheesecake with fresh blueberry compote.', 'price' => 300, 'is_vegetarian' => true, 'spice_level' => 0],
            ],
            'sekuwa-station' => [
                ['category' => 'sekuwa-signature', 'name' => 'Chicken Sekuwa', 'slug' => 'chicken-sekuwa-ss', 'description' => 'The star! Chicken marinated in our secret spice blend, grilled over wood fire. Smoky perfection.', 'price' => 320, 'is_popular' => true, 'is_featured' => true, 'is_vegetarian' => false, 'spice_level' => 3],
                ['category' => 'sekuwa-signature', 'name' => 'Mutton Sekuwa', 'slug' => 'mutton-sekuwa-ss', 'description' => 'Tender mutton pieces, slow-grilled to perfection. Rich, smoky, and absolutely divine.', 'price' => 450, 'is_popular' => true, 'is_vegetarian' => false, 'spice_level' => 3],
                ['category' => 'sekuwa-signature', 'name' => 'Pork Sekuwa', 'slug' => 'pork-sekuwa-ss', 'description' => 'Juicy pork belly grilled with our signature marinade. Fatty, flavorful, and unforgettable.', 'price' => 380, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'grilled-items', 'name' => 'Grilled Quail', 'slug' => 'grilled-quail', 'description' => 'Whole quail marinated and grilled over charcoal. Crispy skin, tender meat.', 'price' => 350, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'grilled-items', 'name' => 'Grilled Sausage', 'slug' => 'grilled-sausage-ss', 'description' => 'Homemade spicy sausages grilled to a snap. Served with mustard.', 'price' => 250, 'is_vegetarian' => false, 'spice_level' => 3],
                ['category' => 'side-dishes', 'name' => 'Aloo Sadeko', 'slug' => 'aloo-sadeko-ss', 'description' => 'Spicy potato salad with onions, tomatoes, and sesame dressing.', 'price' => 120, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 3],
                ['category' => 'side-dishes', 'name' => 'Coleslaw', 'slug' => 'coleslaw-ss', 'description' => 'Creamy cabbage and carrot slaw. Cool and refreshing.', 'price' => 100, 'is_vegetarian' => true, 'is_vegan' => false, 'spice_level' => 0],
                ['category' => 'rice-bread', 'name' => 'Plain Rice', 'slug' => 'plain-rice-ss', 'description' => 'Steamed basmati rice, fluffy and fragrant.', 'price' => 80, 'is_vegetarian' => true, 'is_vegan' => true, 'is_gluten_free' => true, 'spice_level' => 0],
                ['category' => 'rice-bread', 'name' => 'Nepali Roti', 'slug' => 'nepali-roti-ss', 'description' => 'Fresh handmade roti, cooked on a tawa. Simple and satisfying.', 'price' => 40, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 0],
                ['category' => 'drinks', 'name' => 'Craft Beer', 'slug' => 'craft-beer-ss', 'description' => 'Locally brewed craft beer. Perfect with smoky sekuwa.', 'price' => 250, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 0],
                ['category' => 'drinks', 'name' => 'Nepali Thumbs Up', 'slug' => 'nepali-thumbs-up', 'description' => 'Refreshing Nepali cola. The perfect companion to spicy grilled meat.', 'price' => 60, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 0],
            ],
            'terai-kitchen' => [
                ['category' => 'litti-chokha', 'name' => 'Litti Chokha', 'slug' => 'litti-chokha-tk', 'description' => 'The legendary Terai dish. Baked wheat balls stuffed with spiced gram flour, served with roasted eggplant chokha.', 'price' => 180, 'is_popular' => true, 'is_featured' => true, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 2],
                ['category' => 'litti-chokha', 'name' => 'Masala Litti', 'slug' => 'masala-litti', 'description' => 'Extra-spicy version of our signature litti with fiery chokha.', 'price' => 200, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 4],
                ['category' => 'bhojpuri-specials', 'name' => 'Thhekua', 'slug' => 'thhekua', 'description' => 'Traditional Bhojpuri sweet made from wheat flour and jaggery. Dense, nutty, and delicious.', 'price' => 100, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 0],
                ['category' => 'bhojpuri-specials', 'name' => 'Dhuska', 'slug' => 'dhuska', 'description' => 'Deep-fried rice and lentil fritters, crispy and golden. A Bhojpuri breakfast favorite.', 'price' => 120, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 1],
                ['category' => 'bhojpuri-specials', 'name' => 'Chana Ghugni', 'slug' => 'chana-ghugni', 'description' => 'Spicy chickpea curry cooked with onions, tomatoes, and traditional Terai spices.', 'price' => 150, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 3],
                ['category' => 'thali', 'name' => 'Terai Veg Thali', 'slug' => 'terai-veg-thali', 'description' => 'Complete meal with dal, rice, seasonal vegetables, pickle, and papad.', 'price' => 250, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 2],
                ['category' => 'thali', 'name' => 'Non-Veg Thali', 'slug' => 'non-veg-thali-tk', 'description' => 'Thali with chicken curry, dal, rice, vegetables, and sides.', 'price' => 350, 'is_vegetarian' => false, 'spice_level' => 2],
                ['category' => 'snacks', 'name' => 'Samosa', 'slug' => 'samosa-tk', 'description' => 'Crispy pastry filled with spiced potato and peas. Served with tamarind chutney.', 'price' => 80, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 2],
                ['category' => 'snacks', 'name' => 'Pakora', 'slug' => 'pakora-tk', 'description' => 'Mixed vegetable fritters dipped in gram flour batter and deep-fried.', 'price' => 100, 'is_vegetarian' => true, 'is_vegan' => true, 'spice_level' => 1],
                ['category' => 'drinks', 'name' => 'Jaljeera', 'slug' => 'jaljeera-tk', 'description' => 'Refreshing cumin and mint drink with a tangy kick. The ultimate thirst quencher.', 'price' => 60, 'is_vegetarian' => true, 'is_vegan' => true, 'is_gluten_free' => true, 'spice_level' => 1],
                ['category' => 'drinks', 'name' => 'Lassi (Sweet)', 'slug' => 'lassi-sweet-tk', 'description' => 'Thick, sweet yogurt drink blended until smooth and creamy.', 'price' => 80, 'is_vegetarian' => true, 'is_vegan' => false, 'spice_level' => 0],
            ],
        ];

        foreach ($allItems as $restaurantSlug => $items) {
            $restaurant = Restaurant::where('slug', $restaurantSlug)->first();
            if (!$restaurant) continue;

            foreach ($items as $index => $item) {
                $category = Category::where('restaurant_id', $restaurant->id)
                    ->where('slug', $item['category'])
                    ->first();

                if (!$category) continue;

                $price = (float) $item['price'];

                MenuItem::updateOrCreate(
                    ['restaurant_id' => $restaurant->id, 'slug' => $item['slug']],
                    [
                        'category_id' => $category->id,
                        'name' => $item['name'],
                        'description' => $item['description'],
                        'price' => $price,
                        'discount_price' => null,
                        'is_available' => true,
                        'is_popular' => $item['is_popular'] ?? false,
                        'is_featured' => $item['is_featured'] ?? false,
                        'is_vegetarian' => $item['is_vegetarian'] ?? false,
                        'is_vegan' => $item['is_vegan'] ?? false,
                        'is_gluten_free' => $item['is_gluten_free'] ?? false,
                        'dietary_tags' => array_filter([
                            ($item['is_vegetarian'] ?? false) ? 'vegetarian' : null,
                            ($item['is_vegan'] ?? false) ? 'vegan' : null,
                            ($item['is_gluten_free'] ?? false) ? 'gluten-free' : null,
                        ]),
                        'spice_level' => $item['spice_level'] ?? 0,
                        'sort_order' => $index + 1,
                    ]
                );
            }
        }

        $this->command->info('Menu items seeded successfully.');
    }
}

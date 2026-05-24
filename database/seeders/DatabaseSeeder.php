<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Users
        
        // Admin
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@marketplace.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_approved' => true,
            'phone' => '+1-555-0100',
        ]);

        // Approved Seller
        $seller1 = User::create([
            'name' => 'Apex Electronics Shop',
            'email' => 'seller1@marketplace.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'is_approved' => true,
            'shop_name' => 'Apex Electronics',
            'shop_description' => 'High quality premium electronics, gadgets, and smart devices.',
            'phone' => '+1-555-0199',
        ]);

        // Pending Seller
        User::create([
            'name' => 'Vogue Fashion Hub',
            'email' => 'seller2@marketplace.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'is_approved' => false,
            'shop_name' => 'Vogue Fashion',
            'shop_description' => 'Trending outfits, premium apparel, and designer accessories.',
            'phone' => '+1-555-0188',
        ]);

        // Customers
        $customer1 = User::create([
            'name' => 'John Doe',
            'email' => 'customer1@marketplace.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_approved' => true,
            'phone' => '+1-555-0211',
        ]);

        $customer2 = User::create([
            'name' => 'Alice Smith',
            'email' => 'customer2@marketplace.com',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'is_approved' => true,
            'phone' => '+1-555-0222',
        ]);

        // 2. Create Categories
        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'description' => 'Gadgets, smartphones, audio systems, and high-tech components.',
        ]);

        $fashion = Category::create([
            'name' => 'Fashion & Apparel',
            'slug' => 'fashion-apparel',
            'description' => 'Designer clothing, trendy streetwear, shoes, and activewear.',
        ]);

        $homeLiving = Category::create([
            'name' => 'Home & Living',
            'slug' => 'home-living',
            'description' => 'Elegant furniture, modern decor, kitchen essentials, and bedding.',
        ]);

        $books = Category::create([
            'name' => 'Books & Stationery',
            'slug' => 'books-stationery',
            'description' => 'Best-selling novels, academic textbooks, planners, and art supplies.',
        ]);

        // 3. Create Products for Approved Seller (Apex Electronics)

        // ================= SECTION 1: ELECTRONICS (5 Products) =================
        $product1 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $electronics->id,
            'name' => 'Smartwatch Pro GPS',
            'slug' => 'smartwatch-pro-gps',
            'description' => 'Premium smartwatch with integrated GPS tracker, heart rate monitor, sleep analysis, and up to 10 days of continuous battery life. Made with aerospace-grade aluminum casing and a comfortable, sweat-resistant silicone strap.',
            'price' => 199.99,
            'stock' => 15,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product2 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $electronics->id,
            'name' => 'Noise-Cancelling Headphones X1',
            'slug' => 'noise-cancelling-headphones-x1',
            'description' => 'Wireless over-ear headphones featuring state-of-the-art hybrid active noise cancellation (ANC), premium high-resolution spatial audio, built-in voice assistant, and a rapid fast-charge battery providing 40 hours of playback.',
            'price' => 129.50,
            'stock' => 8,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product3 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $electronics->id,
            'name' => 'Bluetooth Pocket Speaker',
            'slug' => 'bluetooth-pocket-speaker',
            'description' => 'Ultra-portable water-resistant Bluetooth speaker that packs a heavy punch. Features deep, rich 360-degree stereo sound, durable rugged construction, and a carabiner strap for music on-the-go.',
            'price' => 45.00,
            'stock' => 2, // Low stock on purpose to trigger alerts!
            'image_path' => null,
            'is_active' => true,
        ]);

        $product4 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $electronics->id,
            'name' => 'Mechanical Wireless Keyboard',
            'slug' => 'mechanical-wireless-keyboard',
            'description' => 'Tactile, minimalist mechanical keyboard designed for high productivity. Features hot-swappable key switches, custom monochromatic white backlighting, dual Bluetooth/USB-C connection, and up to 200 hours of wireless use.',
            'price' => 89.99,
            'stock' => 12,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product5 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $electronics->id,
            'name' => 'Ultra HD 4K Webcam',
            'slug' => 'ultra-hd-4k-webcam',
            'description' => 'Professional-grade 4K streaming webcam featuring high-fidelity stereo dual microphones, auto-lighting correction, adjustable wide-angle field of view, and an elegant privacy cover shutter.',
            'price' => 75.00,
            'stock' => 5,
            'image_path' => null,
            'is_active' => true,
        ]);

        // ================= SECTION 2: FASHION & APPAREL (5 Products) =================
        $product6 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $fashion->id,
            'name' => 'Minimalist Leather Wallet',
            'slug' => 'minimalist-leather-wallet',
            'description' => 'Ultra-thin, handcrafted full-grain leather card holder wallet. Houses up to 8 credit cards, cash compartment, and is equipped with advanced RFID secure blocking technology.',
            'price' => 39.00,
            'stock' => 25,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product7 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $fashion->id,
            'name' => 'Organic Cotton Hoodie',
            'slug' => 'organic-cotton-hoodie',
            'description' => 'Premium heavy-weight loopback organic cotton pullover hoodie. Exquisite minimal styling, loose boxy relaxed fit, double-layer drawstring hood, and deep front pockets.',
            'price' => 55.00,
            'stock' => 14,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product8 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $fashion->id,
            'name' => 'Classic Canvas Sneakers',
            'slug' => 'classic-canvas-sneakers',
            'description' => 'Timeless minimal low-top canvas lace-up sneakers. Durable vulcanized rubber outsole, Ortholite cushioned insoles, and double-stitched canvas uppers for long-lasting daily comfort.',
            'price' => 48.50,
            'stock' => 9,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product9 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $fashion->id,
            'name' => 'Vintage Polarized Sunglasses',
            'slug' => 'vintage-polarized-sunglasses',
            'description' => 'Elegant handcrafted acetate frame polarized sunglasses. Features 100% UV400 protective scratch-resistant lenses, and durable gold-plated spring hinge construction.',
            'price' => 24.99,
            'stock' => 3, // Low stock!
            'image_path' => null,
            'is_active' => true,
        ]);

        $product10 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $fashion->id,
            'name' => 'Waterproof Travel Backpack',
            'slug' => 'waterproof-travel-backpack',
            'description' => 'High-capacity heavy-duty adventure backpack made with military-grade ballistic nylon. Fully padded 16-inch laptop pocket, dual bottle sleeves, and custom ergonomic breathable shoulder straps.',
            'price' => 65.00,
            'stock' => 18,
            'image_path' => null,
            'is_active' => true,
        ]);

        // ================= SECTION 3: HOME & LIVING (5 Products) =================
        $product11 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $homeLiving->id,
            'name' => 'Ceramic Coffee Mug Set',
            'slug' => 'ceramic-coffee-mug-set',
            'description' => 'Artisanal set of 4 matte-glazed ceramic coffee mugs. Hand-thrown durable stoneware construction, wide heat-insulated handle, and stackable design for easy shelf organization.',
            'price' => 28.00,
            'stock' => 30,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product12 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $homeLiving->id,
            'name' => 'Soy Wax Scented Candle',
            'slug' => 'soy-wax-scented-candle',
            'description' => 'All-natural vegan soy wax candle in an elegant amber glass jar. Custom lavender and vanilla scent with a clean-burning cotton wick providing up to 45 hours of continuous aromatic burn time.',
            'price' => 15.99,
            'stock' => 40,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product13 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $homeLiving->id,
            'name' => 'Modernist Desk Organizer',
            'slug' => 'modernist-desk-organizer',
            'description' => 'Minimalist desk storage unit featuring modular aluminum sections, custom pen slots, phone resting stand, and a drawer compartment for sticky notes and paperclips.',
            'price' => 34.50,
            'stock' => 11,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product14 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $homeLiving->id,
            'name' => 'Handwoven Linen Cushion Cover',
            'slug' => 'handwoven-linen-cushion-cover',
            'description' => 'Organic handcrafted pure linen cushion cover. Breathable texture, custom invisible bottom zipper closure, and classic piping borders. Fits standard 18x18 inch cushions.',
            'price' => 22.00,
            'stock' => 5,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product15 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $homeLiving->id,
            'name' => 'Minimalist Metal Table Lamp',
            'slug' => 'minimalist-metal-table-lamp',
            'description' => 'Sleek, arching matte-black table lamp featuring a solid concrete base, adjustable brass angle dial joints, and customized warm-dim LED lighting bulbs.',
            'price' => 49.99,
            'stock' => 4, // Low stock!
            'image_path' => null,
            'is_active' => true,
        ]);

        // ================= SECTION 4: BOOKS & STATIONERY (5 Products) =================
        $product16 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $books->id,
            'name' => 'Premium Hardcover Sketchbook',
            'slug' => 'premium-hardcover-sketchbook',
            'description' => 'Professional heavy-weight 200GSM acid-free blank sketchbook. Perfect for markers, pencils, ink, watercolours, and mixed media. Durable thread-bound lay-flat binding.',
            'price' => 18.50,
            'stock' => 50,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product17 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $books->id,
            'name' => 'Elegant Brass Fountain Pen',
            'slug' => 'elegant-brass-fountain-pen',
            'description' => 'Solid brass precision-balanced fountain pen. Fine gold-plated iridium nib, custom piston converter ink suction system, and an elegant velvet-lined presentation gift box.',
            'price' => 42.00,
            'stock' => 15,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product18 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $books->id,
            'name' => 'The Art of Simplicity Book',
            'slug' => 'the-art-of-simplicity-book',
            'description' => 'Bestselling hardcover publication exploring the principles of minimalism in life, home design, desktop productivity, and personal philosophy. Written by visionary thinker Arthur Vance.',
            'price' => 26.00,
            'stock' => 7,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product19 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $books->id,
            'name' => 'Monochromatic Weekly Planner',
            'slug' => 'monochromatic-weekly-planner',
            'description' => 'Undated minimalist 12-month weekly productivity journal planner. Highlights clean layouts, double-spread weekly schedules, monthly habit trackers, and blank grid note-taking spaces.',
            'price' => 14.99,
            'stock' => 20,
            'image_path' => null,
            'is_active' => true,
        ]);

        $product20 = Product::create([
            'seller_id' => $seller1->id,
            'category_id' => $books->id,
            'name' => 'Leather Journal Notebook',
            'slug' => 'leather-journal-notebook',
            'description' => 'Elegant handcrafted refillable leather cover notebook. Features 240 pages of premium ruled cream paper, leather strap closure, and custom ribbon bookmarks.',
            'price' => 28.00,
            'stock' => 3, // Low stock!
            'image_path' => null,
            'is_active' => true,
        ]);

        // 4. Create Reviews for products
        Review::create([
            'product_id' => $product1->id,
            'customer_id' => $customer1->id,
            'rating' => 5,
            'comment' => 'Absolutely outstanding smartwatch. The GPS is highly accurate, battery lasts more than a week, and the display is crystal clear in broad daylight. Highly recommended!',
        ]);

        Review::create([
            'product_id' => $product1->id,
            'customer_id' => $customer2->id,
            'rating' => 4,
            'comment' => 'Very solid watch with excellent health tracking. Design is sleek and looks premium. Syncing with my phone is fast. Docked one star because the charging cable is a bit short.',
        ]);

        Review::create([
            'product_id' => $product2->id,
            'customer_id' => $customer1->id,
            'rating' => 5,
            'comment' => 'The active noise cancellation is pure magic. It blocks everything on my daily train commute. Extremely comfortable padding as well.',
        ]);
    }
}

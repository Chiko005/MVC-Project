<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Review;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test unapproved sellers are blocked from vendor dashboard and redirected.
     */
    public function test_unapproved_sellers_are_redirected_to_pending()
    {
        $seller = User::create([
            'name' => 'Pending Seller',
            'email' => 'pending@seller.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
            'is_approved' => false,
            'shop_name' => 'Pending Shop',
            'shop_description' => 'Cool description that is long enough.',
            'phone' => '+1-555-1234',
        ]);

        $response = $this->actingAs($seller)->get('/seller/dashboard');

        $response->assertStatus(302);
        $response->assertRedirect('/seller/pending');
    }

    /**
     * Test approved sellers can view their dashboard successfully.
     */
    public function test_approved_sellers_can_view_dashboard()
    {
        $seller = User::create([
            'name' => 'Active Seller',
            'email' => 'active@seller.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
            'is_approved' => true,
            'shop_name' => 'Active Shop',
            'shop_description' => 'Cool description that is long enough.',
            'phone' => '+1-555-4321',
        ]);

        $response = $this->actingAs($seller)->get('/seller/dashboard');

        $response->assertStatus(200);
        $response->assertViewIs('seller.dashboard');
    }

    /**
     * Test checkout stock reduction.
     */
    public function test_stock_is_reduced_on_successful_checkout()
    {
        $customer = User::create([
            'name' => 'Buyer',
            'email' => 'buyer@customer.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
            'is_approved' => true,
        ]);

        $seller = User::create([
            'name' => 'Vendor',
            'email' => 'vendor@seller.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
            'is_approved' => true,
            'shop_name' => 'Vendor Shop',
            'shop_description' => 'Shop description that is long.',
            'phone' => '+1-555-9876',
        ]);

        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'name' => 'Test Phone',
            'slug' => 'test-phone',
            'description' => 'Description of test phone.',
            'price' => 500.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        // Place simulated cart session
        $cart = [
            $product->id => [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 2,
                'image_path' => null,
                'slug' => $product->slug,
                'shop_name' => 'Vendor Shop',
            ]
        ];

        $response = $this->actingAs($customer)
            ->withSession(['cart' => $cart])
            ->post('/checkout', [
                'shipping_address' => '123 Test Street, New York, NY 10001',
                'payment_method' => 'cod',
            ]);

        $response->assertRedirect('/customer/dashboard');
        
        // Verify database stock is reduced from 10 to 8
        $this->assertEquals(8, $product->fresh()->stock);

        // Verify order is created
        $this->assertDatabaseHas('orders', [
            'customer_id' => $customer->id,
            'status' => 'pending',
            'payment_method' => 'cod',
        ]);
    }

    /**
     * Test average rating logic.
     */
    public function test_product_average_rating_calculation()
    {
        $seller = User::create([
            'name' => 'Vendor',
            'email' => 'vendor@seller.com',
            'password' => bcrypt('password'),
            'role' => 'seller',
            'is_approved' => true,
            'shop_name' => 'Vendor Shop',
            'shop_description' => 'Shop description that is long.',
            'phone' => '+1-555-9876',
        ]);

        $category = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
        ]);

        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'name' => 'Gadget',
            'slug' => 'gadget',
            'description' => 'Description of gadget.',
            'price' => 50.00,
            'stock' => 10,
            'is_active' => true,
        ]);

        $customer1 = User::create([
            'name' => 'Buyer 1',
            'email' => 'buyer1@customer.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        $customer2 = User::create([
            'name' => 'Buyer 2',
            'email' => 'buyer2@customer.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        // Add 5 star and 4 star reviews
        Review::create([
            'product_id' => $product->id,
            'customer_id' => $customer1->id,
            'rating' => 5,
            'comment' => 'Excellent product!',
        ]);

        Review::create([
            'product_id' => $product->id,
            'customer_id' => $customer2->id,
            'rating' => 4,
            'comment' => 'Pretty good gadget.',
        ]);

        $this->assertEquals(4.5, $product->averageRating());
    }
}

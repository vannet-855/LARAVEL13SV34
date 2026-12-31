<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate', [
            '--path' => 'database/migrations/2026_10_22_081034_create_categories_table.php',
        ]);
    }

    public function test_index_lists_products_with_categories(): void
    {
        $category = Category::create([
            'categoryname' => 'Soft Drink',
            'description' => 'Cold drinks',
        ]);

        Product::create([
            'productname' => 'Fanta',
            'price' => 2.33,
            'quantity' => 7700,
            'description' => 'Orange drink',
            'catid' => $category->categoryid,
        ]);

        $this->getJson('/api/products')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.0.productname', 'Fanta')
            ->assertJsonPath('data.0.category.categoryname', 'Soft Drink');
    }

    public function test_show_returns_a_product_by_id(): void
    {
        $category = Category::create([
            'categoryname' => 'Beer',
            'description' => 'Beverages',
        ]);

        $product = Product::create([
            'productname' => 'Tiger',
            'price' => 6.77,
            'quantity' => 900,
            'description' => 'Beer',
            'catid' => $category->categoryid,
        ]);

        $this->getJson('/api/products/'.$product->productid)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.productname', 'Tiger')
            ->assertJsonPath('data.category.categoryname', 'Beer');
    }

    public function test_show_returns_not_found_for_unknown_product(): void
    {
        $this->getJson('/api/products/999999')
            ->assertNotFound();
    }

    public function test_search_returns_matching_products(): void
    {
        $category = Category::create([
            'categoryname' => 'Soft Drink',
            'description' => 'Cold drinks',
        ]);

        Product::create([
            'productname' => 'Fanta Cold',
            'price' => 2.33,
            'quantity' => 1100,
            'description' => 'Orange drink',
            'catid' => $category->categoryid,
        ]);

        Product::create([
            'productname' => 'Tiger',
            'price' => 6.77,
            'quantity' => 900,
            'description' => 'Beer',
            'catid' => $category->categoryid,
        ]);

        $this->getJson('/api/products/search?productname=Co')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.productname', 'Fanta Cold')
            ->assertJsonPath('data.0.category.categoryname', 'Soft Drink');
    }

    public function test_store_update_and_destroy_manage_a_product(): void
    {
        $category = Category::create([
            'categoryname' => 'Food',
            'description' => 'Meals',
        ]);

        $createResponse = $this->postJson('/api/products', [
            'productname' => 'Fried Rice',
            'price' => 3.50,
            'quantity' => 20,
            'description' => 'Rice dish',
            'catid' => $category->categoryid,
        ]);

        $createResponse
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.productname', 'Fried Rice');

        $productId = $createResponse->json('data.productid');

        $this->putJson('/api/products/'.$productId, [
            'productname' => 'Special Fried Rice',
            'price' => 4.25,
            'quantity' => 25,
            'description' => 'Updated rice dish',
            'catid' => $category->categoryid,
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Product update successfully')
            ->assertJsonPath('data.productname', 'Special Fried Rice');

        $this->assertDatabaseHas('products', [
            'productid' => $productId,
            'productname' => 'Special Fried Rice',
        ]);

        $this->deleteJson('/api/products/'.$productId)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Product delete successfully')
            ->assertJsonPath('data.productid', $productId);

        $this->assertDatabaseMissing('products', [
            'productid' => $productId,
        ]);
    }
}

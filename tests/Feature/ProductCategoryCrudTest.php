<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Tests\TestCase;

class ProductCategoryCrudTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate', [
            '--path' => 'database/migrations/2026_10_22_081034_create_categories_table.php',
        ]);
    }

    public function test_create_product_page_loads_successfully(): void
    {
        $category = Category::create([
            'categoryname' => 'Soft Drink',
            'description' => 'Cold drinks',
        ]);

        $response = $this->get('/product');

        $response->assertStatus(200);
        $response->assertSee('CREATE PRODUCT INFORMATION');
        $response->assertSee($category->categoryname);
        $response->assertSee(route('product.store'));
        $response->assertSee(route('product.list'));
    }

    public function test_store_creates_product_and_redirects_to_list(): void
    {
        $category = Category::create([
            'categoryname' => 'Beer',
            'description' => 'Beverages',
        ]);

        $response = $this->post(route('product.store'), [
            'productname' => 'Test Drink',
            'price' => 5.50,
            'quantity' => 10,
            'description' => 'Test description',
            'catid' => $category->categoryid,
        ]);

        $response->assertRedirect('/product/list');
        $response->assertSessionHas('success', 'Product created successfully!');

        $this->assertDatabaseHas('products', [
            'productname' => 'Test Drink',
            'price' => 5.50,
            'quantity' => 10,
            'catid' => $category->categoryid,
        ]);
    }

    public function test_list_product_page_displays_products_with_category(): void
    {
        $category = Category::create([
            'categoryname' => 'Food',
            'description' => 'Meals',
        ]);

        $product = Product::create([
            'productname' => 'Fried Rice',
            'price' => 3.50,
            'quantity' => 20,
            'description' => null,
            'catid' => $category->categoryid,
        ]);

        $response = $this->get(route('product.list'));

        $response->assertStatus(200);
        $response->assertSee('LIST PRODUCT INFORMATION');
        $response->assertSee('Fried Rice');
        $response->assertSee('Food');
        $response->assertSee('$3.50');
        $response->assertSee('20 Unit');
        $response->assertSee('$70.00');
        $response->assertSee('N/A');
        $response->assertSee(route('product.create'));
        $response->assertSee(route('product.edit', $product->productid));
        $response->assertSee(route('product.delete', $product->productid));
    }

    public function test_addproduct_get_and_post_work(): void
    {
        $category = Category::create([
            'categoryname' => 'Snacks',
            'description' => 'Light snacks',
        ]);

        $this->get('/product/addproduct')->assertStatus(200);

        $response = $this->post('/product/addproduct', [
            'productname' => 'Chips',
            'price' => 2.50,
            'quantity' => 5,
            'description' => 'Crispy chips',
            'catid' => $category->categoryid,
        ]);

        $response->assertRedirect('/product/list');
        $this->assertDatabaseHas('products', ['productname' => 'Chips']);
    }

    public function test_edit_update_and_delete_product_work(): void
    {
        $category = Category::create([
            'categoryname' => 'Coffee',
            'description' => 'Hot and iced coffee',
        ]);

        $product = Product::create([
            'productname' => 'Latte',
            'price' => 3.00,
            'quantity' => 10,
            'description' => 'Iced latte',
            'catid' => $category->categoryid,
        ]);

        $this->get(route('product.edit', $product->productid))
            ->assertStatus(200)
            ->assertSee('UPDATE PRODUCT INFORMATION')
            ->assertSee('Latte');

        $updateResponse = $this->put(route('product.update', $product->productid), [
            'productname' => 'Caramel Latte',
            'price' => 4.00,
            'quantity' => 15,
            'description' => 'Updated latte',
            'catid' => $category->categoryid,
        ]);

        $updateResponse->assertRedirect(route('product.list'));
        $this->assertDatabaseHas('products', [
            'productid' => $product->productid,
            'productname' => 'Caramel Latte',
            'price' => 4.00,
            'quantity' => 15,
        ]);

        $this->get(route('product.delete', $product->productid))
            ->assertStatus(200)
            ->assertSee('Delete Product')
            ->assertSee('Are you sure?')
            ->assertSee('Caramel Latte')
            ->assertSee(route('product.destroy', $product->productid));

        $deleteResponse = $this->delete(route('product.destroy', $product->productid));
        $deleteResponse->assertRedirect(route('product.list'));
        $deleteResponse->assertSessionHas('success', 'Product deleted successfully!');
        $this->assertDatabaseMissing('products', ['productid' => $product->productid]);
    }
}

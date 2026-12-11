<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryProductManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::firstOrCreate([
            'name' => $roleName,
        ]);

        return User::factory()->create([
            'role_id' => $role->id,
            'status' => 'active',
        ]);
    }

    public function test_admin_can_create_category(): void
    {
        $admin = $this->createUserWithRole('Admin');

        $response = $this->actingAs($admin)->post('/categories', [
            'name' => 'Electronics',
            'description' => 'Electronic products',
        ]);

        $response->assertRedirect('/categories');

        $this->assertDatabaseHas('categories', [
            'name' => 'Electronics',
        ]);
    }

    public function test_manager_can_create_product(): void
    {
        $manager = $this->createUserWithRole('Manager');

        $category = Category::create([
            'name' => 'Electronics',
            'description' => 'Electronic products',
            'status' => 'active',
        ]);

        $response = $this->actingAs($manager)->post('/products', [
            'category_id' => $category->id,
            'name' => 'Test Fan',
            'sku' => 'FAN-TEST',
            'cost_price' => 15000,
            'selling_price' => 20000,
            'minimum_stock' => 5,
        ]);

        $response->assertRedirect('/products');

        $this->assertDatabaseHas('products', [
            'name' => 'Test Fan',
            'sku' => 'FAN-TEST',
            'stock_quantity' => 0,
            'status' => 'active',
        ]);
    }

    public function test_cashier_can_view_categories_and_products(): void
    {
        $cashier = $this->createUserWithRole('Cashier');

        $this->actingAs($cashier)
            ->get('/categories')
            ->assertOk();

        $this->actingAs($cashier)
            ->get('/products')
            ->assertOk();
    }

    public function test_cashier_cannot_access_category_or_product_management(): void
    {
        $cashier = $this->createUserWithRole('Cashier');

        $this->actingAs($cashier)
            ->get('/categories/create')
            ->assertForbidden();

        $this->actingAs($cashier)
            ->get('/products/create')
            ->assertForbidden();
    }

    public function test_product_deactivation_preserves_product_record(): void
    {
        $admin = $this->createUserWithRole('Admin');

        $category = Category::create([
            'name' => 'Electronics',
            'status' => 'active',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Test Fan',
            'sku' => 'FAN-TEST',
            'cost_price' => 15000,
            'selling_price' => 20000,
            'stock_quantity' => 0,
            'minimum_stock' => 5,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->delete("/products/{$product->id}")
            ->assertRedirect('/products');

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'status' => 'inactive',
        ]);
    }
}
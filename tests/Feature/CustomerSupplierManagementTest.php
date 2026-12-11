<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerSupplierManagementTest extends TestCase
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

    public function test_admin_can_create_customer(): void
    {
        $admin = $this->createUserWithRole('Admin');

        $response = $this->actingAs($admin)->post('/customers', [
            'name' => 'John Customer',
            'phone' => '0771234567',
            'email' => 'john@example.com',
            'address' => 'Colombo',
        ]);

        $response->assertRedirect('/customers');

        $this->assertDatabaseHas('customers', [
            'name' => 'John Customer',
            'phone' => '0771234567',
            'status' => 'active',
        ]);
    }

    public function test_manager_can_create_supplier(): void
    {
        $manager = $this->createUserWithRole('Manager');

        $response = $this->actingAs($manager)->post('/suppliers', [
            'name' => 'ABC Supplier',
            'company_name' => 'ABC Company',
            'phone' => '0779876543',
            'email' => 'abc@example.com',
            'address' => 'Kandy',
        ]);

        $response->assertRedirect('/suppliers');

        $this->assertDatabaseHas('suppliers', [
            'name' => 'ABC Supplier',
            'company_name' => 'ABC Company',
            'status' => 'active',
        ]);
    }

    public function test_cashier_can_view_customers_and_suppliers(): void
    {
        $cashier = $this->createUserWithRole('Cashier');

        $this->actingAs($cashier)
            ->get('/customers')
            ->assertOk();

        $this->actingAs($cashier)
            ->get('/suppliers')
            ->assertOk();
    }

    public function test_cashier_cannot_access_customer_or_supplier_management(): void
    {
        $cashier = $this->createUserWithRole('Cashier');

        $this->actingAs($cashier)
            ->get('/customers/create')
            ->assertForbidden();

        $this->actingAs($cashier)
            ->get('/suppliers/create')
            ->assertForbidden();
    }

    public function test_customer_deactivation_preserves_record(): void
    {
        $admin = $this->createUserWithRole('Admin');

        $customer = Customer::create([
            'name' => 'Test Customer',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->delete("/customers/{$customer->id}")
            ->assertRedirect('/customers');

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Test Customer',
            'status' => 'inactive',
        ]);
    }

    public function test_supplier_deactivation_preserves_record(): void
    {
        $admin = $this->createUserWithRole('Admin');

        $supplier = Supplier::create([
            'name' => 'Test Supplier',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->delete("/suppliers/{$supplier->id}")
            ->assertRedirect('/suppliers');

        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'name' => 'Test Supplier',
            'status' => 'inactive',
        ]);
    }

    public function test_manager_can_update_customer_and_supplier(): void
    {
        $manager = $this->createUserWithRole('Manager');

        $customer = Customer::create([
            'name' => 'Old Customer',
            'status' => 'active',
        ]);

        $supplier = Supplier::create([
            'name' => 'Old Supplier',
            'status' => 'active',
        ]);

        $this->actingAs($manager)
            ->put("/customers/{$customer->id}", [
                'name' => 'Updated Customer',
                'phone' => '0771111111',
                'status' => 'active',
            ])
            ->assertRedirect('/customers');

        $this->actingAs($manager)
            ->put("/suppliers/{$supplier->id}", [
                'name' => 'Updated Supplier',
                'company_name' => 'Updated Company',
                'status' => 'active',
            ])
            ->assertRedirect('/suppliers');

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name' => 'Updated Customer',
        ]);

        $this->assertDatabaseHas('suppliers', [
            'id' => $supplier->id,
            'name' => 'Updated Supplier',
        ]);
    }

    public function test_customer_search_returns_matching_results(): void
    {
        $admin = $this->createUserWithRole('Admin');

        Customer::create([
            'name' => 'Ramsan Customer',
            'status' => 'active',
        ]);

        Customer::create([
            'name' => 'Other Customer',
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get('/customers?search=Ramsan')
            ->assertOk()
            ->assertSee('Ramsan Customer')
            ->assertDontSee('Other Customer');
    }
}
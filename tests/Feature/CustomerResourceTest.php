<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The seven CustomerController actions work for a logged-in user.
 */
class CustomerResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create());
    }

    public function test_index_lists_and_searches_customers(): void
    {
        Customer::factory()->create(['full_name' => 'Maria Santos']);
        Customer::factory()->create(['full_name' => 'Jose Reyes']);

        $this->get('/customers')->assertOk()->assertSee('Maria Santos')->assertSee('Jose Reyes');
        $this->get('/customers?search=maria')->assertOk()->assertSee('Maria Santos')->assertDontSee('Jose Reyes');
    }

    public function test_store_saves_a_valid_customer(): void
    {
        $response = $this->post('/customers', ['full_name' => 'Juan Dela Cruz', 'email' => 'juan@email.com', 'phone' => '0917 123 4567']);

        $customer = Customer::firstWhere('email', 'juan@email.com');
        $this->assertNotNull($customer);
        $response->assertRedirect(route('customers.show', $customer))->assertSessionHas('status', 'Customer added.');
    }

    public function test_store_rejects_invalid_input_and_keeps_what_was_typed(): void
    {
        $this->from('/customers/create')
            ->post('/customers', ['full_name' => '', 'email' => 'juan.delacruz', 'phone' => 'abc'])
            ->assertRedirect('/customers/create')
            ->assertSessionHasErrors(['full_name', 'email', 'phone'])
            ->assertSessionHasInput('email', 'juan.delacruz');

        $this->assertDatabaseCount('customers', 0);
    }

    public function test_show_and_edit_display_the_customer(): void
    {
        $customer = Customer::factory()->create(['full_name' => 'Ana Cruz']);

        $this->get("/customers/{$customer->id}")->assertOk()->assertSee('Ana Cruz');
        $this->get("/customers/{$customer->id}/edit")->assertOk()->assertSee('value="Ana Cruz"', false);
    }

    public function test_update_saves_changes(): void
    {
        $customer = Customer::factory()->create();

        $this->put("/customers/{$customer->id}", ['full_name' => 'Ana Cruz-Lim', 'email' => 'ana@email.com', 'phone' => null])
            ->assertRedirect(route('customers.show', $customer));

        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'full_name' => 'Ana Cruz-Lim', 'phone' => null]);
    }

    public function test_destroy_deletes_the_customer(): void
    {
        $customer = Customer::factory()->create();

        $this->delete("/customers/{$customer->id}")->assertRedirect(route('customers.index'));
        $this->assertModelMissing($customer);
    }
}

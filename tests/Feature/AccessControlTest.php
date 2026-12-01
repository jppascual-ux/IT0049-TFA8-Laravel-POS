<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * TFA8 step 6 — "Test your access control": every customer and user page
 * redirects a logged-out visitor to /login, and loads for a logged-in user.
 */
class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string}>
     */
    public static function protectedPages(): array
    {
        return [
            'dashboard' => ['/dashboard'],
            'customers.index' => ['/customers'],
            'customers.create' => ['/customers/create'],
            'customers.show' => ['/customers/{customer}'],
            'customers.edit' => ['/customers/{customer}/edit'],
            'users.index' => ['/users'],
            'users.create' => ['/users/create'],
            'users.show' => ['/users/{user}'],
            'users.edit' => ['/users/{user}/edit'],
        ];
    }

    private function url(string $pattern, Customer $customer, User $user): string
    {
        return str_replace(['{customer}', '{user}'], [$customer->id, $user->id], $pattern);
    }

    #[DataProvider('protectedPages')]
    public function test_guests_are_redirected_to_login(string $pattern): void
    {
        $url = $this->url($pattern, Customer::factory()->create(), User::factory()->create());

        $this->get($url)->assertRedirect(route('login'));
    }

    #[DataProvider('protectedPages')]
    public function test_logged_in_users_can_open_the_page(string $pattern): void
    {
        $user = User::factory()->create();
        $url = $this->url($pattern, Customer::factory()->create(), $user);

        $this->actingAs($user)->get($url)->assertOk();
    }

    public function test_guests_cannot_create_update_or_delete_records(): void
    {
        $customer = Customer::factory()->create(['full_name' => 'Original Name']);
        $user = User::factory()->create();

        $this->post('/customers', ['full_name' => 'Intruder', 'email' => 'x@example.com'])->assertRedirect(route('login'));
        $this->put("/customers/{$customer->id}", ['full_name' => 'Changed', 'email' => 'x@example.com'])->assertRedirect(route('login'));
        $this->delete("/customers/{$customer->id}")->assertRedirect(route('login'));
        $this->post('/users', ['name' => 'Intruder', 'email' => 'i@example.com', 'password' => 'password123', 'password_confirmation' => 'password123'])->assertRedirect(route('login'));
        $this->delete("/users/{$user->id}")->assertRedirect(route('login'));

        $this->assertDatabaseCount('customers', 1);
        $this->assertDatabaseHas('customers', ['id' => $customer->id, 'full_name' => 'Original Name']);
        $this->assertDatabaseMissing('users', ['email' => 'i@example.com']);
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_public_pages_do_not_need_a_login(): void
    {
        foreach (['/', '/about', '/tfa/5', '/tfa/6', '/tfa/7', '/tfa/8', '/login', '/register'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_after_logging_out_protected_pages_redirect_again(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/customers')->assertOk();
        $this->post('/logout')->assertRedirect('/');

        $this->assertGuest();
        $this->get('/customers')->assertRedirect(route('login'));
    }

    public function test_login_sends_the_user_back_to_the_page_they_wanted(): void
    {
        $user = User::factory()->create();

        $this->get('/customers/create')->assertRedirect(route('login'));
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect('/customers/create');
    }

    public function test_customer_and_user_routes_are_resource_routes_behind_auth(): void
    {
        foreach (['customers' => 'CustomerController', 'users' => 'UserController'] as $resource => $controller) {
            foreach (['index', 'create', 'store', 'show', 'edit', 'update', 'destroy'] as $action) {
                $route = Route::getRoutes()->getByName("{$resource}.{$action}");

                $this->assertNotNull($route, "Route {$resource}.{$action} is missing");
                $this->assertSame("App\\Http\\Controllers\\{$controller}@{$action}", $route->getActionName());
                $this->assertContains('auth', $route->gatherMiddleware());
            }
        }
    }
}

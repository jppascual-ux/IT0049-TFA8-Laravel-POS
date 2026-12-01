<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * The seven UserController actions work for a logged-in user, and passwords
 * are handled with Laravel's default hashing.
 */
class UserResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['name' => 'System Administrator']);
        $this->actingAs($this->admin);
    }

    public function test_store_creates_a_user_with_a_hashed_password(): void
    {
        $this->post('/users', [
            'name' => 'Joan Aquino',
            'email' => 'joan@pos.test',
            'password' => 'SecretPass1',
            'password_confirmation' => 'SecretPass1',
        ])->assertSessionHasNoErrors();

        $user = User::firstWhere('email', 'joan@pos.test');
        $this->assertNotSame('SecretPass1', $user->getRawOriginal('password'));
        $this->assertTrue(Hash::check('SecretPass1', $user->password));
    }

    public function test_store_rejects_a_duplicate_email_and_mismatched_passwords(): void
    {
        $this->post('/users', [
            'name' => 'Copy',
            'email' => $this->admin->email,
            'password' => 'SecretPass1',
            'password_confirmation' => 'Different1',
        ])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_update_with_blank_password_keeps_the_current_one(): void
    {
        $user = User::factory()->create();
        $hash = $user->password;

        $this->put("/users/{$user->id}", ['name' => 'Renamed', 'email' => $user->email, 'password' => '', 'password_confirmation' => ''])
            ->assertRedirect(route('users.show', $user));

        $this->assertSame($hash, $user->fresh()->password);
        $this->assertSame('Renamed', $user->fresh()->name);
    }

    public function test_update_can_set_a_new_password(): void
    {
        $user = User::factory()->create();

        $this->put("/users/{$user->id}", ['name' => $user->name, 'email' => $user->email, 'password' => 'NewPass2026', 'password_confirmation' => 'NewPass2026']);

        $this->assertTrue(Hash::check('NewPass2026', $user->fresh()->password));
    }

    public function test_a_new_user_can_log_in(): void
    {
        $this->post('/users', ['name' => 'Joan Aquino', 'email' => 'joan@pos.test', 'password' => 'SecretPass1', 'password_confirmation' => 'SecretPass1']);
        $this->post('/logout');

        $this->post('/login', ['email' => 'joan@pos.test', 'password' => 'SecretPass1']);
        $this->assertAuthenticatedAs(User::firstWhere('email', 'joan@pos.test'));
    }

    public function test_users_cannot_delete_their_own_account_here(): void
    {
        $this->from("/users/{$this->admin->id}")->delete("/users/{$this->admin->id}")
            ->assertSessionHas('error');

        $this->assertModelExists($this->admin);
    }

    public function test_destroy_deletes_another_user(): void
    {
        $other = User::factory()->create();

        $this->delete("/users/{$other->id}")->assertRedirect(route('users.index'));
        $this->assertModelMissing($other);
    }
}

<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    private function validData(): array
    {
        return [
            'name'                  => 'João Silva',
            'email'                 => 'joao@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ];
    }

    public function test_register_page_is_accessible(): void
    {
        $this->get(route('register'))->assertStatus(200);
    }

    public function test_authenticated_user_is_redirected_from_register_page(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('register'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_user_can_register(): void
    {
        $this->post(route('register'), $this->validData())
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'joao@example.com']);
    }

    public function test_register_requires_name(): void
    {
        $this->post(route('register'), array_merge($this->validData(), ['name' => '']))
            ->assertSessionHasErrors('name');
    }

    public function test_register_requires_email(): void
    {
        $this->post(route('register'), array_merge($this->validData(), ['email' => '']))
            ->assertSessionHasErrors('email');
    }

    public function test_register_requires_valid_email(): void
    {
        $this->post(route('register'), array_merge($this->validData(), ['email' => 'not-an-email']))
            ->assertSessionHasErrors('email');
    }

    public function test_register_requires_unique_email(): void
    {
        User::factory()->create(['email' => 'joao@example.com']);

        $this->post(route('register'), $this->validData())
            ->assertSessionHasErrors('email');
    }

    public function test_register_requires_password_confirmation(): void
    {
        $this->post(route('register'), array_merge($this->validData(), ['password_confirmation' => 'different']))
            ->assertSessionHasErrors('password');
    }

    public function test_register_requires_minimum_password_length(): void
    {
        $this->post(route('register'), array_merge($this->validData(), [
            'password'              => 'short',
            'password_confirmation' => 'short',
        ]))->assertSessionHasErrors('password');
    }
}

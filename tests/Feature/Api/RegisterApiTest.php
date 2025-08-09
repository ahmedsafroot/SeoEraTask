<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

class RegisterApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--env' => 'testing']);
        $this->artisan('db:seed', ['--class' => 'UserAndAdminRoleSeeder', '--env' => 'testing']);
    }

    public function test_register_success()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'mobile_number' => '01012345679',
            'password' => 'test12345',
            'password_confirmation'=>'test12345'
        ]);

        $response->assertStatus(201)
            ->assertJson(['message' => 'User Created Successfully']);

        $this->assertDatabaseHas('users', [
            'username' => 'testuser',
            'email' => 'test@example.com',
            'mobile_number' => '01012345679',
        ]);

        $user = User::where('username', 'testuser')->first();
        $this->assertTrue(Hash::check('test12345', $user->password));
    }

    public function test_register_fails_with_invalid_mobile_number()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'mobile_number' => '123456789', // Invalid Egyptian mobile
            'password' => 'test12345',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['mobile_number']);
    }

    public function test_register_fails_with_duplicate_email()
    {
        User::create([
            'name' => 'Existing User',
            'username' => 'existinguser',
            'email' => 'test@example.com',
            'mobile_number' => '01012345679',
            'password' => Hash::make('test12345'),
        ]);

        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'mobile_number' => '01098765432',
            'password' => 'test12345',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }
}

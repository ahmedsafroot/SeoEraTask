<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Hash;

class CreatePostApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--env' => 'testing']);
        $this->artisan('db:seed', ['--class' => 'UserAndAdminRoleSeeder', '--env' => 'testing']);
    }

    public function test_create_post_success()
    {
        $user = User::create([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'mobile_number' => '01012345679',
            'password' => Hash::make('test12345'),
        ]);

        $token = JWTAuth::fromUser($user);

        $response = $this->withHeaders(['Authorization' => "Bearer $token"])
            ->postJson('/api/posts', [
                'title' => 'Test Post',
                'description' => 'This is a test post description.',
                'contact_mobile_number'=>'01099389806'
            ]);

        $response->assertStatus(201)
            ->assertJson(['message' => 'Post created successfully']);

        $this->assertDatabaseHas('posts', [
            'title' => 'Test Post',
            'user_id' => $user->id,
        ]);
    }

    public function test_create_post_fails_unauthenticated()
    {
        $response = $this->postJson('/api/posts', [
            'title' => 'Test Post',
            'description' => 'This is a test post description.',
            'contact_mobile_number'=>'01099389806'
        ]);

        $response->assertStatus(401)
            ->assertJson(['message' => 'Unauthenticated.']);
    }

    public function test_create_post_fails_with_long_description()
    {
        $user = User::create([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'mobile_number' => '01012345679',
            'password' => Hash::make('test12345'),
        ]);

        $token = JWTAuth::fromUser($user);

        $response = $this->withHeaders(['Authorization' => "Bearer $token"])
            ->postJson('/api/posts', [
                'title' => 'Test Post',
                'description' => str_repeat('a', 2049), // Exceeds 2048 limit
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['description']);
    }
}

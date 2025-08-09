<?php

namespace Tests\Feature\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use App\Models\User;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class MyPostsApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Run migrations explicitly
        Artisan::call('migrate', ['--database' => 'sqlite', '--env' => 'testing']);
        // Run seeder
        Artisan::call('db:seed', ['--class' => 'UserAndAdminRoleSeeder', '--env' => 'testing']);
    }

    public function test_get_my_posts_success()
    {
        // Create a single user
        $user = User::create([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'mobile_number' => '01012345679',
            'password' => Hash::make('test12345'),
        ]);

        // Create exactly one post
        Post::create([
            'title' => 'My Post',
            'description' => 'My post description',
            'contact_mobile_number' => '01099874506',
            'user_id' => $user->id,
        ]);

        $token = JWTAuth::fromUser($user);

        $response = $this->withHeaders(['Authorization' => "Bearer $token"])
            ->getJson('/api/posts/my-posts');

        $response->assertStatus(200)
                 ->assertJsonCount(1,'data.data')
                 ->assertJsonFragment(['title' => 'My Post']);
    }

    public function test_get_my_posts_fails_unauthenticated()
    {
        $response = $this->getJson('/api/posts/my-posts');

        $response->assertStatus(401)
                 ->assertJson(['message' => 'Unauthenticated.']);
    }
}

<?php

namespace Tests\Feature\Api;

use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use App\Models\User;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tymon\JWTAuth\Facades\JWTAuth;

class OthersPostsApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->artisan('migrate', ['--env' => 'testing']);
        $this->artisan('db:seed', ['--class' => 'UserAndAdminRoleSeeder', '--env' => 'testing']);
    }

    public function test_get_others_posts_success()
    {
        $user1 = User::create([
            'name' => 'Test User 1',
            'username' => 'testuser1',
            'email' => 'test1@example.com',
            'mobile_number' => '01012345679',
            'password' => Hash::make('test12345'),
        ]);

        $user2 = User::create([
            'name' => 'Test User 2',
            'username' => 'testuser2',
            'email' => 'test2@example.com',
            'mobile_number' => '01098765432',
            'password' => Hash::make('test12345'),
        ]);

        Post::create([
            'title' => 'Other Post',
            'description' => 'Other post description',
            'contact_mobile_number'=>'01099874506',
            'user_id' => $user2->id,
        ]);

        $token = JWTAuth::fromUser($user1);

        $response = $this->withHeaders(['Authorization' => "Bearer $token"])
            ->getJson('/api/posts/others');

        $response->assertStatus(200)
            ->assertJsonCount(1,'data.data')
            ->assertJsonFragment(['title' => 'Other Post']);
    }

    public function test_get_others_posts_fails_unauthenticated()
    {
        $response = $this->getJson('/api/posts/others');

        $response->assertStatus(401)
            ->assertJson(['message' => 'Unauthenticated.']);
    }
}

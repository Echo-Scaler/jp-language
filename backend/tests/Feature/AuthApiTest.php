<?php

namespace Tests\Feature;

use App\Models\Bookmark;
use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserVocabularyProgress;
use App\Models\Vocabulary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_valid_data(): void
    {
        $payload = [
            'name' => 'Ko Aung',
            'email' => 'koaung@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'jlpt_target_level' => 'N4',
            'daily_goal_minutes' => 25,
            'device_name' => 'Android-Test-Device',
        ];

        $response = $this->postJson('/api/v1/auth/register', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'user' => [
                        'name' => 'Ko Aung',
                        'email' => 'koaung@example.com',
                        'profile' => [
                            'jlpt_target_level' => 'N4',
                            'daily_goal_minutes' => 25,
                        ],
                    ],
                ],
                'error' => null,
            ]);

        $this->assertNotEmpty($response->json('data.token'));
        $this->assertDatabaseHas('users', ['email' => 'koaung@example.com']);
        $this->assertDatabaseHas('user_profiles', [
            'jlpt_target_level' => 'N4',
            'daily_goal_minutes' => 25,
        ]);
    }

    public function test_registration_fails_with_invalid_or_duplicate_data(): void
    {
        User::create([
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'password' => Hash::make('Password123!'),
        ]);

        // Duplicate email
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Another User',
            'email' => 'existing@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'error' => [
                    'code' => 'VALIDATION_FAILED',
                ],
            ]);

        // Short password
        $responseShort = $this->postJson('/api/v1/auth/register', [
            'name' => 'Short Pass',
            'email' => 'short@example.com',
            'password' => 'pass',
            'password_confirmation' => 'pass',
        ]);

        $responseShort->assertStatus(422);

        // Password confirmation mismatch
        $responseMismatch = $this->postJson('/api/v1/auth/register', [
            'name' => 'Mismatch Pass',
            'email' => 'mismatch@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Different123!',
        ]);

        $responseMismatch->assertStatus(422);
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::create([
            'name' => 'Login User',
            'email' => 'login@example.com',
            'password' => Hash::make('Secret123!'),
        ]);

        UserProfile::create([
            'user_id' => $user->id,
            'jlpt_target_level' => 'N5',
            'daily_goal_minutes' => 20,
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'login@example.com',
            'password' => 'Secret123!',
            'device_name' => 'Pixel-8',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'user' => [
                        'email' => 'login@example.com',
                        'profile' => [
                            'jlpt_target_level' => 'N5',
                        ],
                    ],
                ],
                'error' => null,
            ]);

        $this->assertNotEmpty($response->json('data.token'));
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::create([
            'name' => 'Login User',
            'email' => 'login@example.com',
            'password' => Hash::make('Secret123!'),
        ]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'login@example.com',
            'password' => 'WrongPassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'error' => [
                    'code' => 'INVALID_CREDENTIALS',
                ],
            ]);
    }

    public function test_user_can_logout_and_token_is_revoked(): void
    {
        $user = User::create([
            'name' => 'Logout User',
            'email' => 'logout@example.com',
            'password' => Hash::make('Secret123!'),
        ]);

        $token = $user->createToken('test_token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/auth/logout');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'message' => 'Logged out successfully.',
                ],
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 0);

        app('auth')->forgetGuards();

        // Attempting to access protected profile endpoint with revoked token
        $checkResponse = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/profile');

        $checkResponse->assertStatus(401)
            ->assertJson([
                'success' => false,
                'error' => [
                    'code' => 'UNAUTHORIZED',
                ],
            ]);
    }

    public function test_user_can_view_profile(): void
    {
        $user = User::create([
            'name' => 'Profile User',
            'email' => 'profile@example.com',
            'password' => Hash::make('Secret123!'),
        ]);

        UserProfile::create([
            'user_id' => $user->id,
            'jlpt_target_level' => 'N3',
            'daily_goal_minutes' => 30,
            'learning_streak_days' => 7,
        ]);

        $token = $user->createToken('test_token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/profile');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'name' => 'Profile User',
                    'email' => 'profile@example.com',
                    'profile' => [
                        'jlpt_target_level' => 'N3',
                        'daily_goal_minutes' => 30,
                        'learning_streak_days' => 7,
                    ],
                ],
            ]);
    }

    public function test_user_can_update_profile_preferences(): void
    {
        $user = User::create([
            'name' => 'Update User',
            'email' => 'update@example.com',
            'password' => Hash::make('Secret123!'),
        ]);

        UserProfile::create([
            'user_id' => $user->id,
            'jlpt_target_level' => 'N5',
            'daily_goal_minutes' => 15,
        ]);

        $token = $user->createToken('test_token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson('/api/v1/profile', [
                'name' => 'Updated Name',
                'jlpt_target_level' => 'N4',
                'daily_goal_minutes' => 45,
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'name' => 'Updated Name',
                    'profile' => [
                        'jlpt_target_level' => 'N4',
                        'daily_goal_minutes' => 45,
                    ],
                ],
            ]);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Updated Name']);
        $this->assertDatabaseHas('user_profiles', [
            'user_id' => $user->id,
            'jlpt_target_level' => 'N4',
            'daily_goal_minutes' => 45,
        ]);
    }

    public function test_user_can_delete_account_and_purge_data(): void
    {
        $user = User::create([
            'name' => 'Delete User',
            'email' => 'delete@example.com',
            'password' => Hash::make('Secret123!'),
        ]);

        UserProfile::create([
            'user_id' => $user->id,
            'jlpt_target_level' => 'N5',
        ]);

        $vocab = Vocabulary::create([
            'word' => '犬',
            'reading' => 'いぬ',
            'meaning_en' => 'Dog',
            'meaning_my' => 'ခွေး',
            'part_of_speech' => 'noun',
            'jlpt_level' => 'N5',
            'category' => 'animals',
            'difficulty' => 1,
        ]);

        UserVocabularyProgress::create([
            'user_id' => $user->id,
            'vocabulary_id' => $vocab->id,
            'status' => 'learning',
        ]);

        Bookmark::create([
            'user_id' => $user->id,
            'bookmarkable_type' => Vocabulary::class,
            'bookmarkable_id' => $vocab->id,
        ]);

        $token = $user->createToken('test_token')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->deleteJson('/api/v1/profile');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'message' => 'Account deleted successfully.',
                ],
            ]);

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('user_profiles', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('user_vocabulary_progress', ['user_id' => $user->id]);
        $this->assertDatabaseMissing('bookmarks', ['user_id' => $user->id]);
    }

    public function test_unauthenticated_request_to_profile_returns_401(): void
    {
        $response = $this->getJson('/api/v1/profile');

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'error' => [
                    'code' => 'UNAUTHORIZED',
                ],
            ]);
    }
}

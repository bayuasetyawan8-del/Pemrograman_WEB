<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MediaApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_media_crud_endpoints_work(): void
    {
        $this->actingAsCreator();
        $payload = [
            'code' => 'VID100',
            'title' => 'Demo Media',
            'type' => 'video',
            'genre' => 'Fantasy',
            'category' => 'anime',
            'duration' => '24 menit',
            'resolution' => '1080p',
        ];

        $this->postJson('/api/creator/media', $payload)->assertCreated()->assertJsonPath('data.title', 'Demo Media');
        $media = Media::where('code', 'VID100')->firstOrFail();

        $this->getJson('/api/media')->assertOk()->assertJsonFragment(['title' => 'Demo Media']);
        $this->getJson('/api/media/'.$media->id)->assertOk()->assertJsonPath('data.code', 'VID100');
        $this->patchJson('/api/creator/media/'.$media->id, ['title' => 'Demo Media Updated'])->assertOk()->assertJsonPath('data.title', 'Demo Media Updated');
        $this->deleteJson('/api/creator/media/'.$media->id)->assertNoContent();
    }

    public function test_invalid_or_duplicate_media_title_returns_422(): void
    {
        $this->actingAsCreator();
        Media::create([
            'code' => 'VID101', 'title' => 'Already Exists', 'type' => 'video', 'genre' => 'Drama',
            'category' => 'drama', 'duration' => '40 menit',
        ]);

        $this->postJson('/api/creator/media', [
            'code' => 'VID102', 'title' => 'Already Exists', 'type' => 'video', 'genre' => 'Drama',
            'category' => 'drama', 'duration' => '40 menit',
        ])->assertUnprocessable()->assertJsonValidationErrors(['title']);

        $this->postJson('/api/creator/media', [
            'code' => 'VID103', 'title' => '', 'type' => 'video', 'genre' => 'Drama',
            'category' => 'drama', 'duration' => '40 menit',
        ])->assertUnprocessable()->assertJsonValidationErrors(['title']);
    }

    public function test_user_can_attach_and_detach_media_from_collection(): void
    {
        $user = User::create(['code' => 'USR100', 'name' => 'Test User', 'email' => 'test@example.test', 'password' => 'secret123']);
        $this->actingAs($user, 'api');
        $media = Media::create(['code' => 'VID104', 'title' => 'Collection Test', 'type' => 'video', 'genre' => 'Sci-Fi', 'category' => 'drama', 'duration' => '50 menit']);

        $this->postJson("/api/users/{$user->id}/collection/{$media->id}")->assertCreated();
        $this->postJson("/api/users/{$user->id}/collection/{$media->id}")->assertStatus(409);
        $this->getJson("/api/users/{$user->id}/collection")->assertOk()->assertJsonFragment(['title' => 'Collection Test']);
        $this->getJson("/api/media/{$media->id}")->assertOk()->assertJsonMissingPath('data.users');
        $this->deleteJson("/api/users/{$user->id}/collection/{$media->id}")->assertOk();
        $this->deleteJson("/api/users/{$user->id}/collection/{$media->id}")->assertNotFound();
    }

    public function test_guest_gets_401_and_user_gets_403(): void
    {
        $this->post('/api/creator/media')->assertUnauthorized();
        $this->postJson('/api/auth/register', ['name' => 'A', 'email' => 'a@x.test', 'password' => 'password123', 'role' => 'creator'])
            ->assertCreated()->assertJsonPath('data.role', 'user');
        $token = $this->postJson('/api/auth/login', ['email' => 'a@x.test', 'password' => 'password123'])->json('token');
        $this->withToken($token)->getJson('/api/creator/media')->assertForbidden();
        $this->withToken($token)->postJson('/api/auth/logout')->assertOk();
        auth()->forgetGuards();
        $this->withToken($token)->getJson('/api/auth/me')->assertUnauthorized();
    }

    private function actingAsCreator(): void
    {
        $user = User::create(['code' => 'CRT100', 'name' => 'C', 'email' => 'c@x.test', 'password' => 'password123']);
        $user->forceFill(['role' => 'creator'])->save();
        $this->actingAs($user, 'api');
    }
}

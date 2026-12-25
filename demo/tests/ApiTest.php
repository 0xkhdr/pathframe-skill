<?php

use Illuminate\Foundation\Testing\TestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

final class ApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);

        DB::purge('sqlite');
        Artisan::call('migrate:fresh', ['--force' => true]);
    }

    public function test_health_endpoint(): void
    {
        $this->getJson('/api/health')->assertOk()->assertExactJson(['status' => 'ok']);
    }

    public function test_tasks_can_be_listed_and_retrieved(): void
    {
        $this->getJson('/api/tasks')->assertOk()->assertJsonCount(2, 'data');
        $this->getJson('/api/tasks/1')->assertOk()->assertJsonPath('data.id', 1);
    }

    public function test_unknown_task_returns_json_even_without_an_accept_header(): void
    {
        $this->get('/api/tasks/999')->assertNotFound()->assertJsonPath('message', 'Task not found.');
    }

    public function test_guest_can_create_a_token_and_manage_only_their_posts(): void
    {
        $token = $this->createGuestToken();
        $otherToken = $this->createGuestToken();

        $this->postJson('/api/posts', [
            'title' => 'First post',
            'body' => 'Post body',
        ], ['X-Guest-Token' => $token])
            ->assertCreated()
            ->assertJsonPath('data.title', 'First post')
            ->assertJsonPath('data.body', 'Post body')
            ->assertJsonMissingPath('data.guest_id');

        $postId = 1;

        $this->getJson('/api/posts', ['X-Guest-Token' => $token])
            ->assertOk()
            ->assertJsonCount(1, 'data');

        $this->getJson("/api/posts/{$postId}", ['X-Guest-Token' => $token])
            ->assertOk()
            ->assertJsonPath('data.id', $postId);

        $this->patchJson("/api/posts/{$postId}", [
            'title' => 'Updated title',
        ], ['X-Guest-Token' => $token])
            ->assertOk()
            ->assertJsonPath('data.title', 'Updated title');

        $this->getJson('/api/posts', ['X-Guest-Token' => $otherToken])
            ->assertOk()
            ->assertJsonCount(0, 'data');

        $this->getJson("/api/posts/{$postId}", ['X-Guest-Token' => $otherToken])->assertNotFound();
        $this->patchJson("/api/posts/{$postId}", ['title' => 'Hijacked'], ['X-Guest-Token' => $otherToken])
            ->assertNotFound();
        $this->deleteJson("/api/posts/{$postId}", [], ['X-Guest-Token' => $otherToken])->assertNotFound();

        $this->deleteJson("/api/posts/{$postId}", [], ['X-Guest-Token' => $token])->assertNoContent();
        $this->getJson("/api/posts/{$postId}", ['X-Guest-Token' => $token])->assertNotFound();
    }

    public function test_guest_token_is_stored_as_a_hash_and_is_required_for_post_operations(): void
    {
        $response = $this->postJson('/api/guests')->assertCreated();
        $token = $response->json('data.token');

        $this->assertIsString($token);
        $this->assertNotSame('', $token);
        $this->assertDatabaseHas('guests', [
            'token_hash' => hash('sha256', $token),
        ]);
        $this->assertDatabaseMissing('guests', ['token_hash' => $token]);

        $this->getJson('/api/posts')->assertUnauthorized();
        $this->getJson('/api/posts', ['X-Guest-Token' => 'invalid'])->assertUnauthorized();
    }

    public function test_post_payloads_are_validated(): void
    {
        $token = $this->createGuestToken();

        $this->postJson('/api/posts', [
            'title' => '',
            'body' => ['not', 'a', 'string'],
        ], ['X-Guest-Token' => $token])->assertUnprocessable();

        $this->postJson('/api/posts', [
            'title' => 'Valid title',
            'body' => 'Valid body',
            'guest_id' => 999,
        ], ['X-Guest-Token' => $token])
            ->assertCreated()
            ->assertJsonMissingPath('data.guest_id');

        $this->putJson('/api/posts/1', [], ['X-Guest-Token' => $token])->assertUnprocessable();
    }

    private function createGuestToken(): string
    {
        return $this->postJson('/api/guests')
            ->assertCreated()
            ->json('data.token');
    }
}

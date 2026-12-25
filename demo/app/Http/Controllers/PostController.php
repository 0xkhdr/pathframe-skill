<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PostController
{
    public function index(Request $request): JsonResponse
    {
        $posts = $this->guest($request)->posts()->latest('id')->get();

        return response()->json([
            'data' => $posts->map(fn (Post $post): array => $this->postData($post))->values(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
        ]);

        $post = $this->guest($request)->posts()->create($validated);

        return response()->json(['data' => $this->postData($post)], 201);
    }

    public function show(Request $request, string $post): JsonResponse
    {
        return response()->json([
            'data' => $this->postData($this->findGuestPost($request, $post)),
        ]);
    }

    public function update(Request $request, string $post): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'body' => ['sometimes', 'required', 'string'],
        ]);

        if ($validated === []) {
            throw ValidationException::withMessages([
                'post' => ['At least one of title or body is required.'],
            ]);
        }

        $record = $this->findGuestPost($request, $post);
        $record->update($validated);

        return response()->json(['data' => $this->postData($record->refresh())]);
    }

    public function destroy(Request $request, string $post): JsonResponse
    {
        $this->findGuestPost($request, $post)->delete();

        return response()->json(null, 204);
    }

    private function findGuestPost(Request $request, string $post): Post
    {
        return $this->guest($request)->posts()->whereKey($post)->firstOrFail();
    }

    private function guest(Request $request): Guest
    {
        $token = $request->header('X-Guest-Token');

        if (! is_string($token) || $token === '') {
            abort(401, 'A valid X-Guest-Token header is required.');
        }

        $guest = Guest::where('token_hash', hash('sha256', $token))->first();

        if ($guest === null) {
            abort(401, 'A valid X-Guest-Token header is required.');
        }

        return $guest;
    }

    private function postData(Post $post): array
    {
        return $post->only(['id', 'title', 'body', 'created_at', 'updated_at']);
    }
}

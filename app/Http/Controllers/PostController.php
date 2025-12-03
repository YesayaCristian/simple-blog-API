<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Post::with(['user', 'category', 'comments.user']);
        
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        $posts = $query->latest()->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Posts retrieved successfully',
            'data' => PostResource::collection($posts),
            'pagination' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
                'from' => $posts->firstItem(),
                'to' => $posts->lastItem(),
            ]
        ]);
    }

    public function show($slug): JsonResponse
    {
        $post = Post::where('slug', $slug)
            ->with(['user', 'category', 'comments.user'])
            ->firstOrFail();

        return response()->json([
            'success' => true,
            'message' => 'Post retrieved successfully',
            'data' => new PostResource($post)
        ]);
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $validated = $request->validated();
        
        $post = Post::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'slug' => $validated['slug'],
            'content' => $validated['content'],
            'category_id' => $validated['category_id'],
            'published_at' => now(),
        ]);

        $post->load(['user', 'category']);

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully',
            'data' => new PostResource($post)
        ], 201);
    }

    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to update this post',
                'data' => null
            ], 403);
        }

        $validated = $request->validated();
        
        if (empty($validated['slug'])) {
            if (isset($validated['title'])) {
                $validated['slug'] = Str::slug($validated['title']);
            }
        }
        
        $post->update($validated);

        $post->load(['user', 'category']);

        return response()->json([
            'success' => true,
            'message' => 'Post updated successfully',
            'data' => new PostResource($post)
        ]);
    }

    public function destroy(Post $post): JsonResponse
    {
        if ($post->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to delete this post',
                'data' => null
            ], 403);
        }

        $post->delete();

        return response()->json([
            'success' => true,
            'message' => 'Post deleted successfully',
            'data' => null
        ]);
    }
}
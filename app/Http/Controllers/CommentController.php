<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function store(StoreCommentRequest $request, Post $post): JsonResponse
    {
        $comment = Comment::create([
            'post_id' => $post->id,
            'user_id' => Auth::id(),
            'body' => $request->body,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Comment added successfully',
            'data' => new CommentResource($comment->load('user'))
        ], 201);
    }

    public function destroy(Comment $comment): JsonResponse
    {
        $authId = Auth::id();

        if ($comment->user_id === $authId) {
            $comment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Comment deleted successfully.',
                'data'    => null,
            ]);
        }

        if ($comment->post->user_id === $authId) {
            $comment->delete();

            return response()->json([
                'success' => true,
                'message' => 'Comment deleted successfully.',
                'data'    => null,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'You are not authorized to delete this comment.',
            'data'    => null,
        ], 403);
    }
}
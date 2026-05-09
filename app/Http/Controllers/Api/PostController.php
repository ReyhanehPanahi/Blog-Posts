<?php

namespace App\Http\Controllers\Api;

use Throwable;
use App\Models\Post;
use Illuminate\Http\Request;
use App\Services\PostService;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\PostRequest;
use App\Services\PostSearchService;
use App\Http\Resources\PostResource;
use App\Http\Controllers\Controller;
use App\Http\Requests\PostSearchRequest;

class PostController extends Controller
{
    public function __construct(
        protected PostService $postService,
        protected PostSearchService $searchService
    ) {}

    public function index(): JsonResponse
    {
        $posts = $this->postService->list();

        return response()->json([
            'message' => 'Posts displayed successfully.',
            'data' => PostResource::collection($posts->items()),
            'pagination' => [
                'current_page' => $posts->currentPage(),
                'last_page' => $posts->lastPage(),
                'per_page' => $posts->perPage(),
                'total' => $posts->total(),
            ]
        ], 200);
    }

    public function store(PostRequest $request): JsonResponse
    {
        $post = $this->postService->create($request->validated());

        return response()->json([
            'message' => 'Post created successfully',
            'data' => new PostResource($post),
        ], 201);
    }

    public function show(Post $post): JsonResponse
    {
        return response()->json([
            'message' => 'Post displayed successfully.',
            'data' => new PostResource($post),
        ], 200);
    }

    public function update(PostRequest $request, Post $post): JsonResponse
    {
        $post = $this->postService->update($post, $request->validated());

        return response()->json([
            'message' => 'Post updated successfully',
            'data' => new PostResource($post),
        ], 200);
    }

    public function destroy(Post $post): JsonResponse
    {
        $this->postService->delete($post);

        return response()->json([
            'message' => 'Post deleted successfully',
            'data' => null,
        ], 200);
    }

    public function search(PostSearchRequest $request): JsonResponse
    {
        try {
            $result = $this->searchService->search(
                $request->get('q'),
                $request->get('category'),
                (int)$request->get('per_page', 10),
                (int)$request->get('page', 1)
            );

            return response()->json([
                'message' => 'Search completed successfully',
                'data' => $result['items'],
                'pagination' => $result['pagination'],
            ], 200);

        } catch (Throwable $e) {

            return response()->json([
                'message' => 'Search service unavailable',
                'error' => app()->isLocal()
                    ? $e->getMessage()
                    : 'Something went wrong',
            ], 503);
        }
    }
}

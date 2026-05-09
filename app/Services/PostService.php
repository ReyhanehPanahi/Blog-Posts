<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Pagination\LengthAwarePaginator;

class PostService
{

    public function list(int $perPage = 10): LengthAwarePaginator
    {
        return Post::query()
            ->latest()
            ->paginate($perPage);
    }


    public function create(array $data): Post
    {
        $data['category'] = strtolower(trim($data['category']));

        return Post::create($data);
    }


    public function update(Post $post, array $data): Post
    {
        if (isset($data['category'])) {
            $data['category'] = strtolower(trim($data['category']));
        }

        $post->update($data);

        return $post;
    }


    public function delete(Post $post): bool
    {
        return $post->delete();
    }
}

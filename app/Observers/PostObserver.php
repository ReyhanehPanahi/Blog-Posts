<?php

namespace App\Observers;

use App\Models\Post;
use App\Services\PostSearchService;

class PostObserver
{
    public function created(Post $post): void
    {
        $this->sync(function () use ($post) {
            app(PostSearchService::class)->index($post);
        });
    }

    public function updated(Post $post): void
    {
        $this->sync(function () use ($post) {
            app(PostSearchService::class)->update($post);
        });
    }

    public function deleted(Post $post): void
    {
        $this->sync(function () use ($post) {
            app(PostSearchService::class)->delete($post->id);
        });
    }

    protected function sync(callable $callback): void
    {
        try {
            $callback();

        } catch (\Throwable $e) {
            \Log::error('Elasticsearch sync failed', [
                'message' => $e->getMessage(),
            ]);

            if (app()->isLocal()) {
                throw $e;
            }
        }
    }
}

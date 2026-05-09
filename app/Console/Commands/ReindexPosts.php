<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\PostSearchService;
use App\Models\Post;

class ReindexPosts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:reindex-posts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reindex all posts into Elasticsearch';

    public function __construct(protected PostSearchService $searchService)
    {
        parent::__construct();
    }
    /**
     * Execute the console command.
     */
    public function handle() : void
    {
        $this->info('Starting reindex...');

        $this->searchService->deleteIndex();
        $this->searchService->createIndex();

        $count = 0;

        Post::chunk(100, function ($posts) use (&$count) {

            foreach ($posts as $post)
            {
                try {
                    $this->searchService->index($post);
                    $count++;

                } catch (\Throwable $e) {
                    $this->error(
                        "Error on post ID {$post->id}: {$e->getMessage()}"
                    );
                }
            }

            $this->info("Processed {$count} posts...");
        });

        $this->info("Reindex completed. Total: {$count}");
    }
}

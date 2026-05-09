<?php

namespace App\Services;

use App\Models\Post;
use Elastic\Elasticsearch\Client;


class PostSearchService
{
    protected string $index = 'posts';

    public function __construct(
        protected Client $client
    ) {}

    public function search(?string $query, ?string $category, int $perPage = 10, int $page = 1): array
    {
        $must = [];
        $filter = [];

        // full-text search
        if (!empty($query))
        {
            $must[] = [
                'multi_match' => [
                    'query'  => trim($query),
                    'fields' => ['title', 'body'],
                ]
            ];
        }

        // category filter
        if (!empty($category))
        {
            $filter[] = [
                'term' => [
                    'category.keyword' => strtolower(trim($category))
                ]
            ];
        }

        // final query
        $queryBody = empty($must) && empty($filter)
            ? [
                'match_all' => (object) []
            ]
            : [
                'bool' => [
                    'must'   => $must,
                    'filter' => $filter,
                ]
            ];

        $params = [
            'index' => $this->index,
            'from' => ($page - 1) * $perPage,
            'size' => $perPage,
            'body' => ['query' => $queryBody,]
        ];

        $results = $this->client->search($params);

        $hits = $results['hits']['hits'] ?? [];

        $total = $results['hits']['total']['value'] ?? 0;

        return [
            'items' => collect($hits)->map(function ($hit) {
                return [
                    'id' => $hit['_id'],
                    ...$hit['_source'],
                ];
            })->toArray(),
            'pagination' => [
                'current_page' => $page,
                'last_page' => (int) ceil($total / $perPage),
                'per_page' => $perPage,
                'total' => $total,
            ]
        ];
    }

    public function index(Post $post): void
    {
        $this->client->index([
            'index' => $this->index,
            'id' => $post->id,
            'body' => [
                'title'    => $post->title,
                'body'     => $post->body,
                'category' => strtolower($post->category),
            ]
        ]);
    }

    /**
     * Update indexed post
     */
    public function update(Post $post): void
    {
        $this->index($post);
    }

    /**
     * Delete indexed post
     */
    public function delete(int $id): void
    {
        try {
            $this->client->delete([
                'index' => $this->index,
                'id'    => $id,
            ]);

        } catch (\Throwable $e) {
            \Log::warning('Elasticsearch delete failed', [
                'post_id' => $id,
                'message' => $e->getMessage(),
            ]);

            if (app()->isLocal()) {
                throw $e;
            }
        }
    }

    public function createIndex(): void
    {
        if ($this->client->indices()->exists(['index' => $this->index])->asBool())
        {
            return;
        }

        $this->client->indices()->create([
            'index' => $this->index,
            'body' => [
                'mappings' => [
                    'properties' => [
                        'title' => ['type' => 'text',],
                        'body' => ['type' => 'text',],
                        'category' => [
                            'type' => 'text',
                            'fields' => [
                                'keyword' => [
                                    'type' => 'keyword'
                                ]
                            ]
                        ],
                    ]
                ]
            ]
        ]);
    }

    public function deleteIndex(): void
    {
        if ($this->client->indices()->exists(['index' => $this->index])->asBool())
        {
            $this->client->indices()->delete(['index' => $this->index]);
        }
    }
}

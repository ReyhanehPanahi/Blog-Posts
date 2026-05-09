<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $titles = [
            'Laravel Elasticsearch Tutorial',
            'Advanced Search Optimization',
            'Understanding Full Text Search',
            'Laravel Scout Integration',
            'Elasticsearch Performance Guide',
            'PHP Backend Development',
            'Modern Search Engines',
        ];

        $paragraphs = [
            'Elasticsearch is a distributed search engine built on Apache Lucene.',
            'Laravel Scout provides a simple driver based solution for adding full text search.',
            'Search relevance is one of the most important concepts in information retrieval.',
            'Full text indexing improves application search performance significantly.',
            'Modern applications require scalable and flexible search systems.',
        ];

        return [
            'title' => fake()->randomElement($titles),

            'category' => fake()->randomElement([
                'tech',
                'tech',
                'programming',
                'database',
            ]),

            'body' => implode(' ', fake()->randomElements($paragraphs, 3)),
        ];
    }
}

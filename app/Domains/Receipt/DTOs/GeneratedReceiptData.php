<?php

declare(strict_types=1);

namespace App\Domains\Receipt\DTOs;

final readonly class GeneratedReceiptData
{
    /**
     * @param  array<int, string>  $ingredients
     * @param  array<int, string>  $tags
     */
    public function __construct(
        public string $title,
        public string $description,
        public array $ingredients,
        public string $instructions,
        public array $tags,
        public int $prepTime,
        public int $cookTime,
        public int $servings,
        public bool $isPublished,
        public ?string $image = null,
    ) {
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public static function fromArray(array $payload): self
    {
        return new self(
            title: (string) ($payload['title'] ?? ''),
            description: (string) ($payload['description'] ?? ''),
            ingredients: array_values(array_map('strval', $payload['ingredients'] ?? [])),
            instructions: (string) ($payload['instructions'] ?? ''),
            tags: array_values(array_map('strval', $payload['tags'] ?? [])),
            prepTime: max(0, (int) ($payload['prep_time'] ?? 0)),
            cookTime: max(0, (int) ($payload['cook_time'] ?? 0)),
            servings: max(1, (int) ($payload['servings'] ?? 1)),
            isPublished: (bool) ($payload['is_published'] ?? false),
            image: isset($payload['image']) ? (string) $payload['image'] : null,
        );
    }

    /**
     * @return array{
     *     title: string,
     *     description: string,
     *     ingredients: array<int, string>,
     *     instructions: string,
     *     tags: array<int, string>,
     *     prep_time: int,
     *     cook_time: int,
     *     servings: int,
     *     is_published: bool,
     *     image?: string
     * }
     */
    public function toArray(): array
    {
        $payload = [
            'title' => $this->title,
            'description' => $this->description,
            'ingredients' => $this->ingredients,
            'instructions' => $this->instructions,
            'tags' => $this->tags,
            'prep_time' => $this->prepTime,
            'cook_time' => $this->cookTime,
            'servings' => $this->servings,
            'is_published' => $this->isPublished,
        ];

        if ($this->image !== null) {
            $payload['image'] = $this->image;
        }

        return $payload;
    }
}

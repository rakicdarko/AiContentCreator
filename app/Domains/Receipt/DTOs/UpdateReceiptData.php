<?php

namespace App\Domains\Receipt\DTOs;

final readonly class UpdateReceiptData
{
    /**
     * @param  array<int, string>|null  $ingredients
     * @param  array<int, string>|null  $tags
     */
    public function __construct(
        public ?string $title,
        public ?string $description,
        public ?array $ingredients,
        public ?array $tags,
        public ?string $instructions,
        public ?int $prepTime,
        public ?int $cookTime,
        public ?int $servings,
        public ?bool $isPublished
    ) {
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    public static function fromArray(array $validated): self
    {
        return new self(
            title: $validated['title'] ?? null,
            description: $validated['description'] ?? null,
            ingredients: $validated['ingredients'] ?? null,
            tags: $validated['tags'] ?? null,
            instructions: $validated['instructions'] ?? null,
            prepTime: $validated['prep_time'] ?? null,
            cookTime: $validated['cook_time'] ?? null,
            servings: $validated['servings'] ?? null,
            isPublished: $validated['is_published'] ?? null,
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toUpdateArray(): array
    {
        return array_filter([
            'title' => $this->title,
            'description' => $this->description,
            'ingredients' => $this->ingredients,
            'tags' => $this->tags,
            'instructions' => $this->instructions,
            'prep_time' => $this->prepTime,
            'cook_time' => $this->cookTime,
            'servings' => $this->servings,
            'is_published' => $this->isPublished,
        ], fn ($value) => $value !== null);
    }
}

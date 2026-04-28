<?php

declare(strict_types=1);

namespace App\Domains\Receipt\Services;

use App\Ai\Agents\ReceiptGeneratorAgent;
use App\Domains\Receipt\DTOs\GeneratedReceiptData;
use Illuminate\Support\Str;
use Laravel\Ai\Exceptions\FailoverableException;
use Laravel\Ai\Image;

readonly class ReceiptGenerationService
{
    /**
     * @throws FailoverableException
     */
    public function generate(string $foodType, bool $withImage = false): GeneratedReceiptData
    {
        $prompt = <<<PROMPT
Generate a complete recipe receipt payload for this food type: {$foodType}

Requirements:
- Keep title concise and appetizing.
- Description should be 1-2 sentences.
- Ingredients should be practical and specific.
- Instructions should be step-by-step and easy to follow.
- Include 3-6 relevant tags.
- prep_time, cook_time, and servings must be realistic integers.
- is_published must be false.
PROMPT;

        $response = ReceiptGeneratorAgent::make()->prompt($prompt, provider: 'openai');
        $payload = GeneratedReceiptData::fromArray($response->toArray());

        if (! $withImage) {
            return $payload;
        }

        $imagePrompt = sprintf(
            'A professional food photo of %s, natural lighting, high detail, top-down composition',
            Str::lower($payload->title)
        );

        $imagePath = Image::of($imagePrompt)
            ->square()
            ->generate('openai')
            ->storePublicly('receipts/generated', 'public');

        return new GeneratedReceiptData(
            title: $payload->title,
            description: $payload->description,
            ingredients: $payload->ingredients,
            instructions: $payload->instructions,
            tags: $payload->tags,
            prepTime: $payload->prepTime,
            cookTime: $payload->cookTime,
            servings: $payload->servings,
            isPublished: $payload->isPublished,
            image: is_string($imagePath) ? $imagePath : null,
        );
    }
}

<?php

declare(strict_types=1);

namespace Tests\Unit\Receipt;

use App\Ai\Agents\ReceiptGeneratorAgent;
use App\Domains\Receipt\Actions\GenerateReceiptAction;
use Laravel\Ai\Image;
use Tests\TestCase;

class GenerateReceiptActionTest extends TestCase
{
    public function test_it_generates_receipt_payload_without_image(): void
    {
        ReceiptGeneratorAgent::fake([
            [
                'title' => 'Spicy Lentil Soup',
                'description' => 'A hearty lentil soup with warming spices.',
                'ingredients' => ['lentils', 'onion', 'garlic', 'vegetable stock'],
                'instructions' => 'Saute aromatics, simmer lentils, and serve warm.',
                'tags' => ['soup', 'lentils', 'dinner'],
                'prep_time' => 10,
                'cook_time' => 35,
                'servings' => 4,
                'is_published' => false,
            ],
        ]);

        Image::fake()->preventStrayImages();

        $action = $this->app->make(GenerateReceiptAction::class);
        $result = $action->execute('lentil soup');

        $this->assertSame('Spicy Lentil Soup', $result->title);
        $this->assertSame('A hearty lentil soup with warming spices.', $result->description);
        $this->assertSame(['lentils', 'onion', 'garlic', 'vegetable stock'], $result->ingredients);
        $this->assertSame(['soup', 'lentils', 'dinner'], $result->tags);
        $this->assertSame(10, $result->prepTime);
        $this->assertSame(35, $result->cookTime);
        $this->assertSame(4, $result->servings);
        $this->assertFalse($result->isPublished);
        $this->assertNull($result->image);

        Image::assertNothingGenerated();
    }

    public function test_it_generates_receipt_payload_with_image(): void
    {
        ReceiptGeneratorAgent::fake([
            [
                'title' => 'Lemon Herb Chicken',
                'description' => 'Juicy chicken roasted with fresh herbs and citrus.',
                'ingredients' => ['chicken thighs', 'lemon', 'rosemary', 'olive oil'],
                'instructions' => 'Season, roast until golden, then rest before serving.',
                'tags' => ['chicken', 'roast', 'dinner'],
                'prep_time' => 15,
                'cook_time' => 40,
                'servings' => 4,
                'is_published' => false,
            ],
        ]);

        Image::fake(['fake-base64-image']);

        $action = $this->app->make(GenerateReceiptAction::class);
        $result = $action->execute('roasted chicken', true);
        $payload = $result->toArray();

        $this->assertArrayHasKey('title', $payload);
        $this->assertArrayHasKey('description', $payload);
        $this->assertArrayHasKey('ingredients', $payload);
        $this->assertArrayHasKey('instructions', $payload);
        $this->assertArrayHasKey('tags', $payload);
        $this->assertArrayHasKey('prep_time', $payload);
        $this->assertArrayHasKey('cook_time', $payload);
        $this->assertArrayHasKey('servings', $payload);
        $this->assertArrayHasKey('is_published', $payload);
        $this->assertArrayHasKey('image', $payload);
        $this->assertIsString($payload['image']);
        $this->assertNotSame('', $payload['image']);

        Image::assertGenerated(fn () => true);
    }
}

<?php

namespace Tests\Feature\Receipt;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_receipt_from_api(): void
    {
        $payload = [
            'title' => 'New receipt',
            'description' => 'Created through API',
            'ingredients' => ['water', 'salt'],
            'tags' => ['quick', 'starter'],
            'instructions' => 'Mix and serve.',
            'prep_time' => 3,
            'cook_time' => 0,
            'servings' => 2,
            'is_published' => true,
        ];

        $response = $this->postJson('/api/receipts', $payload);

        $response
            ->assertCreated()
            ->assertJsonPath('data.title', 'New receipt')
            ->assertJsonPath('data.tags.0', 'quick');

        $this->assertDatabaseHas('receipts', [
            'title' => 'New receipt',
            'is_published' => true,
        ]);
    }

    public function test_it_validates_create_receipt_payload(): void
    {
        $response = $this->postJson('/api/receipts', [
            'instructions' => 'Missing title should fail.',
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title']);
    }
}

<?php

namespace Tests\Feature\Receipt;

use App\Ai\Agents\ReceiptMetadataAgent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenerateReceiptMetadataTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_generates_receipt_metadata_with_ai_sdk(): void
    {
        ReceiptMetadataAgent::fake([
            [
                'description' => 'A quick pasta receipt for weeknight dinners.',
                'tags' => ['pasta', 'quick', 'dinner'],
            ],
        ]);

        $response = $this->postJson('/api/receipts/ai/metadata', [
            'title' => 'Quick Pasta',
            'instructions' => 'Boil pasta, mix with sauce, and serve.',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.description', 'A quick pasta receipt for weeknight dinners.')
            ->assertJsonPath('data.tags.0', 'pasta')
            ->assertJsonPath('data.tags.1', 'quick')
            ->assertJsonPath('data.tags.2', 'dinner');
    }
}

<?php

namespace Tests\Feature\Receipt;

use App\Domains\Receipt\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_updates_receipt_from_api(): void
    {
        $receipt = Receipt::query()->create([
            'title' => 'Original title',
            'slug' => 'original-title',
            'description' => 'Original description',
            'ingredients' => ['a'],
            'tags' => ['original'],
            'instructions' => 'Original instructions',
            'prep_time' => 1,
            'cook_time' => 2,
            'servings' => 1,
            'is_published' => false,
        ]);

        $response = $this->putJson('/api/receipts/'.$receipt->id, [
            'title' => 'Updated title',
            'tags' => ['updated', 'fast'],
            'is_published' => true,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('data.id', $receipt->id)
            ->assertJsonPath('data.title', 'Updated title')
            ->assertJsonPath('data.tags.0', 'updated')
            ->assertJsonPath('data.is_published', true);

        $this->assertDatabaseHas('receipts', [
            'id' => $receipt->id,
            'title' => 'Updated title',
            'is_published' => true,
        ]);
    }

    public function test_it_returns_not_found_when_updating_unknown_receipt(): void
    {
        $response = $this->putJson('/api/receipts/999999', [
            'title' => 'Will fail',
        ]);

        $response->assertNotFound();
    }
}

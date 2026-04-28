<?php

namespace Tests\Feature\Receipt;

use App\Domains\Receipt\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_deletes_receipt_from_api(): void
    {
        $receipt = Receipt::query()->create([
            'title' => 'To delete',
            'slug' => 'to-delete',
            'description' => null,
            'ingredients' => ['x'],
            'tags' => ['delete'],
            'instructions' => 'Delete me',
            'prep_time' => 1,
            'cook_time' => 1,
            'servings' => 1,
            'is_published' => false,
        ]);

        $response = $this->deleteJson('/api/receipts/'.$receipt->id);

        $response->assertNoContent();
        $this->assertDatabaseMissing('receipts', ['id' => $receipt->id]);
    }

    public function test_it_returns_not_found_when_deleting_unknown_receipt(): void
    {
        $response = $this->deleteJson('/api/receipts/999999');

        $response->assertNotFound();
    }
}

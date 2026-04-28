<?php

namespace Tests\Unit\Receipt;

use App\Domains\Receipt\Actions\DeleteReceiptAction;
use App\Domains\Receipt\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeleteReceiptActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_deletes_receipt_by_id(): void
    {
        $receipt = Receipt::query()->create([
            'title' => 'Delete me',
            'slug' => 'delete-me',
            'description' => null,
            'ingredients' => ['x'],
            'tags' => ['x'],
            'instructions' => 'x',
            'prep_time' => 1,
            'cook_time' => 1,
            'servings' => 1,
            'is_published' => false,
        ]);

        $action = $this->app->make(DeleteReceiptAction::class);
        $deleted = $action->execute($receipt->id);

        $this->assertTrue($deleted);
        $this->assertDatabaseMissing('receipts', ['id' => $receipt->id]);
    }
}

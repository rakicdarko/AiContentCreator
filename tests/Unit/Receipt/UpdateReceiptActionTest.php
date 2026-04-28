<?php

namespace Tests\Unit\Receipt;

use App\Domains\Receipt\Actions\UpdateReceiptAction;
use App\Domains\Receipt\DTOs\UpdateReceiptData;
use App\Domains\Receipt\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UpdateReceiptActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_updates_receipt_by_id(): void
    {
        $receipt = Receipt::query()->create([
            'title' => 'Before update',
            'slug' => 'before-update',
            'description' => null,
            'ingredients' => ['old'],
            'tags' => ['old'],
            'instructions' => 'Old instructions',
            'prep_time' => 1,
            'cook_time' => 1,
            'servings' => 1,
            'is_published' => false,
        ]);

        $action = $this->app->make(UpdateReceiptAction::class);
        $updated = $action->execute($receipt->id, new UpdateReceiptData(
            title: 'After update',
            description: 'Updated description',
            ingredients: ['new'],
            tags: ['new', 'fast'],
            instructions: null,
            prepTime: null,
            cookTime: null,
            servings: null,
            isPublished: true,
        ));

        $this->assertNotNull($updated);
        $this->assertSame('After update', $updated->title);
        $this->assertSame(['new', 'fast'], $updated->tags);
        $this->assertTrue($updated->is_published);
    }
}

<?php

namespace Tests\Unit\Receipt;

use App\Domains\Receipt\Actions\GetReceiptAction;
use App\Domains\Receipt\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GetReceiptActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_finds_receipt_by_id(): void
    {
        $receipt = Receipt::query()->create([
            'title' => 'Morning smoothie',
            'slug' => 'morning-smoothie',
            'description' => 'Healthy receipt',
            'ingredients' => ['banana', 'milk'],
            'tags' => ['healthy', 'breakfast'],
            'instructions' => 'Blend all ingredients.',
            'prep_time' => 3,
            'cook_time' => 0,
            'servings' => 1,
            'is_published' => false,
        ]);

        $action = $this->app->make(GetReceiptAction::class);
        $found = $action->execute($receipt->id);

        $this->assertNotNull($found);
        $this->assertSame($receipt->id, $found->id);
        $this->assertSame(['healthy', 'breakfast'], $found->tags);
    }
}

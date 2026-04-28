<?php

namespace Tests\Unit;

use App\Domains\Receipt\Actions\GetReceiptAction;
use App\Domains\Receipt\Actions\GetAllReceiptAction;
use App\Domains\Receipt\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GetReceiptActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_gets_all_receipts(): void
    {
        Receipt::query()->create([
            'title' => 'Receipt one',
            'slug' => 'receipt-one',
            'description' => null,
            'ingredients' => ['x'],
            'tags' => ['one'],
            'instructions' => 'Step one.',
            'prep_time' => 1,
            'cook_time' => 1,
            'servings' => 1,
            'is_published' => true,
        ]);

        Receipt::query()->create([
            'title' => 'Receipt two',
            'slug' => 'receipt-two',
            'description' => null,
            'ingredients' => ['y'],
            'tags' => ['two'],
            'instructions' => 'Step two.',
            'prep_time' => 1,
            'cook_time' => 1,
            'servings' => 1,
            'is_published' => true,
        ]);

        $action = $this->app->make(GetAllReceiptAction::class);
        $all = $action->execute();

        $this->assertCount(2, $all->items());
        $this->assertSame(20, $all->perPage());
        $this->assertSame(2, $all->total());
    }

    public function test_it_gets_all_receipts_with_custom_limit(): void
    {
        for ($i = 1; $i <= 3; $i++) {
            Receipt::query()->create([
                'title' => 'Receipt '.$i,
                'slug' => 'receipt-limit-'.$i,
                'description' => null,
                'ingredients' => ['x'],
                'tags' => ['y'],
                'instructions' => 'Step',
                'prep_time' => 1,
                'cook_time' => 1,
                'servings' => 1,
                'is_published' => true,
            ]);
        }

        $action = $this->app->make(GetAllReceiptAction::class);
        $all = $action->execute(2);

        $this->assertCount(2, $all->items());
        $this->assertSame(2, $all->perPage());
        $this->assertSame(3, $all->total());
    }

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

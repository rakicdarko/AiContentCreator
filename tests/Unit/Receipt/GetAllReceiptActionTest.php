<?php

namespace Tests\Unit\Receipt;

use App\Domains\Receipt\Actions\GetAllReceiptAction;
use App\Domains\Receipt\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GetAllReceiptActionTest extends TestCase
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
}

<?php

namespace Tests\Feature\Receipt;

use App\Domains\Receipt\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListReceiptsTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_all_receipts_from_api(): void
    {
        Receipt::query()->create([
            'title' => 'First receipt',
            'slug' => 'first-receipt',
            'description' => 'First',
            'ingredients' => ['a'],
            'tags' => ['tag-a'],
            'instructions' => 'Do first.',
            'prep_time' => 1,
            'cook_time' => 1,
            'servings' => 1,
            'is_published' => true,
        ]);

        Receipt::query()->create([
            'title' => 'Second receipt',
            'slug' => 'second-receipt',
            'description' => 'Second',
            'ingredients' => ['b'],
            'tags' => ['tag-b'],
            'instructions' => 'Do second.',
            'prep_time' => 2,
            'cook_time' => 2,
            'servings' => 2,
            'is_published' => false,
        ]);

        $response = $this->getJson('/api/receipts');

        $response
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('pagination.per_page', 20)
            ->assertJsonPath('pagination.total', 2)
            ->assertJsonPath('pagination.current_page', 1);
    }

    public function test_it_applies_limit_and_page_for_receipt_list(): void
    {
        for ($i = 1; $i <= 25; $i++) {
            Receipt::query()->create([
                'title' => 'Receipt '.$i,
                'slug' => 'receipt-'.$i,
                'description' => null,
                'ingredients' => ['item-'.$i],
                'tags' => ['tag-'.$i],
                'instructions' => 'Steps '.$i,
                'prep_time' => 1,
                'cook_time' => 1,
                'servings' => 1,
                'is_published' => false,
            ]);
        }

        $response = $this->getJson('/api/receipts?limit=10&page=2');

        $response
            ->assertOk()
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('pagination.per_page', 10)
            ->assertJsonPath('pagination.current_page', 2)
            ->assertJsonPath('pagination.total', 25)
            ->assertJsonPath('pagination.last_page', 3);
    }
}

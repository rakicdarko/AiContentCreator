<?php

namespace Tests\Feature\Receipt;

use App\Domains\Receipt\Models\Receipt;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShowReceiptTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_receipt_by_id_from_api(): void
    {
        $receipt = Receipt::query()->create([
            'title' => 'How to make pasta',
            'slug' => 'how-to-make-pasta',
            'description' => 'Simple recipe style receipt',
            'ingredients' => ['pasta', 'salt', 'water'],
            'tags' => ['pasta', 'quick'],
            'instructions' => 'Boil water, add pasta, cook and serve.',
            'prep_time' => 5,
            'cook_time' => 10,
            'servings' => 2,
            'is_published' => true,
        ]);

        $response = $this->getJson('/api/receipts/'.$receipt->id);

        $response
            ->assertOk()
            ->assertJsonPath('data.id', $receipt->id)
            ->assertJsonPath('data.slug', $receipt->slug)
            ->assertJsonPath('data.title', $receipt->title)
            ->assertJsonPath('data.tags.0', 'pasta');
    }
}

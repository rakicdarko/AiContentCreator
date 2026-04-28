<?php

namespace Tests\Unit\Receipt;

use App\Domains\Receipt\Actions\CreateReceiptAction;
use App\Domains\Receipt\DTOs\CreateReceiptData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateReceiptActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_receipt_with_generated_slug(): void
    {
        $action = $this->app->make(CreateReceiptAction::class);

        $receipt = $action->execute(new CreateReceiptData(
            title: 'Unit Test Receipt',
            description: 'Created in unit test',
            ingredients: ['one', 'two'],
            tags: ['unit', 'test'],
            instructions: 'Do test steps.',
            prepTime: 2,
            cookTime: 4,
            servings: 3,
            isPublished: false,
        ));

        $this->assertSame('Unit Test Receipt', $receipt->title);
        $this->assertNotEmpty($receipt->slug);
        $this->assertStringStartsWith('unit-test-receipt-', $receipt->slug);
    }
}

<?php

namespace Tests\Unit\Receipt;

use App\Ai\Agents\ReceiptMetadataAgent;
use App\Domains\Receipt\Actions\GenerateReceiptMetadataAction;
use Tests\TestCase;

class GenerateReceiptMetadataActionTest extends TestCase
{
    public function test_it_generates_metadata_using_ai_agent(): void
    {
        ReceiptMetadataAgent::fake([
            [
                'description' => 'Fresh smoothie receipt with simple ingredients.',
                'tags' => ['smoothie', 'healthy', 'breakfast'],
            ],
        ]);

        $action = $this->app->make(GenerateReceiptMetadataAction::class);
        $result = $action->execute(
            title: 'Morning Smoothie',
            instructions: 'Blend banana, milk, and oats until smooth.'
        );

        $this->assertSame('Fresh smoothie receipt with simple ingredients.', $result['description']);
        $this->assertSame(['smoothie', 'healthy', 'breakfast'], $result['tags']);
    }
}

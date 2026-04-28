<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;
use Stringable;

class ReceiptGeneratorAgent implements Agent, HasStructuredOutput
{
    use Promptable;

    /**
     * Get the instructions that the agent should follow.
     */
    public function instructions(): Stringable|string
    {
        return 'You are a culinary assistant that creates complete, practical recipe receipts. '
            .'Always return valid structured output only. '
            .'Use concise, realistic values and keep instructions easy to follow.';
    }

    /**
     * Get the agent's structured output schema definition.
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'title' => $schema->string()->required(),
            'description' => $schema->string()->required(),
            'ingredients' => $schema->array(
                fn ($item) => $item->string()
            )->required(),
            'instructions' => $schema->string()->required(),
            'tags' => $schema->array(
                fn ($item) => $item->string()
            )->required(),
            'prep_time' => $schema->integer()->required(),
            'cook_time' => $schema->integer()->required(),
            'servings' => $schema->integer()->required(),
            'is_published' => $schema->boolean()->required(),
        ];
    }
}

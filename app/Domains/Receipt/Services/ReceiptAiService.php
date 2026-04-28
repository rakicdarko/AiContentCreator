<?php

namespace App\Domains\Receipt\Services;

use App\Ai\Agents\ReceiptMetadataAgent;

readonly class ReceiptAiService
{
    /**
     * Generate AI-driven description and tags for a receipt draft.
     *
     * @return array{description: string, tags: array<int, string>}
     */
    public function generateMetadata(string $title, string $instructions): array
    {
        $prompt = <<<PROMPT
Generate metadata for this receipt draft:
- title: {$title}
- instructions: {$instructions}

Return a concise description and practical tags.
PROMPT;

        $response = ReceiptMetadataAgent::make()->prompt($prompt, provider: 'openai');
        $payload = $response->toArray();

        return [
            'description' => (string) ($payload['description'] ?? ''),
            'tags' => array_values(array_map('strval', $payload['tags'] ?? [])),
        ];
    }
}

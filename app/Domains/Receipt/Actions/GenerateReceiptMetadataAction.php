<?php

namespace App\Domains\Receipt\Actions;

use App\Domains\Receipt\Services\ReceiptAiService;

readonly class GenerateReceiptMetadataAction
{
    public function __construct(
        private ReceiptAiService $receiptAiService
    ) {
    }

    /**
     * @return array{description: string, tags: array<int, string>}
     */
    public function execute(string $title, string $instructions): array
    {
        return $this->receiptAiService->generateMetadata($title, $instructions);
    }
}

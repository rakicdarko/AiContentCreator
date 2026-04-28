<?php

declare(strict_types=1);

namespace App\Domains\Receipt\Actions;

use App\Domains\Receipt\DTOs\GeneratedReceiptData;
use App\Domains\Receipt\Services\ReceiptGenerationService;

readonly class GenerateReceiptAction
{
    public function __construct(
        private ReceiptGenerationService $receiptGenerationService
    ) {
    }

    public function execute(string $foodType, bool $withImage = false): GeneratedReceiptData
    {
        return $this->receiptGenerationService->generate($foodType, $withImage);
    }
}

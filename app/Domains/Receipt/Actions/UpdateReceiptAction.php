<?php

namespace App\Domains\Receipt\Actions;

use App\Domains\Receipt\DTOs\UpdateReceiptData;
use App\Domains\Receipt\Models\Receipt;
use App\Domains\Receipt\Repositories\ReceiptRepository;

readonly class UpdateReceiptAction
{
    public function __construct(
        private ReceiptRepository $receiptRepository
    ) {
    }

    public function execute(int $id, UpdateReceiptData $data): ?Receipt
    {
        return $this->receiptRepository->updateById($id, $data);
    }
}

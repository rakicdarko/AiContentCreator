<?php

namespace App\Domains\Receipt\Actions;

use App\Domains\Receipt\Models\Receipt;
use App\Domains\Receipt\Repositories\ReceiptRepository;

readonly class GetReceiptAction
{
    public function __construct(
        private ReceiptRepository $receiptRepository
    ) {
    }

    public function execute(int $id): ?Receipt
    {
        return $this->receiptRepository->findById($id);
    }
}

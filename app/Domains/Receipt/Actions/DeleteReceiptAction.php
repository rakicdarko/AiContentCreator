<?php

namespace App\Domains\Receipt\Actions;

use App\Domains\Receipt\Repositories\ReceiptRepository;

readonly class DeleteReceiptAction
{
    public function __construct(
        private ReceiptRepository $receiptRepository
    ) {
    }

    public function execute(int $id): bool
    {
        return $this->receiptRepository->deleteById($id);
    }
}

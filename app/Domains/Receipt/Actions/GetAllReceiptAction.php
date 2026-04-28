<?php

namespace App\Domains\Receipt\Actions;

use App\Domains\Receipt\Repositories\ReceiptRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

readonly class GetAllReceiptAction
{
    public function __construct(
        private ReceiptRepository $receiptRepository
    ) {
    }

    public function execute(int $limit = 20): LengthAwarePaginator
    {
        return $this->receiptRepository->getAll($limit);
    }
}

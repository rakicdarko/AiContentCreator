<?php

namespace App\Domains\Receipt\Actions;

use App\Domains\Receipt\DTOs\CreateReceiptData;
use App\Domains\Receipt\Models\Receipt;
use App\Domains\Receipt\Repositories\ReceiptRepository;
use Illuminate\Support\Str;

readonly class CreateReceiptAction
{
    public function __construct(
        private ReceiptRepository $receiptRepository
    ) {
    }

    public function execute(CreateReceiptData $data): Receipt
    {
        $slug = Str::slug($data->title).'-'.Str::lower(Str::random(6));

        return $this->receiptRepository->create($data, $slug);
    }
}

<?php

namespace App\Domains\Receipt\Repositories;

use App\Domains\Receipt\DTOs\CreateReceiptData;
use App\Domains\Receipt\DTOs\UpdateReceiptData;
use App\Domains\Receipt\Models\Receipt;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ReceiptRepository
{
    public function create(CreateReceiptData $data, string $slug): Receipt;

    public function getAll(int $limit = 20): LengthAwarePaginator;

    public function findById(int $id): ?Receipt;

    public function updateById(int $id, UpdateReceiptData $data): ?Receipt;

    public function deleteById(int $id): bool;
}

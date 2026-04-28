<?php

namespace App\Domains\Receipt\Repositories;

use App\Domains\Receipt\DTOs\CreateReceiptData;
use App\Domains\Receipt\DTOs\UpdateReceiptData;
use App\Domains\Receipt\Models\Receipt;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

readonly class EloquentReceiptRepository implements ReceiptRepository
{
    public function create(CreateReceiptData $data, string $slug): Receipt
    {
        return Receipt::query()->create([
            'title' => $data->title,
            'slug' => $slug,
            'description' => $data->description,
            'ingredients' => $data->ingredients,
            'tags' => $data->tags,
            'instructions' => $data->instructions,
            'prep_time' => $data->prepTime,
            'cook_time' => $data->cookTime,
            'servings' => $data->servings,
            'is_published' => $data->isPublished,
        ]);
    }

    public function getAll(int $limit = 20): LengthAwarePaginator
    {
        return Receipt::query()->latest()->paginate($limit);
    }

    public function findById(int $id): ?Receipt
    {
        return Receipt::query()->find($id);
    }

    public function updateById(int $id, UpdateReceiptData $data): ?Receipt
    {
        $receipt = $this->findById($id);

        if ($receipt === null) {
            return null;
        }

        $receipt->fill($data->toUpdateArray());
        $receipt->save();

        return $receipt->refresh();
    }

    public function deleteById(int $id): bool
    {
        $receipt = $this->findById($id);

        if ($receipt === null) {
            return false;
        }

        return (bool) $receipt->delete();
    }
}

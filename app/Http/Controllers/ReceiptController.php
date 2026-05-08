<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Domains\Receipt\Actions\CreateReceiptAction;
use App\Domains\Receipt\Actions\DeleteReceiptAction;
use App\Domains\Receipt\Actions\GetAllReceiptAction;
use App\Domains\Receipt\Actions\GetReceiptAction;
use App\Domains\Receipt\Actions\UpdateReceiptAction;
use App\Domains\Receipt\DTOs\CreateReceiptData;
use App\Domains\Receipt\DTOs\UpdateReceiptData;
use App\Http\Requests\IndexReceiptRequest;
use App\Http\Requests\StoreReceiptRequest;
use App\Http\Requests\UpdateReceiptRequest;
use App\Http\Resources\ReceiptResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;

class ReceiptController extends Controller
{
    public function store(StoreReceiptRequest $request, CreateReceiptAction $action): JsonResponse
    {
        $receipt = $action->execute(
            CreateReceiptData::fromArray($request->validated())
        );

        return (new ReceiptResource($receipt))
            ->response()
            ->setStatusCode(201);
    }

    public function index(IndexReceiptRequest $request, GetAllReceiptAction $action): AnonymousResourceCollection
    {
        $validated = $request->validated();

        $receipts = $action->execute($validated['limit']);

        return ReceiptResource::collection($receipts);
    }

    public function show(int $id, GetReceiptAction $action): ReceiptResource|JsonResponse
    {
        $receipt = $action->execute($id);

        if ($receipt === null) {
            return response()->json([
                'message' => 'Receipt not found.',
            ], 404);
        }

        return new ReceiptResource($receipt);
    }

    public function update(
        int $id,
        UpdateReceiptRequest $request,
        UpdateReceiptAction $action
    ): ReceiptResource|JsonResponse
    {
        $receipt = $action->execute(
            $id,
            UpdateReceiptData::fromArray($request->validated())
        );

        if (!$receipt) {
            return response()->json([
                'message' => 'Receipt not found.',
            ], 404);
        }

        return new ReceiptResource($receipt);
    }

    public function destroy(int $id, DeleteReceiptAction $action): JsonResponse
    {
        if (! $action->execute($id)) {
            return response()->json([
                'message' => 'Receipt not found.',
            ], 404);
        }

        return response()->json([], 204);
    }
}

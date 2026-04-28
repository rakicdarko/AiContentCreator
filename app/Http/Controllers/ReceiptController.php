<?php

namespace App\Http\Controllers;

use App\Domains\Receipt\Actions\CreateReceiptAction;
use App\Domains\Receipt\Actions\DeleteReceiptAction;
use App\Domains\Receipt\Actions\GenerateReceiptMetadataAction;
use App\Domains\Receipt\Actions\GetAllReceiptAction;
use App\Domains\Receipt\Actions\GetReceiptAction;
use App\Domains\Receipt\Actions\UpdateReceiptAction;
use App\Domains\Receipt\DTOs\CreateReceiptData;
use App\Domains\Receipt\DTOs\UpdateReceiptData;
use App\Http\Requests\StoreReceiptRequest;
use App\Http\Requests\UpdateReceiptRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReceiptController extends Controller
{
    public function store(StoreReceiptRequest $request, CreateReceiptAction $action): JsonResponse
    {
        $receipt = $action->execute(
            CreateReceiptData::fromArray($request->validated())
        );

        return response()->json([
            'data' => $receipt,
        ], 201);
    }

    public function generateMetadata(Request $request, GenerateReceiptMetadataAction $action): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'instructions' => ['required', 'string'],
        ]);

        return response()->json([
            'data' => $action->execute(
                title: $validated['title'],
                instructions: $validated['instructions'],
            ),
        ]);
    }

    public function index(Request $request, GetAllReceiptAction $action): JsonResponse
    {
        $validated = $request->validate([
            'limit' => ['nullable', 'integer', 'min:1'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $limit = $validated['limit'] ?? 20;
        $receipts = $action->execute($limit);

        return response()->json([
            'data' => $receipts->items(),
            'pagination' => [
                'current_page' => $receipts->currentPage(),
                'per_page' => $receipts->perPage(),
                'total' => $receipts->total(),
                'last_page' => $receipts->lastPage(),
            ],
        ]);
    }

    public function show(int $id, GetReceiptAction $action): JsonResponse
    {
        $receipt = $action->execute($id);

        if ($receipt === null) {
            return response()->json([
                'message' => 'Receipt not found.',
            ], 404);
        }

        return response()->json([
            'data' => $receipt,
        ]);
    }

    public function update(int $id, UpdateReceiptRequest $request, UpdateReceiptAction $action): JsonResponse
    {
        $receipt = $action->execute(
            $id,
            UpdateReceiptData::fromArray($request->validated())
        );

        if ($receipt === null) {
            return response()->json([
                'message' => 'Receipt not found.',
            ], 404);
        }

        return response()->json([
            'data' => $receipt,
        ]);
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

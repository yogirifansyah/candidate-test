<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\LayupService;
use App\Http\Requests\StoreLayupRequest;
use App\Http\Requests\UpdateLayupRequest;
use Illuminate\Http\JsonResponse;

class LayupController extends Controller
{
    public function __construct(protected LayupService $layupService) {}

    public function index(int $supplierId): JsonResponse
    {
        $layups = $this->layupService->getAllBySupplier($supplierId);
        return response()->json([
            'message' => 'Layups retrieved successfully',
            'data' => $layups
        ]);
    }

    public function store(StoreLayupRequest $request, int $supplierId): JsonResponse
    {
        $layup = $this->layupService->create($supplierId, $request->validated());
        return response()->json([
            'message' => 'Layup created successfully',
            'data' => $layup
        ], 201);
    }

    public function show(int $supplierId, int $id): JsonResponse
    {
        $layup = $this->layupService->findById($id);
        return response()->json([
            'message' => 'Layup retrieved successfully',
            'data' => $layup
        ]);
    }

    public function update(UpdateLayupRequest $request, int $supplierId, int $id): JsonResponse
    {
        $layup = $this->layupService->update($id, $request->validated());
        return response()->json([
            'message' => 'Layup updated successfully',
            'data' => $layup
        ]);
    }

    public function destroy(int $supplierId, int $id): JsonResponse
    {
        $this->layupService->delete($id);
        return response()->json([
            'message' => 'Layup deleted successfully'
        ]);
    }
}
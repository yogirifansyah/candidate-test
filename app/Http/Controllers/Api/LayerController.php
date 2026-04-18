<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\LayerService;
use App\Http\Requests\StoreLayerRequest;
use App\Http\Requests\UpdateLayerRequest;
use Illuminate\Http\JsonResponse;

class LayerController extends Controller
{
    public function __construct(protected LayerService $layerService) {}

    public function index(int $supplierId, int $layupId): JsonResponse
    {
        $layers = $this->layerService->getAllByLayup($layupId);
        return response()->json([
            'message' => 'Layers retrieved successfully',
            'data' => $layers
        ]);
    }

    public function store(StoreLayerRequest $request, int $supplierId, int $layupId): JsonResponse
    {
        $layer = $this->layerService->create($layupId, $request->validated());
        return response()->json([
            'message' => 'Layer created successfully',
            'data' => $layer
        ], 201);
    }

    public function show(int $supplierId, int $layupId, int $id): JsonResponse
    {
        $layer = $this->layerService->findById($id);
        return response()->json([
            'message' => 'Layer retrieved successfully',
            'data' => $layer
        ]);
    }

    public function update(UpdateLayerRequest $request, int $supplierId, int $layupId, int $id): JsonResponse
    {
        $layer = $this->layerService->update($id, $request->validated());
        return response()->json([
            'message' => 'Layer updated successfully',
            'data' => $layer
        ]);
    }

    public function destroy(int $supplierId, int $layupId, int $id): JsonResponse
    {
        $this->layerService->delete($id);
        return response()->json([
            'message' => 'Layer deleted successfully'
        ]);
    }
}
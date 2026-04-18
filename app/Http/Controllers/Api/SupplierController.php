<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\SupplierService;
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use Illuminate\Http\JsonResponse;

class SupplierController extends Controller
{
    public function __construct(protected SupplierService $supplierService) {}

    public function index(): JsonResponse
    {
        $suppliers = $this->supplierService->getAll();
        return response()->json([
            'message' => 'Suppliers retrieved successfully',
            'data' => $suppliers
        ]);
    }

    public function store(StoreSupplierRequest $request): JsonResponse
    {
        $supplier = $this->supplierService->create($request->validated());
        return response()->json([
            'message' => 'Supplier created successfully',
            'data' => $supplier
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $supplier = $this->supplierService->findById($id);
        return response()->json([
            'message' => 'Supplier retrieved successfully',
            'data' => $supplier
        ]);
    }

    public function update(UpdateSupplierRequest $request, int $id): JsonResponse
    {
        $supplier = $this->supplierService->update($id, $request->validated());
        return response()->json([
            'message' => 'Supplier updated successfully',
            'data' => $supplier
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->supplierService->delete($id);
        return response()->json([
            'message' => 'Supplier deleted successfully'
        ]);
    }
}
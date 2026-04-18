<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ImportExportController extends Controller
{
    // EXPORT: Export supplier beserta semua layups dan layers
    public function export(int $supplierId): JsonResponse
    {
        $supplier = Supplier::with('layups.layers')->findOrFail($supplierId);

        return response()->json([
            'message' => 'Export successful',
            'data' => $supplier
        ]);
    }

    // IMPORT: Import layups dan layers ke dalam supplier
    public function import(Request $request, int $supplierId): JsonResponse
    {
        $request->validate([
            'layups'                    => 'required|array',
            'layups.*.name'             => 'required|string',
            'layups.*.description'      => 'nullable|string',
            'layups.*.layers'           => 'nullable|array',
            'layups.*.layers.*.layer_order' => 'required|integer',
            'layups.*.layers.*.thickness'   => 'required|numeric',
            'layups.*.layers.*.width'       => 'required|numeric',
            'layups.*.layers.*.angle'       => 'required|numeric',
        ]);

        $supplier = Supplier::findOrFail($supplierId);
        $imported = [];
        $conflicts = [];

        foreach ($request->layups as $layupData) {
            // Cek apakah layup dengan nama sama sudah ada
            $existingLayup = $supplier->layups()->where('name', $layupData['name'])->first();

            if (!$existingLayup) {
                // Buat layup baru
                $layup = $supplier->layups()->create([
                    'name'        => $layupData['name'],
                    'description' => $layupData['description'] ?? null,
                ]);
            } else {
                $layup = $existingLayup;
            }

            // Proses layers
            $layersData = $layupData['layers'] ?? [];
            foreach ($layersData as $layerData) {
                $existingLayer = $layup->layers()
                    ->where('layer_order', $layerData['layer_order'])
                    ->first();

                if (!$existingLayer) {
                    // Buat layer baru
                    $layup->layers()->create($layerData);
                } else {
                    // Cek apakah ada perbedaan field
                    $isDifferent = $existingLayer->thickness != $layerData['thickness']
                        || $existingLayer->width != $layerData['width']
                        || $existingLayer->angle != $layerData['angle'];

                    if ($isDifferent) {
                        // Catat sebagai conflict
                        $conflicts[] = [
                            'layup_name'  => $layup->name,
                            'layer_order' => $layerData['layer_order'],
                            'existing'    => [
                                'thickness' => $existingLayer->thickness,
                                'width'     => $existingLayer->width,
                                'angle'     => $existingLayer->angle,
                            ],
                            'incoming'    => [
                                'thickness' => $layerData['thickness'],
                                'width'     => $layerData['width'],
                                'angle'     => $layerData['angle'],
                            ],
                        ];
                    }
                    // Default strategy: Skip conflict (keep existing)
                }
            }

            $imported[] = $layup->load('layers');
        }

        return response()->json([
            'message'   => count($conflicts) > 0
                ? 'Import completed with conflicts'
                : 'Import successful',
            'imported'  => $imported,
            'conflicts' => $conflicts,
        ]);
    }

    // RESOLVE CONFLICT: Overwrite layer yang conflict
    public function resolveConflict(Request $request, int $supplierId): JsonResponse
    {
        $request->validate([
            'layup_name'              => 'required|string',
            'layer_order'             => 'required|integer',
            'resolution'              => 'required|in:overwrite,skip',
            'incoming'                => 'required_if:resolution,overwrite|array',
            'incoming.thickness'      => 'required_if:resolution,overwrite|numeric',
            'incoming.width'          => 'required_if:resolution,overwrite|numeric',
            'incoming.angle'          => 'required_if:resolution,overwrite|numeric',
        ]);

        $supplier = Supplier::findOrFail($supplierId);
        $layup = $supplier->layups()->where('name', $request->layup_name)->firstOrFail();
        $layer = $layup->layers()->where('layer_order', $request->layer_order)->firstOrFail();

        if ($request->resolution === 'overwrite') {
            $layer->update($request->incoming);
            return response()->json([
                'message' => 'Layer updated successfully',
                'data'    => $layer->fresh()
            ]);
        }

        return response()->json([
            'message' => 'Conflict skipped, existing data kept',
            'data'    => $layer
        ]);
    }
}
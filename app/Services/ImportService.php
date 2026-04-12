<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class ImportService
{
    public function import($supplier, $data, $mode)
    {
        if (!isset($data['layups'])) {
            throw new \Exception('Invalid JSON format');
        }

        $conflicts = [];

        DB::beginTransaction();

        try {
            foreach ($data['layups'] as $layupData) {

                $layup = $supplier->layups()
                    ->where('name', $layupData['name'])
                    ->first();

                if ($layup) {
                    if ($mode === 'duplicate') {
                        $layup = $supplier->layups()->create([
                            'name' => $layupData['name'] . ' (imported)',
                        ]);
                    }
                } else {
                    $layup = $supplier->layups()->create([
                        'name' => $layupData['name'],
                    ]);
                }

                foreach ($layupData['layers'] as $layerData) {

                    $existingLayer = $layup->layers()
                        ->where('layer_order', $layerData['layer_order'])
                        ->first();

                    if (!$existingLayer) {
                        $layup->layers()->create($layerData);
                    } else {

                        $isConflict =
                            $existingLayer->thickness != $layerData['thickness'] ||
                            $existingLayer->width != $layerData['width'] ||
                            $existingLayer->angle != $layerData['angle'];

                        if ($isConflict) {

                            if ($mode === 'overwrite') {
                                $existingLayer->update($layerData);
                            } elseif ($mode === 'reject') {
                                DB::rollBack();
                                throw new \Exception('Conflict detected. Import aborted.');
                            } else {
                                $conflicts[] = [
                                    'layup' => $layup->name,
                                    'layer_order' => $layerData['layer_order'],
                                    'existing' => $existingLayer->toArray(),
                                    'incoming' => $layerData,
                                ];
                            }
                        }
                    }
                }
            }

            DB::commit();

            return $conflicts;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
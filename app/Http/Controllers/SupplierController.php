<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Services\ImportService;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('layups')->latest()->get();
        return view('suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Supplier::create($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier created successfully');
    }

    public function show(string $id)
    {
        $supplier = Supplier::with('layups.layers')->findOrFail($id);
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $supplier->update($validated);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully');
    }

    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier deleted successfully');
    }

    public function export(Supplier $supplier)
    {
        $supplier->load('layups.layers');

        $filename = "supplier-{$supplier->id}.csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($supplier) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'Supplier',
                'Layup',
                'Layer Order',
                'Thickness',
                'Width',
                'Angle'
            ]);

            foreach ($supplier->layups as $layup) {
                foreach ($layup->layers as $layer) {
                    fputcsv($file, [
                        $supplier->name,
                        $layup->name,
                        $layer->layer_order,
                        $layer->thickness,
                        $layer->width,
                        $layer->angle,
                    ]);
                }
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function import(Request $request, Supplier $supplier, ImportService $service)
    {
        $request->validate([
            'file' => 'required|file|mimes:json',
            'mode' => 'required|in:skip,overwrite,duplicate,reject',
        ]);

        try {
            $data = json_decode(file_get_contents($request->file('file')), true);

            $conflicts = $service->import($supplier, $data, $request->mode);

            if ($request->mode === 'skip' && count($conflicts) > 0) {
                return back()->with('conflicts', $conflicts);
            }

            return back()->with('success', 'Import success');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function importCsv(Request $request, Supplier $supplier)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt',
        ]);

        $file = fopen($request->file('file'), 'r');

        // skip header
        fgetcsv($file);

        while (($row = fgetcsv($file)) !== false) {

            [$supplierName, $layupName, $layerOrder, $thickness, $width, $angle] = $row;

            // ambil / buat layup
            $layup = $supplier->layups()->firstOrCreate([
                'name' => $layupName,
            ]);

            // cek layer
            $existingLayer = $layup->layers()
                ->where('layer_order', $layerOrder)
                ->first();

            if (!$existingLayer) {
                $layup->layers()->create([
                    'layer_order' => $layerOrder,
                    'thickness'   => $thickness,
                    'width'       => $width,
                    'angle'       => $angle,
                ]);
            }
        }

        fclose($file);

        return back()->with('success', 'CSV imported successfully!');
    }

    public function exportAll()
    {
        $suppliers = \App\Models\Supplier::with('layups.layers')->get();

        $filename = "suppliers.csv";

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($supplier) {
        $file = fopen('php://output', 'w');

        // header
        fputcsv($file, ['Supplier', 'Layup', 'Layer Order', 'Thickness', 'Width', 'Angle']);

        // grouping format
        fputcsv($file, ["Supplier: " . $supplier->name]);

        foreach ($supplier->layups as $layup) {

            fputcsv($file, ["", "Layup: " . $layup->name]);

            foreach ($layup->layers as $layer) {
                fputcsv($file, [
                    "",
                    "",
                    $layer->layer_order,
                    $layer->thickness,
                    $layer->width,
                    $layer->angle,
                ]);
            }
        }

        fclose($file);
    };

        return response()->stream($callback, 200, $headers);
    }
}
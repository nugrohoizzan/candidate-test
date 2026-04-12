<?php

namespace App\Http\Controllers;

use App\Models\Layup;
use App\Models\Supplier;
use Illuminate\Http\Request;

class LayupController extends Controller
{
    public function index(Supplier $supplier)
    {
        $layups = $supplier->layups()->with('layers')->latest()->get();

        return view('layups.index', compact('supplier', 'layups'));
    }

    public function create(Supplier $supplier)
    {
        return view('layups.create', compact('supplier'));
    }

    public function store(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $supplier->layups()->create($validated);

        return redirect()
            ->route('suppliers.layups.index', $supplier)
            ->with('success', 'Layup created successfully');
    }

    public function show(Supplier $supplier, Layup $layup)
    {
        if ($layup->supplier_id !== $supplier->id) {
            abort(404);
        }

        return view('layups.show', compact('supplier', 'layup'));
    }

    public function edit(Supplier $supplier, Layup $layup)
    {
        if ($layup->supplier_id !== $supplier->id) {
            abort(404);
        }

        return view('layups.edit', compact('supplier', 'layup'));
    }

    public function update(Request $request, Supplier $supplier, Layup $layup)
    {
        if ($layup->supplier_id !== $supplier->id) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $layup->update($validated);

        return redirect()
            ->route('suppliers.layups.index', $supplier)
            ->with('success', 'Layup updated successfully');
    }

    public function destroy(Supplier $supplier, Layup $layup)
    {
        if ($layup->supplier_id !== $supplier->id) {
            abort(404);
        }

        $layup->delete();

        return redirect()
            ->route('suppliers.layups.index', $supplier)
            ->with('success', 'Layup deleted successfully');
    }
}
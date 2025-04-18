<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use App\Http\Resources\SaleResource;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::orderBy('country')->orderByDesc('quantity')->get();
        return SaleResource::collection($sales);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'manufacturer' => 'required|string|max:255',
            'country' => 'required|string|max:255',
            'introduced' => 'required|integer|min:1900|max:' . date('Y'),
            'quantity' => 'required|integer|min:0',
        ]);

        $sale = Sale::create($validated);
        return new SaleResource($sale);
    }

    public function show(Sale $sale)
    {
        return new SaleResource($sale);
    }

    public function update(Request $request, Sale $sale)
    {
        $validated = $request->validate([
            'manufacturer' => 'sometimes|string|max:255',
            'country' => 'sometimes|string|max:255',
            'introduced' => 'sometimes|integer|min:1900|max:' . date('Y'),
            'quantity' => 'sometimes|integer|min:0',
        ]);

        $sale->update($validated);
        return new SaleResource($sale);
    }

    public function destroy(Sale $sale)
    {
        $sale->delete();
        return response()->json(null, 204);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\CatalogTaxRegime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class CatalogTaxRegimeController extends Controller
{
    public function index()
    {
        try {
            $data = CatalogTaxRegime::orderBy('code')->get();
            return response()->json([
                'success' => true,
                'message' => 'Regímenes fiscales obtenidos',
                'data' => $data
            ]);
        } catch (\Throwable $th) {
            Log::error('Error en index: ' . $th->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al obtener datos'], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'code' => 'required|string|max:5|unique:catalog_tax_regimes,code',
                'description' => 'required|string|max:255'
            ]);

            $item = CatalogTaxRegime::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Régimen fiscal creado',
                'data' => $item
            ]);
        } catch (\Throwable $th) {
            Log::error('Error en store: ' . $th->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al guardar', 'error' => $th->getMessage()], 500);
        }
    }

    public function update(Request $request, CatalogTaxRegime $catalog_tax_regime)
    {
        try {
            $validated = $request->validate([
                'code' => [
                    'required',
                    'string',
                    'max:5',
                    Rule::unique('catalog_tax_regimes', 'code')->ignore($catalog_tax_regime->id)
                ],
                'description' => 'required|string|max:255'
            ]);

            $catalog_tax_regime->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Régimen fiscal actualizado',
                'data' => $catalog_tax_regime
            ]);
        } catch (\Throwable $th) {
            Log::error('Error en update: ' . $th->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al actualizar', 'error' => $th->getMessage()], 500);
        }
    }

    public function destroy(CatalogTaxRegime $catalog_tax_regime)
    {
        try {
            $catalog_tax_regime->delete();

            return response()->json([
                'success' => true,
                'message' => 'Régimen fiscal eliminado'
            ]);
        } catch (\Throwable $th) {
            Log::error('Error en destroy: ' . $th->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al eliminar'], 500);
        }
    }

    public function show(CatalogTaxRegime $catalog_tax_regime)
    {
        return response()->json(['data' => $catalog_tax_regime]);
    }
}

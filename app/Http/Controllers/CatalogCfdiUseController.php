<?php

namespace App\Http\Controllers;

use App\Models\CatalogCfdiUse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CatalogCfdiUseController extends Controller
{
    public function index()
    {
        try {
            Log::info('CatalogCfdiUseController@index');
            $data = CatalogCfdiUse::orderBy('code')->get();

            return response()->json([
                'success' => true,
                'message' => 'CFDI uses retrieved successfully.',
                'data' => $data
            ]);
        } catch (\Throwable $th) {
            Log::error('Error in index: ' . $th->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve CFDI uses.',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            Log::info('CatalogCfdiUseController@store');
            $validated = $request->validate([
                'code' => 'required|string|max:5|unique:catalog_cfdi_uses,code',
                'description' => 'required|string|max:255',
            ]);

            $cfdiUse = CatalogCfdiUse::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'CFDI use created successfully.',
                'data' => $cfdiUse
            ]);
        } catch (\Throwable $th) {
            Log::error('Error in store: ' . $th->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to create CFDI use.',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function show(CatalogCfdiUse $catalogCfdiUse)
    {
        try {
            Log::info('CatalogCfdiUseController@show');

            return response()->json([
                'success' => true,
                'message' => 'CFDI use retrieved successfully.',
                'data' => $catalogCfdiUse
            ]);
        } catch (\Throwable $th) {
            Log::error('Error in show: ' . $th->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve CFDI use.',
                'error' => $th->getMessage()
            ], 500);
        }
    }

   public function update(Request $request, CatalogCfdiUse $catalogCfdiUse)
    {
        try {
            Log::info('Updating uso CFDI', [
                'id' => $catalogCfdiUse->id,
                'input' => $request->all()
            ]);
            $validated = $request->validate([
                'code' => 'required|string|max:5|unique:catalog_cfdi_uses,code,' . $catalogCfdiUse->id,
                'description' => 'required|string|max:255',
            ]);

            $catalogCfdiUse->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'CFDI use updated successfully.',
                'data' => $catalogCfdiUse
            ]);
        } catch (\Throwable $th) {
            Log::error('Error in update: ' . $th->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to update CFDI use.',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function destroy(CatalogCfdiUse $catalogCfdiUse)
    {
        try {
            Log::info('CatalogCfdiUseController@destroy');
            $catalogCfdiUse->delete();

            return response()->json([
                'success' => true,
                'message' => 'CFDI use deleted successfully.'
            ]);
        } catch (\Throwable $th) {
            Log::error('Error in destroy: ' . $th->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete CFDI use.',
                'error' => $th->getMessage()
            ], 500);
        }
    }
}

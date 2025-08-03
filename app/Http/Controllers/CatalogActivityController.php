<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CatalogActivity;
use App\Models\Client;
use Illuminate\Support\Facades\Log;

class CatalogActivityController extends Controller
{
    public function index()
    {
        try {
            $activities = CatalogActivity::all();

            return response()->json([
                'success' => true,
                'message' => 'Actividades obtenidas correctamente',
                'data' => $activities
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener las actividades',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $activity = CatalogActivity::create($request->only(['name', 'description']));
            return response()->json([
                'success' => true,
                'message' => 'Actividad creada correctamente',
                'data' => $activity
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear la actividad',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function show(CatalogActivity $catalogActivity)
    {
        return response()->json([
            'success' => true,
            'data' => $catalogActivity
        ]);
    }

    public function update(Request $request, CatalogActivity $catalogActivity)
    {
        try {
            $catalogActivity->update($request->only(['code', 'name']));
            return response()->json([
                'success' => true,
                'message' => 'Actividad actualizada correctamente',
                'data' => $catalogActivity
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar la actividad',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function destroy(CatalogActivity $catalogActivity)
    {
        try {
            
            if ($catalogActivity->clients()->exists()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar: la actividad está asociada a uno o más clientes.'
                ], 409);
            }

            $catalogActivity->delete();

            return response()->json([
                'success' => true,
                'message' => 'Actividad eliminada correctamente'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar la actividad',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    // No necesarias en APIs:
    public function create() {}
    public function edit(CatalogActivity $catalogActivity) {}
}

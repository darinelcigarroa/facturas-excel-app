<?php

namespace App\Http\Controllers;

use App\Models\CatalogPaymentForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class CatalogPaymentFormController extends Controller
{
    public function index()
    {
        try {
            $data = CatalogPaymentForm::orderBy('code')->get();
            return response()->json([
                'success' => true,
                'message' => 'Formas de pago obtenidas',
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
                'code' => 'required|string|max:5|unique:catalog_payment_forms,code',
                'description' => 'required|string|max:255'
            ]);

            $item = CatalogPaymentForm::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Forma de pago creada',
                'data' => $item
            ]);
        } catch (\Throwable $th) {
            Log::error('Error en store: ' . $th->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al guardar', 'error' => $th->getMessage()], 500);
        }
    }

    public function update(Request $request, CatalogPaymentForm $catalog_payment_form)
    {
        try {
            $validated = $request->validate([
                'code' => [
                    'required',
                    'string',
                    'max:5',
                    Rule::unique('catalog_payment_forms', 'code')->ignore($catalog_payment_form->id)
                ],
                'description' => 'required|string|max:255'
            ]);

            $catalog_payment_form->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Forma de pago actualizada',
                'data' => $catalog_payment_form
            ]);
        } catch (\Throwable $th) {
            Log::error('Error en update: ' . $th->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al actualizar', 'error' => $th->getMessage()], 500);
        }
    }

    public function destroy(CatalogPaymentForm $catalog_payment_form)
    {
        try {
            $catalog_payment_form->delete();

            return response()->json([
                'success' => true,
                'message' => 'Forma de pago eliminada'
            ]);
        } catch (\Throwable $th) {
            Log::error('Error en destroy: ' . $th->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al eliminar'], 500);
        }
    }

    public function show(CatalogPaymentForm $catalog_payment_form)
    {
        return response()->json(['data' => $catalog_payment_form]);
    }
}

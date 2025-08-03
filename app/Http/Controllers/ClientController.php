<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClientController extends Controller
{
    public function index()
    {
        try {
            Log::info('index');
            $clients = Client::all();
            return response()->json([
                'success' => true,
                'message' => 'Clientes obtenidos correctamente',
                'data' => $clients
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener los clientes',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            Log::info('store');
            $client = Client::create($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Cliente creado exitosamente',
                'data' => $client
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar el cliente',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function show(Client $client)
    {
        return response()->json([
            'success' => true,
            'data' => $client
        ]);
    }

    public function edit(Client $client)
    {
        return response()->json([
            'success' => true,
            'data' => $client
        ]);
    }

    public function update(Request $request, Client $client)
    {
        try {
            $client->update($request->all());
            return response()->json([
                'success' => true,
                'message' => 'Cliente actualizado correctamente',
                'data' => $client
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el cliente',
                'error' => $th->getMessage()
            ], 500);
        }
    }

    public function destroy(Client $client)
    {
        try {
            $client->delete();
            return response()->json([
                'success' => true,
                'message' => 'Cliente eliminado correctamente'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar el cliente',
                'error' => $th->getMessage()
            ], 500);
        }
    }
}

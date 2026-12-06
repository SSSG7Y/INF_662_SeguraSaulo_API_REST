<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTransactionRequest;
use App\Http\Resources\TransactionResource;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $transactions = $request->user()
            ->transactions()
            ->latest('date')
            ->latest('id')
            ->get();

        return TransactionResource::collection($transactions);
    }

    public function store(StoreTransactionRequest $request)
    {
        $transaction = $request->user()->transactions()->create($request->validated());
        return (new TransactionResource($transaction))->response()->setStatusCode(201);
    }

    public function show(Request $request, string $id)
    {
        $transaction = $request->user()->transactions()->find($id);

        if (! $transaction) {
            return response()->json(['message' => 'Transacción no encontrada'], 404);
        }

        return new TransactionResource($transaction);
    }

    public function update(StoreTransactionRequest $request, string $id)
    {
        $transaction = $request->user()->transactions()->find($id);

        if (! $transaction) {
            return response()->json(['message' => 'Transacción no encontrada'], 404);
        }

        $transaction->update($request->validated());
        return new TransactionResource($transaction);
    }

    public function destroy(Request $request, string $id)
    {
        $transaction = $request->user()->transactions()->find($id);

        if (! $transaction) {
            return response()->json(['message' => 'Transacción no encontrada'], 404);
        }

        $transaction->delete();
        return response()->json(null, 204);
    }

    public function summary(Request $request)
    {
        $transactions = $request->user()->transactions;
        $ingresos = $transactions->where('type', 'ingreso')->sum('amount');
        $egresos = $transactions->where('type', 'egreso')->sum('amount');

        return response()->json([
            'ingresos' => $ingresos,
            'egresos' => $egresos,
            'balance' => $ingresos - $egresos,
        ], 200);
    }
}
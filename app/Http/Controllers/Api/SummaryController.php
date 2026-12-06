<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $ingresos = $user->transactions()->where('type', 'ingreso')->sum('amount');
        $egresos = $user->transactions()->where('type', 'egreso')->sum('amount');

        return response()->json([
            'total_ingresos' => $ingresos,
            'total_egresos' => $egresos,
            'balance' => $ingresos - $egresos
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        if (! auth()->user()->is_admin) {
            abort(403, 'Apenas administradores podem acessar esta página.');
        }

        $totalProdutos = Product::count();
        $totalVendas = Sale::count();
        $totalUsuarios = User::where('is_admin', false)->count();
        $totalArrecadado = Sale::sum('total_price');

        return view('dashboard.admin', [
            'totalProdutos' => $totalProdutos,
            'totalVendas' => $totalVendas,
            'totalUsuarios' => $totalUsuarios,
            'totalArrecadado' => $totalArrecadado,
        ]);
    }
}
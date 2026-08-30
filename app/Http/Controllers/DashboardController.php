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

        $meses = collect(range(11, 0))->map(fn ($i) => now()->subMonths($i));
        $labelsGrafico = $meses->map(fn ($mes) => $mes->format('m/Y'));

        $dadosProdutos = $meses->map(function ($mes) {
            return Product::whereYear('created_at', $mes->year)
                ->whereMonth('created_at', $mes->month)
                ->count();
        });

        $dadosVendas = $meses->map(function ($mes) {
            return Sale::where('seller_id', auth()->id())
                ->whereYear('created_at', $mes->year)
                ->whereMonth('created_at', $mes->month)
                ->count();
        });

        return view('dashboard', [
            'totalProdutos' => $totalProdutos,
            'totalVendas' => $totalVendas,
            'totalUsuarios' => $totalUsuarios,
            'totalArrecadado' => $totalArrecadado,
            'labelsGrafico' => $labelsGrafico,
            'dadosProdutos' => $dadosProdutos,
            'dadosVendas' => $dadosVendas,
        ]);
    }
}
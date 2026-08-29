<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $dataInicial = $request->query('data_inicial');
        $dataFinal = $request->query('data_final');

        $query = is_current_user_admin()
            ? Sale::query()
            : Sale::where('seller_id', auth()->id());

        $sales = $query
            ->when($search, function ($q) use ($search) {
                $q->whereHas('product', function ($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%");
                });
            })
            ->when($dataInicial, fn ($q) => $q->whereDate('created_at', '>=', $dataInicial))
            ->when($dataFinal, fn ($q) => $q->whereDate('created_at', '<=', $dataFinal))
            ->latest()
            ->paginate(5);

        return view('vendas.index', ['sales' => $sales]);
    }

    public function export(Request $request)
    {
        $search = $request->query('search');
        $dataInicial = $request->query('data_inicial');
        $dataFinal = $request->query('data_final');

        $query = is_current_user_admin()
            ? Sale::query()
            : Sale::where('seller_id', auth()->id());

        $sales = $query
            ->when($search, function ($q) use ($search) {
                $q->whereHas('product', function ($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%");
                });
            })
            ->when($dataInicial, fn ($q) => $q->whereDate('created_at', '>=', $dataInicial))
            ->when($dataFinal, fn ($q) => $q->whereDate('created_at', '<=', $dataFinal))
            ->latest()
            ->get();

        $pdf = Pdf::loadView('vendas.relatorio', ['sales' => $sales]);

        return $pdf->download('relatorio-vendas.pdf');
    }
    public function grafico()
    {
        $meses = collect(range(11, 0))->map(fn ($i) => now()->subMonths($i));

        $labelsGrafico = $meses->map(fn ($mes) => $mes->format('m/Y'));

        $dadosGrafico = $meses->map(function ($mes) {
            return Sale::where('seller_id', auth()->id())
                ->whereYear('created_at', $mes->year)
                ->whereMonth('created_at', $mes->month)
                ->count();
        });

        return view('vendas.grafico', [
            'labelsGrafico' => $labelsGrafico,
            'dadosGrafico' => $dadosGrafico,
        ]);
    }
}
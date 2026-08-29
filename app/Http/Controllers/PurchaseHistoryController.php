<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PurchaseHistoryController extends Controller
{
    public function index(Request $request)
    {
        $purchases = $this->query($request)->paginate(10);

        return view('purchases.index', ['purchases' => $purchases]);
    }

    public function export(Request $request)
    {
        $purchases = $this->query($request)->get();

        $pdf = Pdf::loadView('purchases.relatorio', ['purchases' => $purchases]);

        return $pdf->download('minhas-compras.pdf');
    }

    private function query(Request $request)
    {
        $search = $request->query('search');
        $dataInicial = $request->query('data_inicial');
        $dataFinal = $request->query('data_final');

        return Sale::where('buyer_id', auth()->id())
            ->when($search, function ($query) use ($search) {
                $query->whereHas('product', function ($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%");
                });
            })
            ->when($dataInicial, fn ($q) => $q->whereDate('created_at', '>=', $dataInicial))
            ->when($dataFinal, fn ($q) => $q->whereDate('created_at', '<=', $dataFinal))
            ->latest();
    }
}
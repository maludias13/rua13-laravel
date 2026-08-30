<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Compras</title>
    @vite(['resources/css/minhas-compras.css', 'resources/js/app.js'])</head>

</head>
<body>
    <div class="container">
    <x-admin-sidebar />
    <div class="vendas-container">
        <div class="titulo-vendas">
            <h1>Minhas Compras</h1>
        </div>
        <form method="GET" action="{{ route('purchases.index') }}" class="botoes-inputv">
            <input type="date" name="data_inicial" value="{{ request('data_inicial') }}">
            <input type="date" name="data_final" value="{{ request('data_final') }}">
            <a  href="{{ route('purchases.export', request()->query()) }}">Gerar PDF</a>
        </form>
        <div class="tabela-v">
            <table class="tabela-vendas">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Data da compra</th>
                        <th>Valor</th>
                        <th>Ações</th>
                    </tr> 
                </thead>
                <tbody>
                @forelse ($purchases as $purchase)
                    <tr>
                        <td class="nomevenda">
                            @if ($purchase->product)
                                <img src="{{ asset('media/' . $purchase->product->photo) }}" alt="{{ $purchase->product->name }}" width="40">
                                <div>
                                    <p>{{ $purchase->product->name }}</p>
                                    <small>Tamanho: {{ $purchase->size->name ?? '-' }}</small>
                                </div>
                            @else
                                Produto removido
                            @endif
                        </td>
                        <td>{{ $purchase->created_at->format('d/m/Y') }}</td>
                        <td>{{ format_price($purchase->total_price) }}</td>
                        <td>
                            @if ($purchase->product)
                                <a href="{{ route('produto.show', $purchase->product->id) }}">Ver Produto</a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Nenhuma compra encontrada para o período selecionado.</td>
                    </tr>
                @endforelse
            </tbody>
        </div>
        <div class="paginacao">
            {{ $purchases->appends(request()->query())->links() }}
        </div>
    </div>
</div>
</body>
</html>
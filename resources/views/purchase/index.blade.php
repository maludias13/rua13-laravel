<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minhas Compras</title>
</head>
<body>
    <div class="vendas-container">
        <h1>Minhas Compras</h1>
        <form method="GET" action="{{ route('purchases.index') }}" class="botoes-inputv">
            <input type="date" name="data_inicial" value="{{ request('data_inicial') }}">
            <input type="date" name="data_final" value="{{ request('data_final') }}">
            <a href="{{ route('purchases.export', request()->query()) }}">Gerar PDF</a>
        </form>
        <table class="tabela-vendas">
            <table class="tabela-vendas">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Vendedor</th>
                        <th>Data</th>
                        <th>Valor</th>
                        <th>Ações</th>
                    </tr>
            </thead>
        </table>
    </div>
</body>
</html>
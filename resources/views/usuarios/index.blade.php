<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Gerenciamento de Usuarios</title>
</head>
<body class="v">
    <div class="topo">
        <button><img src="{{ asset('media/list.svg')}}" alt="filtro"></button>
        <div class="admin">
            <img src="{{ asset('media/peoplebranca.svg')}}" alt="pessoa">
            <p>Administrador</p>
        </div>
    </div>
    <div class="vendas-container">
        <div class="titulo-vendas">
        <h1>Gerenciamento de Usuarios</h1>
        <p>Gerencie os usuarios cadastrados na plataforma.</p>
        </div>
    <div class="botoes-vendas">
        <div class="botoes-inputv">
        <form method="GET" action="{{ route('usuarios.index') }}" class="botoes-inputv">
            <input type="text" name="search" placeholder="Busca por nome ou categoria" value="{{ request('search') }}">
            <input type="date" name="data_inicial" value="{{ request('data_inicial') }}">
            <input type="date" name="data_final" value="{{ request('data_final') }}">
            <a href="{{ route('vendas.export', request()->query()) }}"><img src="{{ asset('media/Phone.svg') }}" alt="">Exportar</a>
        </form>
        </div>  
    </div>
    <div class="tabela-v">
        <table class="tabela-vendas">
        <thead>
                <tr>
                    <th>ID</th>
                    <th>NOME</th>
                    <th>EMAIL</th>
                    <th>DATA DE NASCIMENTO</th>
                    <th>CPF</th>
                    <th>AÇÕES</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td>#{{ $sale->id }}</td>
                            <td class="nomevenda">
                            @if ($sale->product)
                                <img src="{{ asset('media/' . $sale->product->photo) }}" alt="{{ $sale->product->name }}" width="30">
                                {{ $sale->product->name }}
                            @else
                                Produto removido
                            @endif
                        </td>
                        <td>{{ $sale->buyer->name ?? '-' }}</td>
                        <td>{{ $sale->created_at->format('d/m/Y') }}</td>
                        <td>{{ format_price($sale->total_price) }}</td>
                        <td>
                            @if ($sale->product)
                                <a href="{{ route('produto.show', $sale->product->id) }}">Ver Produto</a>
                            @endif
                            </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Nenhuma venda encontrada.</td>
                    </tr>
                @endforelse
            </tbody>
    </table>
    <div class="paginacao">
    {{ $sales->appends(request()->query())->links() }}
    </div>
    </div>
</body>
</html>
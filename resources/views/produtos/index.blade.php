<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerenciar Produtos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="v">
        <div class="container">
            <x-admin-sidebar />
        <div class="geren-prod-container">
            <div class="topo-g">
                <div class="texto-g">
                        <h1><img src="" alt="">Gerenciamento de Produtos</h1>
                        <p>Crie, edite ou exclua um produto da sua loja</p> 
                </div>
                <div class="admin">
                    <img src="{{ asset('media/peoplebranca.svg')}}" alt="pessoa">
                    <p>Administrador</p>
                </div>
            </div> 
            <div class="busca-prod">
                <form method="GET" action="{{ route('produtos.index') }}">
                    <input type="text" name="search" placeholder="Buscar por nome, categoria ou autor" value="{{ request('search') }}">
                    <select name="categoria" onchange="this.form.submit()">
                        <option value="">Filtro por categoria</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ request('categoria') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                </form>
                <a href="{{ route('produtos.create')}}"><button type="button"> + Novo Produto</button></a>
            </div>
            
                <div class="tabela-v">
                    <table class="tabela-vendas">
                        <thead>
                            <th>ID</th>
                            <th>PRODUTO</th>
                            <th>CATEGORIA</th>
                            <th>AUTOR</th>
                            <th>AÇÕES</th>
                        </thead>
                        <tbody >
                            @foreach ($products as $product)
                            <tr>
                                <td>{{$product->id}}</td>
                                <td class="nomevenda">
                                @if ($product)
                                <img src="{{ asset('media/' . $product->photo) }}" alt="{{ $product->name }}" width="30">
                                {{ $product->name }}
                                @else
                                    Produto removido
                                @endif
                                </td>
                                <td>{{$product->category->name}}</td>
                                <td>{{$product->user->name}}</td>
                                <td class="acoes-table">
                                <a href=""><button><img src="{{ asset('media/Eye.svg') }}" alt="vizualizar"></button></a>
                                <a href="{{route('produtos.edit', $product->id)}}"><button><img src="{{ asset('media/editl.svg') }}" alt="editar"></button></a>
                                <a href="{{route('produtos.confirm-delete', $product->id)}}"><button><img src="{{ asset('media/Trash.svg') }}" alt="delete"></button></a>
                            </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="paginacao">
                    {{ $products->appends(request()->query())->links() }}
                </div>
        </div>
</div>
</body>
</html>
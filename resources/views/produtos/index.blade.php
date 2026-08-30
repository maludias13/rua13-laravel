<!DOCTYPE html>
<html lang="pt-br">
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

                {{-- MODAL: Novo Produto --}}
                <div x-data="modalProduto()">
                    <button type="button" @click="abrir()">+ Novo Produto</button>

                    <div x-show="aberto" class="modal-overlay" style="display: none;">
                        <div class="modal-conteudo" @click.outside="fechar()">
                            <button type="button" @click="fechar()" class="fechar-modal">×</button>

                            <div class="pagina-formulario">
                                <h1>Novo Produto</h1>

                                <form method="POST" action="{{ route('produtos.store') }}" enctype="multipart/form-data">
                                    @csrf
                                    <label>Nome do Produto</label>
                                    <input type="text" name="name" value="{{ old('name') }}">

                                    <label>Categoria</label>
                                    <select name="category_id">
                                        <option value="">Selecione</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>

                                    <label>Descrição</label>
                                    <textarea name="description">{{ old('description') }}</textarea>

                                    <label>Preço</label>
                                    <input type="number" step="0.01" name="price" value="{{ old('price') }}">

                                    <label>Quantidade</label>
                                    <input type="number" name="quantity" value="{{ old('quantity') }}">

                                    <label>Foto</label>
                                    <input type="file" name="photo">

                                    <div class="botoes-formulario">
                                        <button type="button" @click="fechar()">Cancelar</button>
                                        <button type="submit">Salvar produto</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tabela-v">
                <table class="tabela-vendas">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>PRODUTO</th>
                            <th>CATEGORIA</th>
                            <th>AUTOR</th>
                            <th>AÇÕES</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td class="nomevenda">
                                    <img src="{{ asset('media/' . $product->photo) }}" alt="{{ $product->name }}" width="30">
                                    {{ $product->name }}
                                </td>
                                <td>{{ $product->category->name }}</td>
                                <td>{{ $product->user->name }}</td>
                                <td class="acoes-table">

                                    {{-- MODAL: Visualizar --}}
                                    <div x-data="modalProduto()" style="display: inline-block;">
                                        <button type="button" @click="abrir()"><img src="{{ asset('media/Eye.svg') }}" alt="visualizar"></button>

                                        <div x-show="aberto" class="modal-overlay" style="display: none;">
                                            <div class="modal-conteudo" @click.outside="fechar()">
                                                <button type="button" @click="fechar()" class="fechar-modal">×</button>

                                                <div class="pagina-formulario">
                                                    <h1>{{ $product->name }}</h1>

                                                    <img src="{{ asset('media/' . $product->photo) }}" alt="{{ $product->name }}" width="150" style="border-radius: 8px; margin-bottom: 1.5rem;">

                                                    <p><strong>Categoria:</strong> {{ $product->category->name }}</p>
                                                    <p><strong>Preço:</strong> {{ format_price($product->price) }}</p>
                                                    <p><strong>Quantidade em estoque:</strong> {{ $product->quantity }}</p>
                                                    <p><strong>Descrição:</strong> {{ $product->description }}</p>
                                                    <p><strong>Vendedor:</strong> {{ $product->user->name }}</p>

                                                    <div class="botoes-formulario" style="justify-content: center;">
                                                        <button type="button" @click="fechar()">Fechar</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- MODAL: Editar --}}
                                    <div x-data="modalProduto()" style="display: inline-block;">
                                        <button type="button" @click="abrir()"><img src="{{ asset('media/editl.svg') }}" alt="editar"></button>

                                        <div x-show="aberto" class="modal-overlay" style="display: none;">
                                            <div class="modal-conteudo" @click.outside="fechar()">
                                                <button type="button" @click="fechar()" class="fechar-modal">×</button>

                                                <div class="pagina-formulario">
                                                    <h1>Editar Produto</h1>

                                                    <form method="POST" action="{{ route('produtos.update', $product->id) }}" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')

                                                        <label>Nome</label>
                                                        <input type="text" name="name" value="{{ $product->name }}">

                                                        <label>Categoria</label>
                                                        <select name="category_id">
                                                            @foreach ($categories as $category)
                                                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                                                                    {{ $category->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>

                                                        <label>Descrição</label>
                                                        <textarea name="description">{{ $product->description }}</textarea>

                                                        <label>Preço</label>
                                                        <input type="number" step="0.01" name="price" value="{{ $product->price }}">

                                                        <label>Quantidade</label>
                                                        <input type="number" name="quantity" value="{{ $product->quantity }}">

                                                        <label>Trocar foto (opcional)</label>
                                                        <input type="file" name="photo">

                                                        <div class="botoes-formulario">
                                                            <button type="button" @click="fechar()">Cancelar</button>
                                                            <button type="submit">Salvar alterações</button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- MODAL: Excluir --}}
                                    <div x-data="modalProduto()" style="display: inline-block;">
                                        <button type="button" @click="abrir()"><img src="{{ asset('media/Trash.svg') }}" alt="excluir"></button>

                                        <div x-show="aberto" class="modal-overlay" style="display: none;">
                                            <div class="modal-conteudo" @click.outside="fechar()">
                                                <button type="button" @click="fechar()" class="fechar-modal">×</button>

                                                <div class="pagina-formulario" style="text-align: center;">
                                                    <h1>Excluir Produto</h1>
                                                    <p>Tem certeza que deseja excluir o produto <strong>{{ $product->name }}</strong>? Esta ação não poderá ser desfeita.</p>

                                                    <img src="{{ asset('media/' . $product->photo) }}" alt="{{ $product->name }}" width="120" style="border-radius: 8px; margin: 1.5rem 0;">

                                                    <div class="botoes-formulario" style="justify-content: center;">
                                                        <button type="button" @click="fechar()">Cancelar</button>
                                                        <form method="POST" action="{{ route('produtos.destroy', $product->id) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit">Deletar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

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
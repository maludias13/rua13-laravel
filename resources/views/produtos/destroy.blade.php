<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Excluir Produto - Rua 13</title>
</head>
<body>
    <div x-data="modalProduto()">
    <button type="button" @click="abrir()">Editar</button>

    <div x-show="aberto" class="modal-overlay">
        <div class="modal-conteudo" @click.outside="fechar()">
            <button type="button" @click="fechar()" class="fechar-modal">×</button>
                <div class="pagina-formulario" style="text-align: center;">
        <h1>Excluir Produto</h1>
        <p>Tem certeza que deseja excluir o produto <strong>{{ $product->name }}</strong>? Esta ação não poderá ser desfeita.</p>

        <img src="{{ asset('storage/products/' . $product->photo) }}" alt="{{ $product->name }}" width="120" style="border-radius: 8px; margin: 1.5rem 0;">

        <div class="botoes-formulario" style="justify-content: center;">
            <a href="{{ route('produtos.index') }}"><button type="button">Cancelar</button></a>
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


</body>
</html>
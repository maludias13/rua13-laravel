<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Novo Produto - Rua 13</title>
</head>
<body>

    <div class="pagina-formulario">
        <h1>Novo Produto</h1>

        <form method="POST" action="{{ route('produtos.store') }}" enctype="multipart/form-data">
            @csrf

            <label>Nome do Produto</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Digite o nome do produto">
            @error('name')
                <span class="erro">{{ $message }}</span>
            @enderror

            <label>Categoria</label>
            <select name="category_id">
                <option value="">Selecione</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <span class="erro">{{ $message }}</span>
            @enderror

            <label>Descrição</label>
            <textarea name="description">{{ old('description') }}</textarea>
            @error('description')
                <span class="erro">{{ $message }}</span>
            @enderror

            <label>Preço</label>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}">
            @error('price')
                <span class="erro">{{ $message }}</span>
            @enderror

            <label>Quantidade</label>
            <input type="number" name="quantity" value="{{ old('quantity') }}">
            @error('quantity')
                <span class="erro">{{ $message }}</span>
            @enderror

            <label>Foto</label>
            <input type="file" name="photo">
            @error('photo')
                <span class="erro">{{ $message }}</span>
            @enderror

            <div class="botoes-formulario">
                <a href="{{ route('produtos.index') }}"><button type="button">Cancelar</button></a>
                <button type="submit">Salvar produto</button>
            </div>
        </form>
    </div>

</body>
</html>
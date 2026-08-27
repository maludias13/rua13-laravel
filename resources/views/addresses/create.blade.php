<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="topo-creatend">
        <div class="titulo-createend">
            <h2>Adicionar endereço</h2>
        </div>
        <img src="" alt="">
    </div>
    <form action="{{ route('addresses.store')}}" method="POST">
        @csrf
        <label for="">Tipo de endereço</label>
        <input type="text" name="" id="" placeholder="Casa">
        <label for="">CEP</label>
        <input type="text" name="cep" x-model="cep" @blur="buscarCep" value="{{ old('cep') }}">
        @error('cep')
            <span class="erro">{{ $message }}</span>
        @enderror

        <label>Rua</label>
        <input type="text" name="street" x-model="street" value="{{ old('street') }}">
        @error('street')
            <span class="erro">{{ $message }}</span>
        @enderror

        <label>Número</label>
        <input type="text" name="number" value="{{ old('number') }}">
        @error('number')
            <span class="erro">{{ $message }}</span>
        @enderror

        <label>Bairro</label>
        <input type="text" name="neighborhood" x-model="neighborhood" value="{{ old('neighborhood') }}">
        @error('neighborhood')
            <span class="erro">{{ $message }}</span>
        @enderror
        <label>Cidade</label>
        <input type="text" name="city" x-model="city" value="{{ old('city') }}">
        @error('city')
            <span class="erro">{{ $message }}</span>
        @enderror

        <label>Estado</label>
        <input type="text" name="state" x-model="state" value="{{ old('state') }}">
        @error('state')
            <span class="erro">{{ $message }}</span>
        @enderror

        <label>Complemento</label>
        <input type="text" name="complement" value="{{ old('complement') }}">
        @error('complement')
            <span class="erro">{{ $message }}</span>
         @enderror
        <label>
        <input type="checkbox" name="is_default" value="1">
            Marcar como endereço padrão
        </label>

        <div class="botoes-endereco">
            <a href="{{ route('profile.perfil') }}"><button type="button">Cancelar</button></a>
            <button type="submit">Salvar</button>
        </div>
    </form>
</body>
</html>
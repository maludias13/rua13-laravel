<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/addresses.css', 'resources/js/app.js'])
</head>
<body>
    <div class="topo-creatend">
        <div class="titulo-createend">
            <h2>Adicionar endereço</h2>
        </div>
        <img src="" alt="">
    </div>
    <form action="{{ route('addresses.store')}}" method="POST" x-data="cepForm()" autocomplete="off">
        @csrf
        <label for="">Tipo de endereço</label>
        <input type="text" name="label" id="label" placeholder="Casa">
        <label>CEP</label>
        <div style="display: flex; gap: 8px;">
            <input type="text" name="cep" x-model="cep" value="{{ old('cep') }}">
            <button type="button" @click="buscarCep">Buscar</button>
        </div>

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
    <script>
        function cepForm() {
            return {
                cep: '',
                street: '',
                neighborhood: '',
                city: '',
                state: '',

                async buscarCep() {
    const cepLimpo = this.cep.replace(/\D/g, '');
    console.log('CEP limpo:', cepLimpo);

    if (cepLimpo.length !== 8) {
        console.log('CEP não tem 8 dígitos, abortando');
        return;
    }

    const response = await fetch(`/api/cep/${cepLimpo}`);
    const data = await response.json();

    console.log('Dados recebidos:', data);

    if (!data.erro) {
        this.street = data.logradouro;
        this.neighborhood = data.bairro;
        this.city = data.localidade;
        this.state = data.uf;
    }
                },
            };
        }
    </script>
</body>
</html>
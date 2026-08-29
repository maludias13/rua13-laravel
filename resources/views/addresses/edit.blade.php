<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/editaddresses.css', 'resources/js/app.js'])
    <title>Editar Endereço - Rua 13</title>
</head>
<body>
     <div class="edit-end-container">
            <div class="topo-creatend">
                <div class="titulo-createend">
                    <h2>Editar endereço</h2>
                </div>
            </div>
        <form action="{{ route('addresses.update', $address->id) }}" method="POST" x-data="cepForm()" autocomplete="off">
        @csrf
        @method('PUT')

        <label>Tipo de endereço</label>
        <input type="text" name="label" id="label" value="{{ old('label', $address->label) }}" placeholder="Casa">

        <label>CEP</label>
        <div style="display: flex; gap: 8px;">
            <input type="text" name="cep" x-model="cep" value="{{ old('cep', $address->cep) }}">
            <button type="button" @click="buscarCep">Buscar</button>
        </div>

        <label>Rua</label>
        <input type="text" name="street" x-model="street" value="{{ old('street', $address->street) }}">
        @error('street')
            <span class="erro">{{ $message }}</span>
        @enderror

        <label>Número</label>
        <input type="text" name="number" value="{{ old('number', $address->number) }}">
        @error('number')
            <span class="erro">{{ $message }}</span>
        @enderror

        <label>Bairro</label>
        <input type="text" name="neighborhood" x-model="neighborhood" value="{{ old('neighborhood', $address->neighborhood) }}">
        @error('neighborhood')
            <span class="erro">{{ $message }}</span>
        @enderror

        <label>Cidade</label>
        <input type="text" name="city" x-model="city" value="{{ old('city', $address->city) }}">
        @error('city')
            <span class="erro">{{ $message }}</span>
        @enderror

        <label>Estado</label>
        <input type="text" name="state" x-model="state" value="{{ old('state', $address->state) }}">
        @error('state')
            <span class="erro">{{ $message }}</span>
        @enderror

        <label>Complemento</label>
        <input type="text" name="complement" value="{{ old('complement', $address->complement) }}">
        @error('complement')
            <span class="erro">{{ $message }}</span>
        @enderror

        <label>
            <input type="checkbox" name="is_default" value="1" {{ $address->is_default ? 'checked' : '' }}>
            Marcar como endereço padrão
        </label>

        <div class="botoes-endereco">
            <a href="{{ route('profile.perfil') }}"><button type="button">Cancelar</button></a>
            <button type="submit">Salvar</button>
        </div>
    </form>
    </div>

    <script>
        function cepForm() {
            return {
                cep: '{{ $address->cep }}',
                street: '{{ $address->street }}',
                neighborhood: '{{ $address->neighborhood }}',
                city: '{{ $address->city }}',
                state: '{{ $address->state }}',

                async buscarCep() {
                    const cepLimpo = this.cep.replace(/\D/g, '');
                    if (cepLimpo.length !== 8) return;

                    const response = await fetch(`/api/cep/${cepLimpo}`);
                    const data = await response.json();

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
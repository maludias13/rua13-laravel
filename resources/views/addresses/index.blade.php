<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Meus Endereços - Rua 13</title>
</head>
<body>
    <x-navbar variant="preta" />

    <div class="enderecos-gerenciar" x-data="enderecoForm()">
        <h1>Meus Endereços</h1>

        <form method="POST" action="{{ route('addresses.update') }}" @submit="prepararEnderecos">
            @csrf

            <template x-for="(endereco, index) in enderecos" :key="index">
                <div class="bloco-endereco">
                    <label>CEP</label>
                    <input type="text" x-model="endereco.cep" @blur="buscarCep(index)">

                    <label>Rua</label>
                    <input type="text" x-model="endereco.street">

                    <label>Número</label>
                    <input type="text" x-model="endereco.number">

                    <label>Bairro</label>
                    <input type="text" x-model="endereco.neighborhood">

                    <label>Cidade</label>
                    <input type="text" x-model="endereco.city">

                    <label>Estado</label>
                    <input type="text" x-model="endereco.state">

                    <label>Complemento</label>
                    <input type="text" x-model="endereco.complement">

                    <button type="button" @click="removerEndereco(index)">Remover</button>
                </div>
            </template>

            <button type="button" @click="adicionarEndereco">+ Adicionar Endereço</button>

            <div id="enderecos-hidden"></div>

            <div class="botoes-endereco">
                <a href="{{ route('profile.perfil') }}"><button type="button">Cancelar</button></a>
                <button type="submit">Salvar</button>
            </div>
        </form>
    </div>


    <script>
        function enderecoForm() {
            return {
                enderecos:  {!! $addressesJson !!},

                adicionarEndereco() {
                    this.enderecos.push({ cep: '', street: '', number: '', neighborhood: '', city: '', state: '', complement: '' });
                },

                removerEndereco(index) {
                    this.enderecos.splice(index, 1);
                },

                async buscarCep(index) {
                    const cep = this.enderecos[index].cep.replace(/\D/g, '');
                    if (cep.length !== 8) return;

                    const response = await fetch(`/api/cep/${cep}`);
                    const data = await response.json();

                    if (!data.erro) {
                        this.enderecos[index].street = data.logradouro;
                        this.enderecos[index].neighborhood = data.bairro;
                        this.enderecos[index].city = data.localidade;
                        this.enderecos[index].state = data.uf;
                    }
                },

                prepararEnderecos() {
                    const container = document.getElementById('enderecos-hidden');
                    container.innerHTML = '';

                    this.enderecos.forEach((endereco, index) => {
                        Object.keys(endereco).forEach((campo) => {
                            const input = document.createElement('input');
                            input.type = 'hidden';
                            input.name = `addresses[${index}][${campo}]`;
                            input.value = endereco[campo];
                            container.appendChild(input);
                        });
                    });
                },
            };
        }
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/addresses.css', 'resources/js/app.js'])
    <title>Meus Endereços - Rua 13</title>
</head>
<body>
    <x-navbar variant="preta" />

    <div class="enderecos-container">
        <div class="topo-enderecos">
            <div>
                <h1>Meus Endereços</h1>
                <p>Gerencie seus endereços de entrega e cobrança.</p>
            </div>
            <a href="{{ route('addresses.create') }}"><button type="button">+ Adicionar endereço</button></a>
        </div>

        @if (session('status'))
            <p class="mensagem-sucesso">{{ session('status') }}</p>
        @endif

        <h3>Endereços cadastrados</h3>

        @forelse ($addresses as $address)
            <div class="card-endereco {{ $address->is_default ? 'padrao' : '' }}">
                @if ($address->is_default)
                    <span class="tag-padrao">Padrão</span>
                @endif

                <p class="label-endereco">{{ $address->label ?? 'Endereço' }}</p>
                <p>{{ $address->street }}, {{ $address->number }}</p>
                <p>{{ $address->neighborhood }} - {{ $address->city }}, {{ $address->state }}</p>
                <p>CEP: {{ $address->cep }}</p>

                <div class="acoes-endereco">
                    <a href="{{ route('addresses.edit', $address->id) }}"><button type="button">Editar</button></a>
                    <form method="POST" action="{{ route('addresses.destroy', $address->id) }}" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este endereço?')">Excluir</button>
                    </form>
                </div>
            </div>
        @empty
            <p>Nenhum endereço cadastrado.</p>
        @endforelse
    </div>

    <x-footer />
</body>
</html>
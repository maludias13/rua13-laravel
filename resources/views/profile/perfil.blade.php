<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Rua 13</title>
    @vite(['resources/css/profile.css', 'resources/js/app.js'])
</head>
<body>

    <div class="perfil-container">
        <div class="meu-perfil">
             @if ($user->photo)
                <img class="foto-atual" src="{{ asset('storage/profile-photos/' . $user->photo) }}" alt="Foto atual" width="80" class="mt-2 mb-2 rounded-full">
            @endif
            <h1>Meu Perfil</h1>  
        </div>

        @if (session('status') === 'profile-updated')
            <p class="mensagem-sucesso">Perfil atualizado com sucesso!</p>
        @endif
  
        <div class="dados-perfil">
            <div class="topo-dadosp">
            <h3>Dados Pessoais</h3>
                <div class="bts-edit-dashboard">
                    <a href="{{ route('profile.edit') }}"><button type="button">Editar</button></a>
                    @if (auth()->user()->is_admin)
                    <a href="{{ route('produtos.index') }}">
                        <button type="button"> Dashboard</button>
                    </a>
                    @endif
                </div>
            </div>
            <div class="dados-user">
            <p><strong>Nome:</strong> {{ $user->name }}</p>
            <p><strong>E-mail:</strong> {{ $user->email }}</p>
            <p><strong>CPF:</strong> {{ $user->cpf ? format_cpf($user->cpf) : 'Não informado' }}</p>
            <p><strong>Telefone:</strong> {{ $user->phone ? format_phone($user->phone) : 'Não informado' }}</p>
            <p><strong>Data de nascimento:</strong> {{ $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('d/m/Y') : 'Não informado' }}</p>
            </div>
        </div>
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

        @forelse ($user->addresses as $address)
            <div class="card-endereco {{ $address->is_default ? 'padrao' : '' }}">
                @if ($address->is_default)
                    <span class="tag-padrao">Padrão</span>
                @endif

                <div class="dados-end">
                    <p class="label-endereco">{{ $address->label ?? 'Endereço' }}</p>
                    <p>{{ $address->street }}, {{ $address->number }}</p>
                    <p>{{ $address->neighborhood }} - {{ $address->city }}, {{ $address->state }}</p>
                    <p>CEP: {{ $address->cep }}</p>

                </div>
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


    </div>

</body>
</html>
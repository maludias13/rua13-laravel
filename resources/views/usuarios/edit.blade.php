<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario -Rua 13</title>
</head>
<body>
    
    <div class="editar-usuario">
        <h1>Editar Usuário</h1>

        <form method="POST" action="{{ route('usuarios.update', $user->id) }}">
            @csrf
            @method('PUT')
            
            <label>Nome</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}">
            @error('name')
                <span class="erro">{{ $message }}</span>
            @enderror

            <label>E-mail</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}">
            @error('email')
                <span class="erro">{{ $message }}</span>
            @enderror

            <label>CPF</label>
            <input type="text" name="cpf" value="{{ old('cpf', $user->cpf) }}">

            <label>Telefone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}">

            <label>Data de nascimento</label>
            <input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date) }}">

            <button type="submit">Salvar</button>
        </form>

        <h3>Endereços de {{ $user->name }}</h3>

        @forelse ($user->addresses as $address)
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
</body>
</html>
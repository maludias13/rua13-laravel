<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Gerenciamento de Usuarios</title>
</head>
<body class="v">
        <div class="container">
            <x-admin-sidebar />
    <div class="geren-prod-container">
    <div class="topo-g">
        <div class="texto-g">
                <h1><img src="" alt="">Gerenciamento de Usuários</h1>
                <p>Gerencie os usuários colaboradores da plataforma</p> 
        </div>
        <div class="admin">
            <img src="{{ asset('media/peoplebranca.svg')}}" alt="pessoa">
            <p>Administrador</p>
        </div>
</div>
    <div class="busca-user">
        <form method="GET" action="{{ route('usuarios.index') }}">
            <div class="campo-busca">
                <img src="{{ asset('media/Searchgray.svg') }}" alt="filtro-de-busca" class="lupa-busca">
            <input type="text" name="search" placeholder="Buscar por nome ou email" value="{{ request('search') }}">
            </div>
        </form>
        <a href="{{ route('usuarios.create')}}"><button type="button"> + Novo Usuario</button></a>
    </div>
    <div class="tabela-v">
        <table class="tabela-usuarios">
        <thead>
                <tr>
                    <th>ID</th>
                    <th>NOME</th>
                    <th>EMAIL</th>
                    <th>DATA DE NASCIMENTO</th>
                    <th>CPF</th>
                    <th>TELEFONE</th>
                    <th>AÇÕES</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td class="nomevenda">
                            @if ($user->photo)
                                <img src="{{ asset('storage/profile-photos/' . $user->photo) }}" alt="{{ $user->name }}" width="30">
                            @endif
                            {{ $user->name }}
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->birth_date ? \Carbon\Carbon::parse($user->birth_date)->format('d/m/Y') : '-' }}</td>
                        <td>{{ $user->cpf ? format_cpf($user->cpf) : '-' }}</td>
                        <td>{{ $user->phone ? format_phone($user->phone) : '-'}}</td>
                        <td>
                            <a href="{{ route('usuarios.edit', $user->id) }}">Editar</a>
                                <form method="POST" action="{{ route('usuarios.destroy', $user->id) }}" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Tem certeza que deseja excluir este usuário?')">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Nenhum usuário encontrado.</td>
                        </tr>
                    @endforelse
            </tbody>
    </table>
    <div class="paginacao">
            {{ $users->links() }}  
    </div>
</div>
</body>
</html>
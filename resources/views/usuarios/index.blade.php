<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Gerenciamento de Usuários</title>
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
            </div>

            <div class="busca-user">
                <form method="GET" action="{{ route('usuarios.index') }}">
                    <div class="campo-busca">
                        <img src="{{ asset('media/Searchgray.svg') }}" alt="filtro-de-busca" class="lupa-busca">
                        <input type="text" name="search" placeholder="Buscar por nome ou email" value="{{ request('search') }}">
                    </div>
                </form>

                {{-- MODAL: Novo Usuário --}}
                <div x-data="modalProduto()">
                    <button type="button" @click="abrir()">+ Novo Usuário</button>

                    <div x-show="aberto" class="modal-overlay" style="display: none;">
                        <div class="modal-conteudo" @click.outside="fechar()">
                            <button type="button" @click="fechar()" class="fechar-modal">×</button>

                            <div class="pagina-formulario">
                                <h1>Novo Usuário</h1>

                                <form method="POST" action="{{ route('usuarios.store') }}">
                                    @csrf

                                    <label>Nome</label>
                                    <input type="text" name="name" value="{{ old('name') }}">
                                    @error('name')
                                        <span class="erro">{{ $message }}</span>
                                    @enderror

                                    <label>E-mail</label>
                                    <input type="email" name="email" value="{{ old('email') }}">
                                    @error('email')
                                        <span class="erro">{{ $message }}</span>
                                    @enderror

                                    <label>Senha</label>
                                    <input type="password" name="password">
                                    @error('password')
                                        <span class="erro">{{ $message }}</span>
                                    @enderror

                                    <label>CPF</label>
                                    <input type="text" name="cpf" value="{{ old('cpf') }}">

                                    <label>Telefone</label>
                                    <input type="text" name="phone" value="{{ old('phone') }}">

                                    <label>Data de nascimento</label>
                                    <input type="date" name="birth_date" value="{{ old('birth_date') }}">

                                    <div class="botoes-formulario">
                                        <button type="button" @click="fechar()">Cancelar</button>
                                        <button type="submit">Salvar</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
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
                                <td>{{ $user->phone ? format_phone($user->phone) : '-' }}</td>
                                <td>

                                    {{-- MODAL: Editar --}}
                                    <div x-data="modalProduto()" style="display: inline-block;">
                                        <button type="button" @click="abrir()">Editar</button>

                                        <div x-show="aberto" class="modal-overlay" style="display: none;">
                                            <div class="modal-conteudo" @click.outside="fechar()">
                                                <button type="button" @click="fechar()" class="fechar-modal">×</button>

                                                <div class="pagina-formulario">
                                                    <h1>Editar Usuário</h1>

                                                    <form method="POST" action="{{ route('usuarios.update', $user->id) }}">
                                                        @csrf
                                                        @method('PUT')

                                                        <label>Nome</label>
                                                        <input type="text" name="name" value="{{ $user->name }}">

                                                        <label>E-mail</label>
                                                        <input type="email" name="email" value="{{ $user->email }}">

                                                        <label>CPF</label>
                                                        <input type="text" name="cpf" value="{{ $user->cpf }}">

                                                        <label>Telefone</label>
                                                        <input type="text" name="phone" value="{{ $user->phone }}">

                                                        <label>Data de nascimento</label>
                                                        <input type="date" name="birth_date" value="{{ $user->birth_date }}">

                                                        <div class="botoes-formulario">
                                                            <button type="button" @click="fechar()">Cancelar</button>
                                                            <button type="submit">Salvar</button>
                                                        </div>
                                                    </form>

                                                    <h3 style="margin-top: 2rem;">Endereços de {{ $user->name }}</h3>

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
                                            </div>
                                        </div>
                                    </div>

                                    {{-- MODAL: Excluir --}}
                                    <div x-data="modalProduto()" style="display: inline-block;">
                                        <button type="button" @click="abrir()">Excluir</button>

                                        <div x-show="aberto" class="modal-overlay" style="display: none;">
                                            <div class="modal-conteudo" @click.outside="fechar()">
                                                <button type="button" @click="fechar()" class="fechar-modal">×</button>

                                                <div class="pagina-formulario" style="text-align: center;">
                                                    <h1>Excluir Usuário</h1>
                                                    <p>Tem certeza que deseja excluir <strong>{{ $user->name }}</strong>? Esta ação não poderá ser desfeita.</p>

                                                    <div class="botoes-formulario" style="justify-content: center;">
                                                        <button type="button" @click="fechar()">Cancelar</button>
                                                        <form method="POST" action="{{ route('usuarios.destroy', $user->id) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit">Deletar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">Nenhum usuário encontrado.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="paginacao">
                    {{ $users->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
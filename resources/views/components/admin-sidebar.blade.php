    @vite(['resources/css/app.css', 'resources/js/app.js'])</head>
<div class="adminsidebar">
    <img src="{{ asset('logo-rua13branca.png') }}" alt="logo">
    <h4>MENU</h4>
    <a href="{{ route('dashboard') }}"><h4>DASHBOARD</h4></a>
    <a href="{{ route('profile.perfil') }}"><h4>MEU PERFIL</h4></a>
    <div class="telas">
        <h4>ADMINISTRAÇÃO</h4>
        <a href="{{ route('usuarios.index') }}">Gerenciamento de Usuários</a>
        <a href="{{ route('produtos.index') }}">Gerenciamento de Produtos</a>
        <a href="{{ route('vendas.index') }}">Histórico de Vendas</a>
        <a href="{{ route('produtos.graficoprod') }}">Gráfico de Produtos</a>
        <a href="{{ route('vendas.grafico') }}">Gráfico de Vendas</a>
    </div>
</div>
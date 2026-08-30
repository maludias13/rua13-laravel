<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Dashboard - Rua 13</title>
</head>
<body class="v">
    <div class="container">
        <x-admin-sidebar />

        <div class="geren-prod-container">
            <div class="topo-g">
                <div class="texto-g">
                    <h1>Dashboard</h1>
                    <p>Visão geral da plataforma</p>
                </div>
            </div>

            <div class="cards-resumo">
                <div class="card-resumo">
                    <p class="numero-card">{{ $totalProdutos }}</p>
                    <p class="label-card">Produtos cadastrados</p>
                </div>
                <div class="card-resumo">
                    <p class="numero-card">{{ $totalVendas }}</p>
                    <p class="label-card">Vendas realizadas</p>
                </div>
                <div class="card-resumo">
                    <p class="numero-card">{{ $totalUsuarios }}</p>
                    <p class="label-card">Usuários cadastrados</p>
                </div>
                <div class="card-resumo">
                    <p class="numero-card">{{ format_price($totalArrecadado) }}</p>
                    <p class="label-card">Total arrecadado</p>
                </div>
            </div>

            <div class="atalhos-dashboard">
                <a href="{{ route('produtos.graficoprod') }}"><button type="button">Ver Gráfico de Produtos</button></a>
                <a href="{{ route('vendas.grafico') }}"><button type="button">Ver Gráfico de Vendas</button></a>
                <a href="{{ route('produtos.index') }}"><button type="button">Gerenciar Produtos</button></a>
                <a href="{{ route('usuarios.index') }}"><button type="button">Gerenciar Usuários</button></a>
            </div>
        </div>
    </div>
</body>
</html>
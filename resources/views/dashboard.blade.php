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

            <div class="graficos-dashboard">
                <div class="grafico-container">
                    <h3>Produtos Cadastrados (últimos 12 meses)</h3>
                    <canvas id="graficoProdutosDash"></canvas>
                </div>

                <div class="grafico-container">
                    <h3>Suas Vendas (últimos 12 meses)</h3>
                    <canvas id="graficoVendasDash"></canvas>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('graficoProdutosDash'), {
            type: 'bar',
            data: {
                labels: @json($labelsGrafico),
                datasets: [{
                    label: 'Produtos cadastrados',
                    data: @json($dadosProdutos),
                    backgroundColor: '#48217B',
                }],
            },
        });

        new Chart(document.getElementById('graficoVendasDash'), {
            type: 'line',
            data: {
                labels: @json($labelsGrafico),
                datasets: [{
                    label: 'Vendas realizadas',
                    data: @json($dadosVendas),
                    borderColor: '#48217B',
                    tension: 0.3,
                }],
            },
        });
    </script>
</body>
</html>
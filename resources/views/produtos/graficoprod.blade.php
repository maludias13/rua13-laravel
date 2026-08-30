<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Gráfico de Produtos - Rua 13</title>
</head>
<body>
    <div class="container">
    <x-admin-sidebar />

    <div class="grafico-container">
        <h1>Produtos Cadastrados</h1>
        <p>Últimos 12 meses</p>

        <canvas id="graficoProdutos"></canvas>
    </div>
</div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('graficoProdutos'), {
            type: 'bar',
            data: {
                labels: @json($labelsGrafico),
                datasets: [{
                    label: 'Produtos cadastrados',
                    data: @json($dadosGrafico),
                    backgroundColor: '#48217B',
                }],
            },
        });
    </script>
</body>
</html>
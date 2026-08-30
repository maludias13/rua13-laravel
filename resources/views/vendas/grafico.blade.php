<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Gráfico de Vendas - Rua 13</title>
</head>
<body>
    
    <div class="container">
            <x-admin-sidebar />
    <div class="grafico-container">
        <h1>Suas Vendas</h1>
        <p>Últimos 12 meses</p>

        <canvas id="graficoVendas"></canvas>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('graficoVendas'), {
            type: 'line',
            data: {
                labels: @json($labelsGrafico),
                datasets: [{
                    label: 'Vendas realizadas',
                    data: @json($dadosGrafico),
                    borderColor: '#48217B',
                    tension: 0.3,
                }],
            },
        });
    </script>
    </div>
</body>
</html>
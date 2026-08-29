<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h1>RUA13 - Minhas Compras</h1>
    <p>Gerado em {{ now()->format('d/m/Y H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Produto</th>
                <th>Vendedor</th>
                <th>Valor</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($purchases as $purchase)
                <tr>
                    <td>{{ $purchase->created_at->format('d/m/Y') }}</td>
                    <td>{{ $purchase->product->name ?? '-' }}</td>
                    <td>{{ $purchase->seller->name ?? '-' }}</td>
                    <td>{{ format_price($purchase->total_price) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Compra Concluída - Rua 13</title>
    @vite(['resources/js/app.js'])
</head>
<body>
    <div style="text-align: center; padding: 4rem;">
        <h1> Compra realizada com sucesso!</h1>
        <p>Obrigado por comprar na Rua13.</p>
        <a href="{{ route('landingpage') }}"><button type="button">Voltar à loja</button></a>
    </div>

</body>
</html>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho - Rua 13</title>
</head>
<body>
    <x-navbar variant="branca"/>
    <div class="container-cart">
        <div class="suabag">
            <div class="titulo-cart">
                    <img src="" alt="">
                    <h3>CONTINUAR COMPRANDO</h3>
                </div>
                <h1>SUA BAG</h1>
                <h5>{{ $cartItems->count() }} {{ $cartItems->count() === 1 ? 'item' : 'itens' }}</h5>
                @if (session('status'))
                    <p class="mensagem-sucesso">{{ session('status') }}</p>
                @endif
        </div>
        <div class="lista-cart">
            
        </div>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    =<div class="topo-creatend">
        <div class="titulo-createend">
            <h2>Adicionar endereço</h2>
        </div>
        <img src="" alt="">
    </div>
    <form action="{{ route('addresses.store')}}" method="POST">
        @csrf
        <label for="">Tipo de endereço</label>
        <input type="text" name="" id="" placeholder="Casa">
        <label for="">CEP</label>
        <input type="text" placeholder="Digite seu CEP">
        
    </form>
</body>
</html>
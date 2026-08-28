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
        <div class="carrinho-layout">
            <div class="lista-itens">
                @forelse ($cartItems as $item)
                    <div class="item-carrinho">
                        <input type="checkbox" checked>

                        <img src="{{ asset('media/' . $item->product->photo) }}" alt="{{ $item->product->name }}" width="60">

                        <div class="info-item">
                            <p class="nome-item">{{ $item->product->name }}</p>
                            <p class="tamanho-item">TAMANHO {{ $item->size->name ?? '-' }}</p>
                            <p class="preco-item">{{ format_price($item->product->price) }}</p>

                            <div class="controle-qtd">
                                <form method="POST" action="{{ route('cart.update', $item->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" name="quantity" value="{{ max(1, $item->quantity - 1) }}">-</button>
                                    <span>{{ $item->quantity }}</span>
                                    <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}">+</button>
                                </form>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('cart.destroy', $item->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit">🗑</button>
                        </form>
                    </div>
                @empty
                    <p>Seu carrinho está vazio.</p>
                @endforelse
            </div>
                        @if ($cartItems->isNotEmpty())
                <div class="painel-resumo">
                    <p class="label-resumo">NOME DO COMPRADOR</p>
                    <p>{{ auth()->user()->name }}</p>

                    <p class="label-resumo">📍 ENDEREÇO</p>
                    @if ($enderecoPadrao)
                        <p>{{ $enderecoPadrao->street }}, {{ $enderecoPadrao->number }} - {{ $enderecoPadrao->city }}/{{ $enderecoPadrao->state }}</p>
                    @else
                        <p>Nenhum endereço cadastrado</p>
                    @endif

                    <div class="linha-resumo">
                        <span>SUBTOTAL</span>
                        <span>{{ format_price($subtotal) }}</span>
                    </div>
                    <div class="linha-resumo">
                        <span>FRETE</span>
                        <span>{{ $subtotal >= 199 ? 'GRÁTIS' : 'A calcular' }}</span>
                    </div>
                    <div class="linha-resumo total">
                        <span>TOTAL</span>
                        <span>{{ format_price($subtotal) }}</span>
                    </div>

                    <a href="#"><button type="button" class="btn-finalizar">FINALIZAR COMPRA</button></a>
                    <p class="pagamento-seguro">🔒 Pagamento seguro</p>
                </div>
            @endif
        </div>
        <div class="selos-confianca">
            <div class="selo">
                <span>🚚</span>
                <p>FRETE GRÁTIS</p>
                <small>Acima de R$199</small>
            </div>
            <div class="selo">
                <span>🔄</span>
                <p>TROCA FÁCIL</p>
                <small>Até 7 dias</small>
            </div>
            <div class="selo">
                <span>🔒</span>
                <p>PAGAMENTO SEGURO</p>
                <small>Seus dados protegidos</small>
            </div>
        </div>
    </div>
</body>
</html>
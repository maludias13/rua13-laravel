<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = auth()->user()->cartItems()->with(['product', 'size'])->get();

        $subtotal = $cartItems->sum(fn ($item) => $item->product->price * $item->quantity);

        $enderecoPadrao = auth()->user()->addresses()->where('is_default', true)->first()
            ?? auth()->user()->addresses()->first();

        return view('cart.index', [
            'cartItems' => $cartItems,
            'subtotal' => $subtotal,
            'enderecoPadrao' => $enderecoPadrao,
        ]);
    }

    public function store(Request $request, Product $product)
    {
        $quantity = $request->input('quantity', 1);
        $sizeId = $request->input('size_id');

        $cartItem = auth()->user()->cartItems()
            ->where('product_id', $product->id)
            ->where('size_id', $sizeId)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $quantity);
        } else {
            auth()->user()->cartItems()->create([
                'product_id' => $product->id,
                'size_id' => $sizeId,
                'quantity' => $quantity,
            ]);
        }

        return redirect()->route('cart.index')->with('status', 'Produto adicionado ao carrinho!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $this->autorizar($cartItem);

        $request->validate(['quantity' => 'required|integer|min:1']);

        $cartItem->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index');
    }

    public function destroy(CartItem $cartItem)
    {
        $this->autorizar($cartItem);

        $cartItem->delete();

        return redirect()->route('cart.index')->with('status', 'Item removido do carrinho.');
    }

    private function autorizar(CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403, 'Você não tem permissão para gerenciar este item.');
        }
    }
}
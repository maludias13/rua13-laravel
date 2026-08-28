<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function store(Request $request)
    {
        $user = auth()->user();

        if (! $user->hasCompleteProfile()) {
            return redirect()->route('profile.perfil')->with('status', 'Cadastre um endereço antes de finalizar a compra.');
        }

        $cartItems = $user->cartItems()->with('product')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Seu carrinho está vazio.');
        }

        foreach ($cartItems as $item) {
            Sale::create([
                'product_id' => $item->product_id,
                'size_id' => $item->size_id,
                'buyer_id' => $user->id,
                'seller_id' => $item->product->user_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->product->price,
                'total_price' => $item->product->price * $item->quantity,
            ]);

            $item->product->decrement('quantity', $item->quantity);
        }

        $user->cartItems()->delete();

        return redirect()->route('purchase.success')->with('status', 'Compra realizada com sucesso!');
    }

    public function success()
    {
        return view('purchase.success');
    }
}
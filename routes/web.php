<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\landingpageController;
use App\Http\Controllers\ProductManagementController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\AdminEmailController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseHistoryController;
use App\Http\Controllers\DashboardController;

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
});
Route::get('/vendas/grafico', [SaleController::class, 'grafico'])->name('vendas.grafico');
Route::get('/produtos/grafico', [ProductManagementController::class, 'grafico'])->name('produtos.graficoprod');
Route::middleware('auth')->group(function () {
    Route::get('/minhas-compras', [PurchaseHistoryController::class, 'index'])->name('purchases.index');
    Route::get('/minhas-compras/exportar', [PurchaseHistoryController::class, 'export'])->name('purchases.export');
});
Route::middleware('auth')->group(function () {
    Route::post('/finalizar-compra', [PurchaseController::class, 'store'])->name('purchase.store');
    Route::get('/compra-concluida', [PurchaseController::class, 'success'])->name('purchase.success');
});
Route::middleware('auth')->group(function () {
    Route::get('/carrinho', [CartController::class, 'index'])->name('cart.index');
    Route::post('/carrinho/adicionar/{product}', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/carrinho/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/carrinho/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');
});
Route::middleware('auth')->group(function () {
    Route::get('/enderecos', [AddressController::class, 'index'])->name('addresses.index');
    Route::get('/enderecos/criar', [AddressController::class, 'create'])->name('addresses.create');
    Route::post('/enderecos', [AddressController::class, 'store'])->name('addresses.store');
    Route::get('/enderecos/{address}/editar', [AddressController::class, 'edit'])->name('addresses.edit');
    Route::put('/enderecos/{address}', [AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/enderecos/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
});
Route::middleware('auth')->group(function () {
    Route::resource('usuarios', UserManagementController::class)->parameters(['usuarios.index' => 'user']);
});
Route::get('/vendas/exportar', [SaleController::class, 'export'])->name('vendas.export');
Route::get('/admin/email', [AdminEmailController::class, 'create'])->name('admin.email.create');
Route::post('/admin/email', [AdminEmailController::class, 'send'])->name('admin.email.send');
Route::get('/landingpage', [landingpageController::class, 'index'])->name('landingpage');
Route::get('/produto/{product}', [ProductController::class, 'show'])->name('produto.show');
Route::get('/vendas', [SaleController::class, 'index'])->name('vendas.index');
Route::get('/produtos/{product}/deletar', [ProductManagementController::class, 'confirmDelete'])->name('produtos.confirm-delete');
Route::resource('produtos', ProductManagementController::class)->parameters(['produtos' => 'product']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.perfil');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/deletar', [ProfileController::class, 'confirmDelete'])->name('profile.confirm-delete');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
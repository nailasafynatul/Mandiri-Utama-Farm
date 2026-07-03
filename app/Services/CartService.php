<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $sessionKey = 'shopping_cart';

    public function getCart(): array
    {
        return Session::get($this->sessionKey, []);
    }


    public function add(int $productId, int $quantity = 1): array
    {
        $cart = $this->getCart();
        $product = Product::findOrFail($productId);

        if (isset($cart[$productId])) {
            $newQty = $cart[$productId]['quantity'] + $quantity;
            
            // Validasi sisa stok ternak/pakan
            if ($newQty > $product->stock) {
                throw new \Exception("Stok tidak mencukupi. Sisa stok: {$product->stock}");
            }
            
            $cart[$productId]['quantity'] = $newQty;
        } else {
            if ($quantity > $product->stock) {
                throw new \Exception("Stok tidak mencukupi. Sisa stok: {$product->stock}");
            }

            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'weight' => $product->getRawOriginal('weight'),
                'quantity' => $quantity,
                'image' => $product->image_path,
                'category_slug' => $product->category->slug,
            ];
        }

        Session::put($this->sessionKey, $cart);
        return $cart;
    }

    public function update(int $productId, int $quantity): array
    {
        $cart = $this->getCart();
        $product = Product::findOrFail($productId);

        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                return $this->remove($productId);
            }

            if ($quantity > $product->stock) {
                throw new \Exception("Stok tidak mencukupi. Sisa stok: {$product->stock}");
            }

            $cart[$productId]['quantity'] = $quantity;
            Session::put($this->sessionKey, $cart);
        }

        return $cart;
    }


    public function remove(int $productId): array
    {
        $cart = $this->getCart();

        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put($this->sessionKey, $cart);
        }

        return $cart;
    }

    public function clear(): void
    {
        Session::forget($this->sessionKey);
    }

    public function getTotalPrice(): int
    {
        return collect($this->getCart())->sum(fn($item) => $item['price'] * $item['quantity']);
    }

    public function getTotalWeight(): int
{
    $cart = $this->getCart();
    $totalWeight = 0;

    foreach ($cart as $item) {

        $totalWeight += $item['weight'] * $item['quantity'];
    }

    return $totalWeight;
}
}
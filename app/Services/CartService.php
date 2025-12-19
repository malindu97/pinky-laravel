<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected const CART_KEY = 'cart';

    public function add(int $productId, int $quantity = 1): void
    {
        $cart = $this->getCart();
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = ['quantity' => $quantity];
        }
        
        Session::put(self::CART_KEY, $cart);
    }

    public function remove(int $productId): void
    {
        $cart = $this->getCart();
        unset($cart[$productId]);
        Session::put(self::CART_KEY, $cart);
    }

    public function update(int $productId, int $quantity): void
    {
        $cart = $this->getCart();
        
        if ($quantity > 0) {
            $cart[$productId]['quantity'] = $quantity;
        } else {
            $this->remove($productId);
            return;
        }
        
        Session::put(self::CART_KEY, $cart);
    }

    public function clear(): void
    {
        Session::forget(self::CART_KEY);
    }

    public function getCart(): array
    {
        return Session::get(self::CART_KEY, []);
    }

    public function getItems(): array
    {
        $cart = $this->getCart();
        $items = [];
        
        foreach ($cart as $productId => $item) {
            $product = Product::find($productId);
            if ($product) {
                $items[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                    'subtotal' => $product->product_price * $item['quantity'],
                ];
            }
        }
        
        return $items;
    }

    public function getCount(): int
    {
        $cart = $this->getCart();
        return array_sum(array_column($cart, 'quantity'));
    }

    public function getTotal(): float
    {
        $items = $this->getItems();
        return array_sum(array_column($items, 'subtotal'));
    }

    public function isEmpty(): bool
    {
        return empty($this->getCart());
    }
}



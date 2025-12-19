<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $items = $this->cartService->getItems();
        $total = $this->cartService->getTotal();
        $count = $this->cartService->getCount();
        
        return view('cart.index', compact('items', 'total', 'count'));
    }

    public function add(Request $request, $productId)
    {
        $this->cartService->add($productId);
        
        return redirect()->route('home')->with('success', 'Product added to cart!');
    }

    public function remove($productId)
    {
        $this->cartService->remove($productId);
        
        return redirect()->route('cart.index')->with('success', 'Product removed from cart!');
    }

    public function update(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);
        
        $this->cartService->update($productId, $request->quantity);
        
        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    public function clear()
    {
        $this->cartService->clear();
        
        return redirect()->route('cart.index')->with('success', 'Cart cleared!');
    }
}



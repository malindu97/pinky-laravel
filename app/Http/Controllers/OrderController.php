<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Mail\OrderInvoice;
use App\Mail\OrderNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Exception\ApiErrorException;

class OrderController extends Controller
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function checkout()
    {
        if ($this->cartService->isEmpty()) {
            return redirect()->route('home')->with('error', 'Your cart is empty!');
        }
        
        $items = $this->cartService->getItems();
        $total = $this->cartService->getTotal();
        $count = $this->cartService->getCount();
        
        // Get user data if logged in
        $user = null;
        if (session('user_id')) {
            $user = \App\Models\User::find(session('user_id'));
        }
        
        return view('orders.checkout', compact('items', 'total', 'count', 'user'));
    }

    public function store(Request $request)
    {
        if ($this->cartService->isEmpty()) {
            return redirect()->route('home')->with('error', 'Your cart is empty!');
        }
        
        $request->validate([
            'username' => 'required|string|max:255',
            'address' => 'required|string',
            'contact' => 'required|string|max:20',
            'payment_method' => 'required|string|in:Cash on Delivery,Online',
        ]);
        
        $order = Order::create([
            'username' => $request->username,
            'address' => $request->address,
            'contact' => $request->contact,
            'payment_method' => $request->payment_method,
            'payment_status' => $request->payment_method === 'Cash on Delivery' ? 'pending' : 'pending',
            'total' => $this->cartService->getTotal(),
            'status' => 'Pending',
        ]);
        
        foreach ($this->cartService->getItems() as $item) {
            OrderItem::create([
                'order_id' => $order->order_id,
                'product_id' => $item['product']->product_id,
                'quantity' => $item['quantity'],
                'price' => $item['product']->product_price,
            ]);
        }
        
        // Refresh order to ensure items are loaded
        $order->refresh();
        
        // If payment method is Cash on Delivery, clear cart and redirect to success
        if ($request->payment_method === 'Cash on Delivery') {
            $this->cartService->clear();
            
            // Send emails for COD orders
            $this->sendOrderEmails($order);
            
            return redirect()->route('orders.success', $order->order_id)
                ->with('order_details', [
                    'order_id' => $order->order_id,
                    'username' => $order->username,
                    'address' => $order->address,
                    'contact' => $order->contact,
                    'payment_method' => $order->payment_method,
                    'total' => $order->total,
                ]);
        }
        
        // For online payment, redirect to Stripe checkout
        return redirect()->route('orders.stripe.checkout', $order->order_id);
    }

    public function stripeCheckout($orderId)
    {
        try {
            $order = Order::with('items.product')->findOrFail($orderId);
            
            // Don't allow payment if order is already completed or cancelled
            if (in_array($order->status, ['Completed', 'Cancelled'])) {
                return redirect()->route('orders.success', $orderId)
                    ->with('error', 'This order has already been processed.');
            }
            
            // Check if order has items
            if ($order->items->isEmpty()) {
                Log::error("Order {$orderId} has no items");
                return redirect()->route('orders.checkout')
                    ->with('error', 'Order has no items. Please try again.');
            }
            
            $stripeSecret = config('stripe.secret');
            
            // Validate credentials are set
            if (empty($stripeSecret)) {
                Log::warning('Stripe secret key not configured');
                return redirect()->route('orders.checkout')
                    ->with('error', 'Payment gateway is not configured. Please contact support.');
            }
            
            // Set Stripe API key
            Stripe::setApiKey($stripeSecret);
            
            // Build line items for Stripe
            $lineItems = [];
            foreach ($order->items as $item) {
                if (!$item->product) {
                    Log::error("Order item {$item->id} has no product");
                    continue;
                }
                
                $lineItems[] = [
                    'price_data' => [
                        'currency' => strtolower(config('stripe.currency', 'usd')),
                        'product_data' => [
                            'name' => $item->product->product_title,
                        ],
                        'unit_amount' => (int)($item->price * 100), // Convert to cents
                    ],
                    'quantity' => $item->quantity,
                ];
            }
            
            // Validate line items
            if (empty($lineItems)) {
                Log::error("Order {$orderId} has no valid line items for Stripe");
                return redirect()->route('orders.checkout')
                    ->with('error', 'Unable to process payment. Please contact support.');
            }
            
            $checkoutSession = Session::create([
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('orders.stripe.success', ['orderId' => $order->order_id]) . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('orders.stripe.cancel', $order->order_id),
                'metadata' => [
                    'order_id' => (string)$order->order_id,
                ],
                // Enable 3D Secure authentication (OTP validation)
                'payment_intent_data' => [
                    'capture_method' => 'automatic',
                    'metadata' => [
                        'order_id' => (string)$order->order_id,
                    ],
                ],
                // Customer email is optional - Stripe will prompt if needed
            ]);
            
            Log::info("Stripe checkout session created for order {$orderId}: {$checkoutSession->id}");
            return redirect($checkoutSession->url);
            
        } catch (\Exception $e) {
            Log::error('Stripe checkout error: ' . $e->getMessage() . ' | Trace: ' . $e->getTraceAsString());
            return redirect()->route('orders.checkout')
                ->with('error', 'Unable to process payment: ' . $e->getMessage());
        }
    }

    public function stripeSuccess(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $sessionId = $request->query('session_id');
        
        if ($sessionId) {
            Stripe::setApiKey(config('stripe.secret'));
            
            try {
                $session = Session::retrieve($sessionId);
                
                if ($session->payment_status === 'paid' && $order->status === 'Pending') {
                    $order->status = 'Processing';
                    $order->payment_status = 'paid';
                    $order->save();
                    $this->cartService->clear();
                    
                    // Send emails
                    $this->sendOrderEmails($order);
                    
                    return redirect()->route('orders.success', $orderId)
                        ->with('success', 'Payment successful! Your order has been confirmed.');
                } elseif ($session->payment_status === 'unpaid') {
                    $order->payment_status = 'failed';
                    $order->save();
                }
            } catch (ApiErrorException $e) {
                Log::error('Stripe session retrieval error: ' . $e->getMessage());
            }
        }
        
        // If payment verification fails, still show success page but order remains pending
        return redirect()->route('orders.success', $orderId)
            ->with('warning', 'Your payment is being processed. Order status will update shortly.');
    }

    public function stripeCancel($orderId)
    {
        $order = Order::find($orderId);
        
        if ($order && $order->status === 'Pending') {
            // Keep order as pending - user can try payment again
        }
        
        return redirect()->route('orders.checkout')
            ->with('error', 'Payment was cancelled. You can try again.');
    }

    public function stripeWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        
        // Support both CLI and production webhook secrets
        $webhookSecret = config('stripe.webhook_secret');
        $cliWebhookSecret = config('stripe.cli_webhook_secret');
        
        // Try CLI secret first (for local development), then production secret
        $secret = !empty($cliWebhookSecret) ? $cliWebhookSecret : $webhookSecret;
        
        if (empty($secret)) {
            Log::warning('Stripe webhook secret not configured');
            return response('Webhook secret not configured', 400);
        }
        
        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $sigHeader,
                $secret
            );
        } catch (\Exception $e) {
            Log::error('Stripe webhook signature verification failed: ' . $e->getMessage());
            return response('Invalid signature', 400);
        }
        
        // Handle the event
        switch ($event->type) {
            case 'checkout.session.completed':
                $session = $event->data->object;
                $orderId = $session->metadata->order_id ?? null;
                
                if ($orderId) {
                    $order = Order::find($orderId);
                    if ($order) {
                        if ($session->payment_status === 'paid') {
                            $order->status = 'Processing';
                            $order->payment_status = 'paid';
                            $order->save();
                            $this->cartService->clear();
                            
                            // Send emails
                            $this->sendOrderEmails($order);
                            
                            Log::info("Order {$orderId} payment_status updated to paid and status to Processing via webhook");
                        } elseif ($session->payment_status === 'unpaid') {
                            $order->payment_status = 'failed';
                            $order->save();
                            
                            Log::info("Order {$orderId} payment_status updated to failed via webhook");
                        }
                    }
                }
                break;
                
            case 'payment_intent.payment_failed':
                $paymentIntent = $event->data->object;
                $orderId = $paymentIntent->metadata->order_id ?? null;
                
                if ($orderId) {
                    $order = Order::find($orderId);
                    if ($order) {
                        $order->payment_status = 'failed';
                        $order->save();
                        
                        Log::info("Order {$orderId} payment_status updated to failed via webhook (payment_intent.payment_failed)");
                    }
                }
                break;
                
            case 'charge.refunded':
                $charge = $event->data->object;
                $orderId = $charge->metadata->order_id ?? null;
                
                if ($orderId) {
                    $order = Order::find($orderId);
                    if ($order) {
                        $order->payment_status = 'refunded';
                        $order->save();
                        
                        Log::info("Order {$orderId} payment_status updated to refunded via webhook");
                    }
                }
                break;
                
            default:
                Log::info('Unhandled Stripe event type: ' . $event->type);
        }
        
        return response('OK', 200);
    }

    public function success($orderId)
    {
        $order = Order::with('items.product')->findOrFail($orderId);
        
        return view('orders.success', compact('order'));
    }

    public function myOrders()
    {
        if (!session('user_id')) {
            return redirect()->route('login')->with('error', 'Please login to view your orders.');
        }
        
        $user = \App\Models\User::find(session('user_id'));
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found. Please login again.');
        }
        
        // Match orders by full_name (which is what gets stored in username field when auto-filled)
        // Also match by username in case user manually entered their username
        $orders = Order::where(function($query) use ($user) {
                $query->where('username', $user->full_name)
                      ->orWhere('username', $user->username);
            })
            ->with('items.product')
            ->latest('order_date')
            ->paginate(15);
        
        return view('orders.my-orders', compact('orders', 'user'));
    }

    /**
     * Send order confirmation emails to user and admin
     */
    protected function sendOrderEmails(Order $order)
    {
        try {
            // Reload order with items and products
            $order->load('items.product');
            
            // Get user email
            $userEmail = null;
            $user = User::where('username', $order->username)
                ->orWhere('full_name', $order->username)
                ->first();
            
            if ($user && $user->email) {
                $userEmail = $user->email;
            }
            
            // Check if we should use queue or send directly with delay
            $useQueue = config('queue.default') !== 'sync';
            
            // Send invoice to user if email is available
            if ($userEmail) {
                try {
                    if ($useQueue) {
                        // Use queue with delay to avoid rate limiting
                        Mail::to($userEmail)
                            ->later(now()->addSeconds(2), new OrderInvoice($order, $userEmail));
                        Log::info("Order invoice email queued for user: {$userEmail} for order #{$order->order_id}");
                    } else {
                        // Send directly with delay to avoid Mailtrap rate limiting
                        sleep(1); // Wait 1 second before sending
                        Mail::to($userEmail)->send(new OrderInvoice($order, $userEmail));
                        Log::info("Order invoice email sent to user: {$userEmail} for order #{$order->order_id}");
                    }
                } catch (\Exception $e) {
                    Log::error("Failed to send invoice email to user: " . $e->getMessage());
                }
            } else {
                Log::warning("User email not found for order #{$order->order_id}. Username: {$order->username}");
            }
            
            // Send notification to admin
            $adminEmail = config('mail.admin_email') ?: config('mail.from.address');
            
            Log::info("Attempting to send admin notification. Admin email: {$adminEmail}, Queue mode: " . ($useQueue ? 'yes' : 'no'));
            
            if ($adminEmail) {
                try {
                    if ($useQueue) {
                        // Use queue with delay to avoid rate limiting
                        Mail::to($adminEmail)
                            ->later(now()->addSeconds(5), new OrderNotification($order));
                        Log::info("Order notification email queued for admin: {$adminEmail} for order #{$order->order_id}");
                    } else {
                        // Send directly with delay to avoid Mailtrap rate limiting
                        // Wait longer to ensure we don't hit rate limits (Mailtrap allows 2 emails/second)
                        sleep(3); // Wait 3 seconds after user email before sending admin email
                        Mail::to($adminEmail)->send(new OrderNotification($order));
                        Log::info("Order notification email sent to admin: {$adminEmail} for order #{$order->order_id}");
                    }
                } catch (\Exception $e) {
                    Log::error("Failed to send notification email to admin: " . $e->getMessage());
                }
            } else {
                Log::warning("Admin email not configured. Order notification not sent for order #{$order->order_id}");
            }
            
        } catch (\Exception $e) {
            Log::error("Error sending order emails for order #{$order->order_id}: " . $e->getMessage());
        }
    }
}



<?php

namespace App\Http\Controllers\Business;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class BusinessController extends Controller
{
    public function dashboard()
    {
        $businessId = session('business_id');
        $business = \App\Models\Business::find($businessId);
        session(['business_name' => $business->business_name ?? 'Business']);
        
        $totalProducts = Product::where('business_id', $businessId)->count();
        $pendingProducts = Product::where('business_id', $businessId)
            ->where('status', 'pending')
            ->count();
        
        $totalOrders = Order::whereHas('items.product', function($query) use ($businessId) {
            $query->where('business_id', $businessId);
        })->distinct()->count('order_id');
        
        // Total earnings from all orders (paid orders)
        $totalEarnings = OrderItem::whereHas('product', function($query) use ($businessId) {
            $query->where('business_id', $businessId);
        })
        ->whereHas('order', function($query) {
            $query->where('payment_status', 'paid');
        })
        ->selectRaw('SUM(price * quantity) as total')
        ->value('total') ?? 0;
        
        // Pending earnings (from pending payments)
        $pendingEarnings = OrderItem::whereHas('product', function($query) use ($businessId) {
            $query->where('business_id', $businessId);
        })
        ->whereHas('order', function($query) {
            $query->where('payment_status', 'pending');
        })
        ->selectRaw('SUM(price * quantity) as total')
        ->value('total') ?? 0;
        
        $recentProducts = Product::where('business_id', $businessId)
            ->latest('date')
            ->limit(5)
            ->get();
        
        return view('business.dashboard', compact(
            'totalProducts',
            'pendingProducts',
            'totalOrders',
            'totalEarnings',
            'pendingEarnings',
            'recentProducts'
        ));
    }

    public function viewProducts()
    {
        $businessId = session('business_id');
        $products = Product::where('business_id', $businessId)
            ->with(['category', 'brand'])
            ->latest()
            ->paginate(20);
        
        return view('business.products.index', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::all();
        $brands = Brand::all();
        return view('business.products.create', compact('categories', 'brands'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'product_title' => 'required|string|max:255',
            'product_description' => 'nullable|string',
            'product_keywords' => 'nullable|string',
            'category_id' => 'required|exists:categories,category_id',
            'brand_id' => 'required|exists:brands,brand_id',
            'product_price' => 'required|numeric|min:0',
            'product_image1' => 'required|image|max:2048',
            'product_image2' => 'nullable|image|max:2048',
            'product_image3' => 'nullable|image|max:2048',
        ]);

        $data = $request->only([
            'product_title', 'product_description', 'product_keywords',
            'category_id', 'brand_id', 'product_price'
        ]);

        $data['business_id'] = session('business_id');
        $data['status'] = 'pending';

        $product = Product::create($data);

        // Handle image uploads using Spatie Media Library
        if ($request->hasFile('product_image1')) {
            $product->addMediaFromRequest('product_image1')
                ->toMediaCollection('product_images');
        }
        if ($request->hasFile('product_image2')) {
            $product->addMediaFromRequest('product_image2')
                ->toMediaCollection('product_images');
        }
        if ($request->hasFile('product_image3')) {
            $product->addMediaFromRequest('product_image3')
                ->toMediaCollection('product_images');
        }

        // Refresh the product to ensure media is loaded
        $product->refresh();

        return redirect()->route('business.products.index')
            ->with('success', 'Product submitted for approval!');
    }

    public function editProduct($id)
    {
        $businessId = session('business_id');
        $product = Product::where('business_id', $businessId)->findOrFail($id);
        $categories = Category::all();
        $brands = Brand::all();
        
        return view('business.products.edit', compact('product', 'categories', 'brands'));
    }

    public function updateProduct(Request $request, $id)
    {
        $businessId = session('business_id');
        $product = Product::where('business_id', $businessId)->findOrFail($id);
        
        $request->validate([
            'product_title' => 'required|string|max:255',
            'product_description' => 'nullable|string',
            'product_keywords' => 'nullable|string',
            'category_id' => 'required|exists:categories,category_id',
            'brand_id' => 'required|exists:brands,brand_id',
            'product_price' => 'required|numeric|min:0',
            'product_image1' => 'nullable|image|max:2048',
            'product_image2' => 'nullable|image|max:2048',
            'product_image3' => 'nullable|image|max:2048',
        ]);

        $data = $request->only([
            'product_title', 'product_description', 'product_keywords',
            'category_id', 'brand_id', 'product_price'
        ]);

        // If product was approved, changing it requires re-approval
        if ($product->status === 'approved') {
            $data['status'] = 'pending';
        }

        $product->update($data);

        // Handle image uploads using Spatie Media Library
        // Replace existing images if new ones are uploaded
        if ($request->hasFile('product_image1')) {
            // Clear existing first image if it exists
            $firstMedia = $product->getMedia('product_images')->first();
            if ($firstMedia) {
                $firstMedia->delete();
            }
            $product->addMediaFromRequest('product_image1')
                ->toMediaCollection('product_images');
        }
        if ($request->hasFile('product_image2')) {
            // Get second image if it exists
            $mediaItems = $product->getMedia('product_images');
            if (isset($mediaItems[1])) {
                $mediaItems[1]->delete();
            }
            $product->addMediaFromRequest('product_image2')
                ->toMediaCollection('product_images');
        }
        if ($request->hasFile('product_image3')) {
            // Get third image if it exists
            $mediaItems = $product->getMedia('product_images');
            if (isset($mediaItems[2])) {
                $mediaItems[2]->delete();
            }
            $product->addMediaFromRequest('product_image3')
                ->toMediaCollection('product_images');
        }

        return redirect()->route('business.products.index')
            ->with('success', 'Product updated successfully!');
    }

    public function myOrders()
    {
        $businessId = session('business_id');
        
        $orders = Order::whereHas('items.product', function($query) use ($businessId) {
            $query->where('business_id', $businessId);
        })
        ->with(['items.product' => function($query) use ($businessId) {
            $query->where('business_id', $businessId);
        }])
        ->latest()
        ->paginate(20);
        
        return view('business.orders.index', compact('orders'));
    }

    public function reports(Request $request)
    {
        $businessId = session('business_id');
        $reportType = $request->get('type', 'sales');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        $data = [];
        
        switch ($reportType) {
            case 'sales':
                $query = Order::whereHas('items.product', function($q) use ($businessId) {
                    $q->where('business_id', $businessId);
                });
                
                if ($startDate && $endDate) {
                    $query->whereBetween('order_date', [$startDate, $endDate]);
                }
                
                // Calculate revenue from order items for this business only
                $orderIds = $query->pluck('order_id');
                $data['totalRevenue'] = OrderItem::whereIn('order_id', $orderIds)
                    ->whereHas('product', function($q) use ($businessId) {
                        $q->where('business_id', $businessId);
                    })
                    ->selectRaw('SUM(price * quantity) as total')
                    ->value('total') ?? 0;
                
                $data['totalOrders'] = $query->distinct()->count('order_id');
                $data['averageOrderValue'] = $data['totalOrders'] > 0 ? $data['totalRevenue'] / $data['totalOrders'] : 0;
                
                $data['orders'] = $query->with(['items.product' => function($q) use ($businessId) {
                    $q->where('business_id', $businessId);
                }])->latest('order_date')->paginate(20);
                break;
                
            case 'products':
                $query = OrderItem::with('product')
                    ->whereHas('product', function($q) use ($businessId) {
                        $q->where('business_id', $businessId);
                    })
                    ->selectRaw('product_id, SUM(quantity) as total_quantity, SUM(price * quantity) as total_revenue')
                    ->groupBy('product_id');
                
                if ($startDate && $endDate) {
                    $query->whereHas('order', function($q) use ($startDate, $endDate) {
                        $q->whereBetween('order_date', [$startDate, $endDate]);
                    });
                }
                
                $data['topProducts'] = $query->orderByDesc('total_quantity')->limit(20)->get();
                break;
                
            case 'customers':
                $orderQuery = Order::whereHas('items.product', function($q) use ($businessId) {
                    $q->where('business_id', $businessId);
                });
                
                if ($startDate && $endDate) {
                    $orderQuery->whereBetween('order_date', [$startDate, $endDate]);
                }
                
                $orderIds = $orderQuery->pluck('order_id');
                
                // Get customers with their order counts and total spent
                $customers = Order::whereIn('order_id', $orderIds)
                    ->select('username')
                    ->distinct()
                    ->get()
                    ->map(function($order) use ($businessId, $orderIds) {
                        $customerOrders = Order::where('username', $order->username)
                            ->whereIn('order_id', $orderIds)
                            ->pluck('order_id');
                        
                        $totalSpent = OrderItem::whereIn('order_id', $customerOrders)
                            ->whereHas('product', function($q) use ($businessId) {
                                $q->where('business_id', $businessId);
                            })
                            ->selectRaw('SUM(price * quantity) as total')
                            ->value('total') ?? 0;
                        
                        return (object)[
                            'username' => $order->username,
                            'order_count' => $customerOrders->count(),
                            'total_spent' => $totalSpent
                        ];
                    })
                    ->sortByDesc('total_spent')
                    ->take(20)
                    ->values();
                
                $data['topCustomers'] = $customers;
                break;
                
            case 'payments':
                $orderQuery = Order::whereHas('items.product', function($q) use ($businessId) {
                    $q->where('business_id', $businessId);
                });
                
                $orderIds = $orderQuery->pluck('order_id');
                
                // Payment Status Breakdown
                $paymentStatuses = Order::whereIn('order_id', $orderIds)
                    ->select('payment_status')
                    ->distinct()
                    ->get()
                    ->map(function($order) use ($businessId, $orderIds) {
                        $statusOrders = Order::where('payment_status', $order->payment_status)
                            ->whereIn('order_id', $orderIds)
                            ->pluck('order_id');
                        
                        $total = OrderItem::whereIn('order_id', $statusOrders)
                            ->whereHas('product', function($q) use ($businessId) {
                                $q->where('business_id', $businessId);
                            })
                            ->selectRaw('SUM(price * quantity) as total')
                            ->value('total') ?? 0;
                        
                        return (object)[
                            'payment_status' => $order->payment_status,
                            'count' => $statusOrders->count(),
                            'total' => $total
                        ];
                    });
                
                $data['paymentStatus'] = $paymentStatuses;
                
                // Payment Method Breakdown
                $paymentMethods = Order::whereIn('order_id', $orderIds)
                    ->select('payment_method')
                    ->distinct()
                    ->get()
                    ->map(function($order) use ($businessId, $orderIds) {
                        $methodOrders = Order::where('payment_method', $order->payment_method)
                            ->whereIn('order_id', $orderIds)
                            ->pluck('order_id');
                        
                        $total = OrderItem::whereIn('order_id', $methodOrders)
                            ->whereHas('product', function($q) use ($businessId) {
                                $q->where('business_id', $businessId);
                            })
                            ->selectRaw('SUM(price * quantity) as total')
                            ->value('total') ?? 0;
                        
                        return (object)[
                            'payment_method' => $order->payment_method,
                            'count' => $methodOrders->count(),
                            'total' => $total
                        ];
                    });
                
                $data['paymentMethod'] = $paymentMethods;
                break;
                
            case 'orders':
                $orderQuery = Order::whereHas('items.product', function($q) use ($businessId) {
                    $q->where('business_id', $businessId);
                });
                
                if ($startDate && $endDate) {
                    $orderQuery->whereBetween('order_date', [$startDate, $endDate]);
                }
                
                $orderIds = $orderQuery->pluck('order_id');
                
                // Order Status Breakdown
                $orderStatuses = Order::whereIn('order_id', $orderIds)
                    ->select('status')
                    ->distinct()
                    ->get()
                    ->map(function($order) use ($businessId, $orderIds) {
                        $statusOrders = Order::where('status', $order->status)
                            ->whereIn('order_id', $orderIds)
                            ->pluck('order_id');
                        
                        $total = OrderItem::whereIn('order_id', $statusOrders)
                            ->whereHas('product', function($q) use ($businessId) {
                                $q->where('business_id', $businessId);
                            })
                            ->selectRaw('SUM(price * quantity) as total')
                            ->value('total') ?? 0;
                        
                        return (object)[
                            'status' => $order->status,
                            'count' => $statusOrders->count(),
                            'total' => $total
                        ];
                    });
                
                $data['orderStatus'] = $orderStatuses;
                
                $ordersQuery = Order::whereIn('order_id', $orderIds)
                    ->with(['items.product' => function($q) use ($businessId) {
                        $q->where('business_id', $businessId);
                    }]);
                
                $data['orders'] = $ordersQuery->latest('order_date')->paginate(20);
                break;
        }
        
        return view('business.reports.index', compact('reportType', 'data', 'startDate', 'endDate'));
    }
}


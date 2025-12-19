<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Business;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalBusinesses = Business::count();
        $totalProducts = Product::count();
        $totalPendingProducts = Product::where('status', 'pending')->count();
        $totalOrders = Order::count();
        $totalSales = Order::sum('total');
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'totalBusinesses',
            'totalProducts',
            'totalPendingProducts',
            'totalOrders',
            'totalSales'
        ));
    }

    public function viewProducts()
    {
        $products = Product::with(['category', 'brand', 'business'])->latest()->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function pendingProducts()
    {
        $products = Product::with(['category', 'brand', 'business'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);
        return view('admin.products.pending', compact('products'));
    }

    public function approveProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->status = 'approved';
        $product->save();
        
        return redirect()->back()->with('success', 'Product approved successfully!');
    }

    public function rejectProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->status = 'rejected';
        $product->save();
        
        return redirect()->back()->with('success', 'Product rejected!');
    }

    public function viewUsers()
    {
        $users = User::latest()->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function deleteUser($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'User deleted successfully!');
    }

    public function viewBusinesses()
    {
        $businesses = Business::latest()->paginate(20);
        return view('admin.businesses.index', compact('businesses'));
    }

    public function approveBusiness($id)
    {
        $business = Business::findOrFail($id);
        $business->status = 'approved';
        $business->save();
        
        return redirect()->back()->with('success', 'Business approved successfully!');
    }

    public function rejectBusiness($id)
    {
        $business = Business::findOrFail($id);
        $business->status = 'rejected';
        $business->save();
        
        return redirect()->back()->with('success', 'Business rejected!');
    }

    public function deleteBusiness($id)
    {
        Business::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Business deleted successfully!');
    }

    public function viewOrders()
    {
        $orders = Order::with('items.product')->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function showOrder($id)
    {
        $order = Order::with('items.product')->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Pending,Processing,Completed,Cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return redirect()->route('admin.orders.show', $id)
            ->with('success', 'Order status updated successfully!');
    }

    public function viewCategories()
    {
        $categories = Category::withCount('products')->latest()->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function viewBrands()
    {
        $brands = Brand::withCount('products')->latest()->paginate(20);
        return view('admin.brands.index', compact('brands'));
    }

    public function reports(Request $request)
    {
        $reportType = $request->get('type', 'sales');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        
        $data = [];
        
        switch ($reportType) {
            case 'sales':
                $query = Order::query();
                if ($startDate && $endDate) {
                    $query->whereBetween('order_date', [$startDate, $endDate]);
                }
                $data['totalRevenue'] = $query->sum('total');
                $data['totalOrders'] = $query->count();
                $data['averageOrderValue'] = $data['totalOrders'] > 0 ? $data['totalRevenue'] / $data['totalOrders'] : 0;
                $data['orders'] = $query->with('items.product')->latest('order_date')->paginate(20);
                break;
                
            case 'products':
                $query = OrderItem::with('product')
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
                $query = Order::selectRaw('username, COUNT(*) as order_count, SUM(total) as total_spent')
                    ->groupBy('username')
                    ->orderByDesc('total_spent');
                
                if ($startDate && $endDate) {
                    $query->whereBetween('order_date', [$startDate, $endDate]);
                }
                
                $data['topCustomers'] = $query->limit(20)->get();
                break;
                
            case 'businesses':
                $query = Business::withCount(['products' => function($q) {
                    $q->where('status', 'approved');
                }])
                ->with(['products' => function($q) {
                    $q->where('status', 'approved');
                }]);
                
                $data['businesses'] = $query->latest()->get();
                
                // Calculate revenue per business
                foreach ($data['businesses'] as $business) {
                    $business->total_revenue = OrderItem::whereHas('product', function($q) use ($business) {
                        $q->where('business_id', $business->business_id);
                    })->whereHas('order', function($q) use ($startDate, $endDate) {
                        if ($startDate && $endDate) {
                            $q->whereBetween('order_date', [$startDate, $endDate]);
                        }
                    })->get()->sum(function($item) {
                        return $item->price * $item->quantity;
                    });
                }
                break;
                
            case 'payments':
                $data['paymentStatus'] = Order::selectRaw('payment_status, COUNT(*) as count, SUM(total) as total')
                    ->groupBy('payment_status')
                    ->get();
                    
                $data['paymentMethod'] = Order::selectRaw('payment_method, COUNT(*) as count, SUM(total) as total')
                    ->groupBy('payment_method')
                    ->get();
                break;
                
            case 'orders':
                $data['orderStatus'] = Order::selectRaw('status, COUNT(*) as count, SUM(total) as total')
                    ->groupBy('status')
                    ->get();
                    
                $query = Order::with('items.product');
                if ($startDate && $endDate) {
                    $query->whereBetween('order_date', [$startDate, $endDate]);
                }
                $data['orders'] = $query->latest('order_date')->paginate(20);
                break;
        }
        
        return view('admin.reports.index', compact('reportType', 'data', 'startDate', 'endDate'));
    }
}



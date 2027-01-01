<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use App\Models\category;
use App\Models\brand;
use App\Models\size;
use App\Models\order;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Calculate percentage growth rate between current and previous period values.
     */
    private function calculateGrowthRate(float $current, float $previous): float
    {
        if ($previous == 0.0) {
            return $current > 0 ? 100.0 : 0.0;
        }

        return round((($current - $previous) / $previous) * 100, 1);
    }

    public function home() {
        $total_product = product::all();

        $now = Carbon::now();
        $startOfThisMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $endOfLastMonth = $now->copy()->subMonthNoOverflow()->endOfMonth();

        // Revenue stats (excluding cancelled orders)
        $totalRevenue = (float) order::where('status', '!=', 'cancelled')->sum('grand_total');
        $thisMonthRevenue = (float) order::where('status', '!=', 'cancelled')->where('created_at', '>=', $startOfThisMonth)->sum('grand_total');
        $lastMonthRevenue = (float) order::where('status', '!=', 'cancelled')->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->sum('grand_total');
        $revenueChange = $this->calculateGrowthRate($thisMonthRevenue, $lastMonthRevenue);

        // Order stats 
        $totalOrders = order::count();
        $thisMonthOrders = order::where('created_at', '>=', $startOfThisMonth)->count();
        $lastMonthOrders = order::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $ordersChange = $this->calculateGrowthRate($thisMonthOrders, $lastMonthOrders);

        // Customer stats
        $totalCustomers = User::count();
        $thisMonthCustomers = User::where('created_at', '>=', $startOfThisMonth)->count();
        $lastMonthCustomers = User::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->count();
        $customersChange = $this->calculateGrowthRate($thisMonthCustomers, $lastMonthCustomers);

        // Conversion rate stats
        $totalViews = (int) product::sum('views');
        $buyingCustomers = order::where('status', '!=', 'cancelled')->distinct('user_id')->count('user_id');

        if ($totalViews > 0) {
            $conversionRate = round(($totalOrders / $totalViews) * 100, 1);
        } elseif ($totalCustomers > 0) {
            $conversionRate = round(($buyingCustomers / $totalCustomers) * 100, 1);
        } else {
            $conversionRate = 0.0;
        }

        $thisMonthBuyers = order::where('status', '!=', 'cancelled')->where('created_at', '>=', $startOfThisMonth)->distinct('user_id')->count('user_id');
        $lastMonthBuyers = order::where('status', '!=', 'cancelled')->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->distinct('user_id')->count('user_id');
        $usersEndOfLastMonth = User::where('created_at', '<=', $endOfLastMonth)->count();

        $thisMonthConversionRate = $totalCustomers > 0 ? ($thisMonthBuyers / $totalCustomers) * 100 : 0.0;
        $lastMonthConversionRate = $usersEndOfLastMonth > 0 ? ($lastMonthBuyers / $usersEndOfLastMonth) * 100 : 0.0;
        $conversionChange = round($thisMonthConversionRate - $lastMonthConversionRate, 1);

        // Revenue trend for the last 6 months (excluding cancelled orders)
        $sixMonthsStart = $now->copy()->subMonthsNoOverflow(5)->startOfMonth();
        $recentRevenueOrders = order::where('status', '!=', 'cancelled')->where('created_at', '>=', $sixMonthsStart)->get(['grand_total', 'created_at']);

        $revenueByMonth = [];
        foreach ($recentRevenueOrders as $recentOrder) {
            if ($recentOrder->created_at) {
                $monthKey = $recentOrder->created_at->format('Y-m');
                $revenueByMonth[$monthKey] = ($revenueByMonth[$monthKey] ?? 0.0) + (float) $recentOrder->grand_total;
            }
        }

        $revenueTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $monthDate = $now->copy()->subMonthsNoOverflow($i);
            $monthKey = $monthDate->format('Y-m');
            $revenueTrend[] = [
                'label' => $monthDate->format('M'),
                'amount' => round($revenueByMonth[$monthKey] ?? 0.0, 2),
            ];
        }
        $maxMonthlyRevenue = max(1, collect($revenueTrend)->max('amount'));

        // Orders by status
        $statusCounts = order::selectRaw('status, COUNT(*) as count')->groupBy('status')->pluck('count', 'status');

        $statusDefinitions = [
            'delivered' => ['label' => 'Delivered', 'color' => '#00b377'],
            'shipped' => ['label' => 'Shipped', 'color' => 'var(--accent-alt)'],
            'processing' => ['label' => 'Processing', 'color' => '#ff9800'],
            'pending' => ['label' => 'Pending', 'color' => 'var(--accent)'],
            'cancelled' => ['label' => 'Cancelled', 'color' => '#ff6464'],
        ];

        $ordersByStatus = [];
        foreach ($statusDefinitions as $statusKey => $meta) {
            $count = (int) ($statusCounts[$statusKey] ?? 0);
            $ordersByStatus[] = [
                'key' => $statusKey,
                'label' => $meta['label'],
                'color' => $meta['color'],
                'count' => $count,
                'percent' => $totalOrders > 0 ? round(($count / $totalOrders) * 100, 1) : 0.0,
            ];
        }

        // Top products by sold_count
        $topProducts = product::orderByDesc('sold_count')->orderByDesc('rating')->take(5)->get(['id', 'name', 'sold_count']);
        $maxProductSold = max(1, (int) $topProducts->max('sold_count'));

        // Recent orders
        $recentOrders = order::with(['user', 'address'])->latest()->take(5)->get();

        return view("dashboard.home", compact(
            "total_product",
            "totalRevenue",
            "revenueChange",
            "totalOrders",
            "ordersChange",
            "totalCustomers",
            "customersChange",
            "conversionRate",
            "conversionChange",
            "revenueTrend",
            "maxMonthlyRevenue",
            "ordersByStatus",
            "topProducts",
            "maxProductSold",
            "recentOrders"
        ));
    }

    public function orders(Request $request) {
        $query = order::with(['user', 'address', 'items'])->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $status = strtolower(trim($request->status));
            if ($status === 'confirmed') {
                $query->whereIn('status', ['pending', 'confirmed']);
            } else {
                $query->where('status', $status);
            }
        }

        if ($request->filled('date') && $request->date !== 'all') {
            $dateFilter = $request->date;
            if ($dateFilter === 'today') {
                $query->whereDate('created_at', Carbon::today());
            } elseif ($dateFilter === '7days') {
                $query->where('created_at', '>=', Carbon::now()->subDays(7)->startOfDay());
            } elseif ($dateFilter === '30days') {
                $query->where('created_at', '>=', Carbon::now()->subDays(30)->startOfDay());
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $numericId = preg_replace('/^#?ORD-\d{4}-0*/i', '', $search);
            $query->where(function ($q) use ($search, $numericId) {
                if (is_numeric($numericId) && $numericId !== '') {
                    $q->where('id', (int) $numericId);
                }
                $q->orWhere('id', 'like', '%' . $search . '%')
                    ->orWhereHas('address', function ($aq) use ($search) {
                        $aq->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        $orders = $query->get();

        return view("dashboard.order", compact("orders"));
    }

    public function orderDetail(Request $request) {
        $orderId = $request->query('id') ?? $request->query('order_id');

        $orderQuery = order::with(['user', 'address', 'items.product.size', 'items.product.brand', 'items.product.category']);

        if ($orderId) {
            $order = $orderQuery->findOrFail($orderId);
        } elseif ($request->filled('product_id')) {
            $productId = $request->query('product_id');
            $order = $orderQuery->whereHas('items', function ($q) use ($productId) {
                $q->where('product_id', $productId);
            })->latest()->firstOrFail();
        } else {
            $order = $orderQuery->latest()->firstOrFail();
        }

        $customerOrderCount = order::where('user_id', $order->user_id)->count();
        $customerTotalSpent = (float) order::where('user_id', $order->user_id)->where('status', '!=', 'cancelled')->sum('grand_total');

        return view("dashboard.order-detail", compact("order", "customerOrderCount", "customerTotalSpent"));
    }

    public function orderUpdateStatus(Request $request, $id) {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order = order::findOrFail($id);
        $order->status = $validated['status'];
        $order->save();

        $order->items()->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    public function productAdd() {
        $categories = category::all();
        $brands = brand::all();
        $sizes = size::all();
        return view("dashboard.product-add", compact("categories", "brands", "sizes"));
    }

    public function productStore(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'size_id' => 'nullable|exists:sizes,id',
            'image' => 'nullable',
            'status' => 'required|in:active,draft,inactive',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('photo');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $validated['image'] = $imageName;
        }

        product::create($validated);

        return redirect()->route('dashboard.product')->with('success', 'Product created successfully!');
    }

    public function productEdit($id) {
        $product = product::findOrFail($id);
        $categories = category::all();
        $brands = brand::all();
        $sizes = size::all();
        return view("dashboard.product-detail", compact("product", "categories", "brands", "sizes"));
    }

    public function productUpdate(Request $request, $id) {
        $product = product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'size_id' => 'nullable|exists:sizes,id',
            'image' => 'nullable',
            'status' => 'required|in:active,draft,inactive',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $destinationPath = public_path('photo');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
            $image->move($destinationPath, $imageName);
            $validated['image'] = $imageName;
        }

        $product->update($validated);

        return redirect()->back()->with('success', 'Product details updated successfully!');
    }
}

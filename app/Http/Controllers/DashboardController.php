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

        return view("dashboard.home", compact("total_product", "totalRevenue", "revenueChange", "totalOrders", "ordersChange", "totalCustomers", "customersChange", "conversionRate", "conversionChange"));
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

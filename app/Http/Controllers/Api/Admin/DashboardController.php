<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\RefundRequest;
use App\Models\Shop;
use App\Models\Ticket;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        if (!$user || !in_array($user->user_type, ['admin', 'staff'], true)) {
            return response()->json(['result' => false, 'message' => 'Unauthorized'], 403);
        }

        $admin = User::where('user_type', 'admin')->first();
        $adminId = $admin?->id;

        $topCustomers = User::select('users.id', 'users.name', 'users.avatar_original', DB::raw('SUM(grand_total) as total'))
            ->join('orders', 'orders.user_id', '=', 'users.id')
            ->groupBy('orders.user_id', 'users.id', 'users.name', 'users.avatar_original')
            ->where('users.user_type', 'customer')
            ->orderBy('total', 'desc')
            ->limit(6)
            ->get()
            ->map(fn ($u) => [
                'id' => $u->id,
                'name' => $u->name,
                'avatar' => uploaded_asset($u->avatar_original),
                'total' => (float) $u->total,
            ]);

        $topCategories = Product::select('categories.name', 'categories.id', DB::raw('SUM(grand_total) as total'))
            ->leftJoin('order_details', 'order_details.product_id', '=', 'products.id')
            ->leftJoin('orders', 'orders.id', '=', 'order_details.order_id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->where('orders.delivery_status', '!=', 'cancelled')
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('total', 'desc')
            ->limit(3)
            ->get()
            ->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name ?: 'Not Found',
                'total' => (float) $c->total,
                'total_formatted' => single_price($c->total),
            ]);

        $topBrands = Product::select('brands.name', 'brands.id', 'brands.logo', DB::raw('SUM(grand_total) as total'))
            ->leftJoin('order_details', 'order_details.product_id', '=', 'products.id')
            ->leftJoin('orders', 'orders.id', '=', 'order_details.order_id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->where('orders.delivery_status', '!=', 'cancelled')
            ->groupBy('brands.id', 'brands.name', 'brands.logo')
            ->orderBy('total', 'desc')
            ->limit(3)
            ->get()
            ->map(fn ($b) => [
                'id' => $b->id,
                'name' => $b->name ?: 'Not Found',
                'logo' => uploaded_asset($b->logo),
                'total' => (float) $b->total,
                'total_formatted' => single_price($b->total),
            ]);

        $inhouseTopCategories = Order::select('categories.id', 'categories.name', 'categories.cover_image', DB::raw('SUM(order_details.price + order_details.tax) as total'))
            ->leftJoin('order_details', 'orders.id', '=', 'order_details.order_id')
            ->leftJoin('products', 'order_details.product_id', '=', 'products.id')
            ->leftJoin('categories', 'products.category_id', '=', 'categories.id')
            ->where('orders.delivery_status', '!=', 'cancelled')
            ->where('products.added_by', 'admin')
            ->groupBy('categories.id', 'categories.name', 'categories.cover_image')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get()
            ->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name ?: 'Not Found',
                'image' => uploaded_asset($c->cover_image),
                'total' => (float) $c->total,
                'total_formatted' => single_price($c->total),
            ]);

        $inhouseTopBrands = Order::select('brands.id', 'brands.name', 'brands.logo', DB::raw('SUM(order_details.price + order_details.tax) as total'))
            ->leftJoin('order_details', 'orders.id', '=', 'order_details.order_id')
            ->leftJoin('products', 'order_details.product_id', '=', 'products.id')
            ->leftJoin('brands', 'products.brand_id', '=', 'brands.id')
            ->where('orders.delivery_status', '!=', 'cancelled')
            ->where('products.added_by', 'admin')
            ->groupBy('brands.id', 'brands.name', 'brands.logo')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get()
            ->map(fn ($b) => [
                'id' => $b->id,
                'name' => $b->name ?: 'Not Found',
                'logo' => uploaded_asset($b->logo),
                'total' => (float) $b->total,
                'total_formatted' => single_price($b->total),
            ]);

        $salesStatRaw = Order::select(DB::raw('SUM(grand_total) as total'), DB::raw('DATE_FORMAT(orders.created_at, "%b") AS month'), DB::raw('MONTH(orders.created_at) as month_num'))
            ->leftJoin('users', 'orders.seller_id', '=', 'users.id')
            ->where(function ($q) {
                $q->where('users.user_type', 'admin')->orWhereNull('users.user_type');
            })
            ->where('orders.delivery_status', '!=', 'cancelled')
            ->whereYear('orders.created_at', Carbon::now()->year)
            ->groupBy('month', 'month_num')
            ->orderBy('month_num')
            ->get();

        $adminSaleThisMonth = (float) Order::where('delivery_status', '!=', 'cancelled')
            ->whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->when($adminId, fn ($q) => $q->where('seller_id', $adminId))
            ->sum('grand_total');

        $sellerSaleThisMonth = (float) Order::query()
            ->leftJoin('users', 'orders.seller_id', '=', 'users.id')
            ->where('users.user_type', 'seller')
            ->where('orders.delivery_status', '!=', 'cancelled')
            ->whereYear('orders.created_at', Carbon::now()->year)
            ->whereMonth('orders.created_at', Carbon::now()->month)
            ->sum('orders.grand_total');

        $totalSale = (float) Order::where('delivery_status', '!=', 'cancelled')->sum('grand_total');
        $saleThisMonth = (float) Order::where('delivery_status', '!=', 'cancelled')
            ->whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->sum('grand_total');

        $saleToday = (float) Order::where('delivery_status', '!=', 'cancelled')
            ->whereDate('created_at', Carbon::today())
            ->sum('grand_total');

        $ordersToday = Order::whereDate('created_at', Carbon::today())->count();
        $unpaidOrders = Order::where('payment_status', 'unpaid')->where('delivery_status', '!=', 'cancelled')->count();
        $deliveredOrders = Order::where('delivery_status', 'delivered')->count();
        $cancelledOrders = Order::where('delivery_status', 'cancelled')->count();
        $pendingRefunds = RefundRequest::where('refund_status', 0)->count();
        $openTickets = Ticket::whereNotIn('status', ['solved', 'closed'])->count();
        $pendingSellers = Shop::where(function ($q) {
            $q->where('verification_status', 0)->orWhere('registration_approval', 0);
        })->count();

        return response()->json([
            'result' => true,
            'data' => [
                'total_customers' => User::where('user_type', 'customer')->whereNotNull('email_verified_at')->count(),
                'top_customers' => $topCustomers,
                'total_products' => Product::where('approved', 1)->where('published', 1)->count(),
                'total_inhouse_products' => Product::where('approved', 1)->where('published', 1)->where('added_by', 'admin')->count(),
                'total_sellers_products' => Product::where('approved', 1)->where('published', 1)->where('added_by', '!=', 'admin')->count(),
                'total_categories' => Category::count(),
                'top_categories' => $topCategories,
                'total_brands' => Brand::count(),
                'top_brands' => $topBrands,
                'total_sale' => $totalSale,
                'total_sale_short' => $this->numberFormatShort($totalSale),
                'sale_this_month' => $saleThisMonth,
                'sale_this_month_formatted' => single_price($saleThisMonth),
                'admin_sale_this_month' => $adminSaleThisMonth,
                'admin_sale_this_month_formatted' => single_price($adminSaleThisMonth),
                'seller_sale_this_month' => $sellerSaleThisMonth,
                'seller_sale_this_month_formatted' => single_price($sellerSaleThisMonth),
                'sales_stat' => $salesStatRaw->map(fn ($r) => [
                    'month' => $r->month,
                    'total' => (float) $r->total,
                ]),
                'total_order' => Order::count(),
                'total_placed_order' => Order::where('delivery_status', '!=', 'cancelled')->count(),
                'total_pending_order' => Order::where('delivery_status', 'pending')->count(),
                'total_confirmed_order' => Order::where('delivery_status', 'confirmed')->count(),
                'total_picked_up_order' => Order::where('delivery_status', 'picked_up')->count(),
                'total_shipped_order' => Order::where('delivery_status', 'on_the_way')->count(),
                'total_delivered_order' => $deliveredOrders,
                'total_cancelled_order' => $cancelledOrders,
                'orders_today' => $ordersToday,
                'unpaid_orders' => $unpaidOrders,
                'pending_refunds' => $pendingRefunds,
                'open_tickets' => $openTickets,
                'pending_sellers' => $pendingSellers,
                'inhouse_top_categories' => $inhouseTopCategories,
                'inhouse_top_brands' => $inhouseTopBrands,
                'total_sellers' => User::where('user_type', 'seller')->whereNotNull('email_verified_at')->count(),
                'recent_orders' => Order::latest()->take(12)->get(['id', 'code', 'user_id', 'grand_total', 'payment_status', 'delivery_status', 'created_at']),
                // backwards-compatible keys used by older React dashboard
                'counts' => [
                    'customers' => User::where('user_type', 'customer')->count(),
                    'products' => Product::where('approved', 1)->where('published', 1)->count(),
                    'categories' => Category::count(),
                    'brands' => Brand::count(),
                    'sellers' => Shop::count(),
                    'orders' => Order::count(),
                    'pending_orders' => Order::where('delivery_status', 'pending')->count(),
                    'unpaid_orders' => $unpaidOrders,
                    'pending_refunds' => $pendingRefunds,
                    'open_tickets' => $openTickets,
                    'pending_sellers' => $pendingSellers,
                    'orders_today' => $ordersToday,
                ],
                'sales' => [
                    'total' => $totalSale,
                    'today' => $saleToday,
                    'today_formatted' => single_price($saleToday),
                ],
            ],
        ]);
    }

    protected function numberFormatShort($n)
    {
        $n = (float) $n;
        if ($n >= 1000000) {
            return round($n / 1000000, 1) . 'M';
        }
        if ($n >= 1000) {
            return round($n / 1000, 1) . 'K';
        }

        return (string) round($n);
    }
}

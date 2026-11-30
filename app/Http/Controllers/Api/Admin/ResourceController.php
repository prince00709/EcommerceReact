<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Customer;
use App\Models\FlashDeal;
use App\Models\Order;
use App\Models\Product;
use App\Models\Role;
use App\Models\Shop;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    protected function assertAdmin(Request $request)
    {
        $user = $request->user();
        if (!$user || !in_array($user->user_type, ['admin', 'staff'], true)) {
            throw new \Illuminate\Http\Exceptions\HttpResponseException(
                response()->json(['result' => false, 'message' => 'Unauthorized'], 403)
            );
        }
        return $user;
    }

    public function products(Request $request)
    {
        $this->assertAdmin($request);
        $q = Product::query()->latest();
        if ($search = $request->query('search')) {
            $q->where('name', 'like', "%{$search}%")->orWhere('barcode', 'like', "%{$search}%");
        }
        $items = $q->paginate((int) $request->query('per_page', 15));

        return response()->json(['result' => true, 'data' => $items]);
    }

    public function productShow(Request $request, $id)
    {
        $this->assertAdmin($request);
        $product = Product::with(['stocks', 'taxes', 'product_translations'])->findOrFail($id);
        return response()->json(['result' => true, 'data' => $product]);
    }

    public function productUpdateStatus(Request $request, $id)
    {
        $this->assertAdmin($request);
        $product = Product::findOrFail($id);
        if ($request->has('published')) {
            $product->published = (int) $request->published;
        }
        if ($request->has('approved')) {
            $product->approved = (int) $request->approved;
        }
        if ($request->has('featured')) {
            $product->featured = (int) $request->featured;
        }
        $product->save();
        return response()->json(['result' => true, 'data' => $product, 'message' => 'Updated']);
    }

    public function categories(Request $request)
    {
        $this->assertAdmin($request);
        $items = Category::orderBy('order_level', 'desc')->paginate((int) $request->query('per_page', 50));
        return response()->json(['result' => true, 'data' => $items]);
    }

    public function brands(Request $request)
    {
        $this->assertAdmin($request);
        $items = Brand::latest()->paginate((int) $request->query('per_page', 50));
        return response()->json(['result' => true, 'data' => $items]);
    }

    public function orders(Request $request)
    {
        $this->assertAdmin($request);
        $q = Order::with('user')->latest();
        if ($status = $request->query('delivery_status')) {
            $q->where('delivery_status', $status);
        }
        if ($payment = $request->query('payment_status')) {
            $q->where('payment_status', $payment);
        }
        if ($search = $request->query('search')) {
            $q->where('code', 'like', "%{$search}%");
        }
        return response()->json(['result' => true, 'data' => $q->paginate((int) $request->query('per_page', 15))]);
    }

    public function orderShow(Request $request, $id)
    {
        $this->assertAdmin($request);
        $order = Order::with(['orderDetails.product', 'user'])->findOrFail($id);
        return response()->json(['result' => true, 'data' => $order]);
    }

    public function orderUpdate(Request $request, $id)
    {
        $this->assertAdmin($request);
        $order = Order::findOrFail($id);
        if ($request->filled('delivery_status')) {
            $order->delivery_status = $request->delivery_status;
        }
        if ($request->filled('payment_status')) {
            $order->payment_status = $request->payment_status;
        }
        $order->save();
        return response()->json(['result' => true, 'data' => $order, 'message' => 'Order updated']);
    }

    public function customers(Request $request)
    {
        $this->assertAdmin($request);
        $q = User::where('user_type', 'customer')->latest();
        if ($search = $request->query('search')) {
            $q->where(function ($qq) use ($search) {
                $qq->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        return response()->json(['result' => true, 'data' => $q->paginate((int) $request->query('per_page', 15))]);
    }

    public function sellers(Request $request)
    {
        $this->assertAdmin($request);
        $q = Shop::with('user')->latest();
        if ($search = $request->query('search')) {
            $q->where('name', 'like', "%{$search}%");
        }
        return response()->json(['result' => true, 'data' => $q->paginate((int) $request->query('per_page', 15))]);
    }

    public function marketingCoupons(Request $request)
    {
        $this->assertAdmin($request);
        return response()->json(['result' => true, 'data' => Coupon::latest()->paginate(20)]);
    }

    public function marketingFlashDeals(Request $request)
    {
        $this->assertAdmin($request);
        return response()->json(['result' => true, 'data' => FlashDeal::latest()->paginate(20)]);
    }

    public function staff(Request $request)
    {
        $this->assertAdmin($request);
        $staff = Staff::with('user')->latest()->paginate(20);
        return response()->json(['result' => true, 'data' => $staff]);
    }

    public function roles(Request $request)
    {
        $this->assertAdmin($request);
        return response()->json(['result' => true, 'data' => Role::with('permissions')->get()]);
    }

    public function reports(Request $request)
    {
        $this->assertAdmin($request);
        return response()->json([
            'result' => true,
            'data' => [
                'in_house_sales' => Order::where('seller_id', optional(User::where('user_type', 'admin')->first())->id ?? 0)->sum('grand_total'),
                'seller_sales' => Order::where('seller_id', '!=', optional(User::where('user_type', 'admin')->first())->id ?? 0)->sum('grand_total'),
                'products_stock' => Product::sum('current_stock'),
                'orders_by_status' => Order::selectRaw('delivery_status, count(*) as total')->groupBy('delivery_status')->pluck('total', 'delivery_status'),
            ],
        ]);
    }

    public function settings(Request $request)
    {
        $this->assertAdmin($request);
        $types = $request->query('types');
        $q = \App\Models\BusinessSetting::query();
        if ($types) {
            $list = is_array($types) ? $types : explode(',', $types);
            $q->whereIn('type', $list);
        }
        return response()->json(['result' => true, 'data' => $q->pluck('value', 'type')]);
    }

    public function settingsUpdate(Request $request)
    {
        $this->assertAdmin($request);
        foreach ($request->except([]) as $type => $value) {
            if ($type === '_token') {
                continue;
            }
            $setting = \App\Models\BusinessSetting::firstOrNew(['type' => $type]);
            $setting->value = is_array($value) ? json_encode($value) : $value;
            $setting->save();
        }
        return response()->json(['result' => true, 'message' => 'Settings updated']);
    }
}

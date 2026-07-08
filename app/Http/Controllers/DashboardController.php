<?php

namespace App\Http\Controllers;

use App\Models\Dashboard;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    
    // GET /api/dashboard
    public function index(Request $request): JsonResponse {
        $shop = $request->user()->shop;
        abort_unless($shop, 404, 'Boutique introuvable.');
        $sid  = $shop->id;

        $revenueMonth = Order::where('shop_id',$sid)->where('status','livré')
            ->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)
            ->sum('total_amount');

        $revenuePrev = Order::where('shop_id',$sid)->where('status','livré')
            ->whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at',  now()->subMonth()->year)
            ->sum('total_amount');

        $changePct = $revenuePrev > 0
            ? round((($revenueMonth - $revenuePrev) / $revenuePrev) * 100, 1) : 0;

        $ordersWeek  = Order::where('shop_id',$sid)->where('created_at','>=',now()->subDays(7))->count();
        $outOfStock  = Product::where('shop_id',$sid)->where('stock',0)->where('is_active',true)->count();
        $lowStock    = Product::where('shop_id',$sid)->whereBetween('stock',[1,4])->where('is_active',true)->count();
        $newClients  = Order::where('shop_id',$sid)
            ->whereMonth('created_at',now()->month)->whereYear('created_at',now()->year)
            ->distinct('buyer_id')->count('buyer_id');

        $statusSummary = Order::where('shop_id',$sid)
            ->select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('status')->get();

        $recentOrders = Order::with('buyer:id,first_name,last_name')
            ->where('shop_id',$sid)->orderByDesc('created_at')->limit(10)->get();

        $lowStockProducts = Product::with('category:id,emoji')
            ->where('shop_id',$sid)->where('stock','<',10)->where('is_active',true)
            ->orderBy('stock')->limit(5)->get(['id','name','stock','category_id']);

        return $this->success([
            'shop' => ['id'=>$shop->id,'name'=>$shop->name],
            'kpi' => [
                'revenue_month'      => (float)$revenueMonth,
                'revenue_change_pct' => $changePct,
                'orders_week'        => $ordersWeek,
                'active_products'    => $shop->total_products,
                'out_of_stock'       => $outOfStock,
                'low_stock'          => $lowStock,
                'total_clients'      => $shop->total_clients,
                'new_clients_month'  => $newClients,
                'avg_rating'         => (float)$shop->avg_rating,
                'total_sales_all'    => (float)$shop->total_sales,
            ],
            'recent_orders'      => $recentOrders,
            'low_stock_products' => $lowStockProducts,
            'status_summary'     => $statusSummary,
        ]);
    }

    // GET /api/dashboard/stock
    public function stock(Request $request): JsonResponse {
        $shop = $request->user()->shop;
        abort_unless($shop, 404, 'Boutique introuvable.');

        $products = Product::with('category:id,emoji')
            ->where('shop_id',$shop->id)->where('is_active',true)
            ->orderBy('stock')->get()
            ->map(function($p) {
                $p->stock_status = match(true) {
                    $p->stock == 0  => 'out',
                    $p->stock <= 4  => 'critical',
                    $p->stock <= 9  => 'low',
                    default         => 'ok',
                };
                return $p;
            });

        return $this->success(['products' => $products]);
    }
}

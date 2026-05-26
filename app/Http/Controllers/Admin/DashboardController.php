<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller
{
 public function index()
 {
 $today = now()->toDateString();
 // Sales stats
 $totalSalesToday = DB::table('sales')->whereDate('sale_date', $today)->sum('total_amount');
 $totalLitersToday = DB::table('sales')->whereDate('sale_date', $today)->sum('quantity_liters');
 $transactionCountToday = DB::table('sales')->whereDate('sale_date', $today)->count();
 // Stock levels
 $stockLevels = DB::table('inventory')
 ->join('fuel_types', 'inventory.fuel_type_id', '=', 'fuel_types.id')
 ->select(
 'fuel_types.name as fuel_type',
 'inventory.current_stock_liters',
 'inventory.low_stock_threshold',
 DB::raw("CASE WHEN inventory.current_stock_liters <= inventory.low_stock_threshold THEN 'LOW' ELSE 'OK' END as stock_status")
 )
 ->get();
 $lowStockCount = $stockLevels->where('stock_status', 'LOW')->count();
 // Active staff
 $activeStaffCount = DB::table('users')->where('role', 'staff')->where('is_active', true)->count();
 // Recent sales
 $recentSales = DB::table('sales')
 ->join('fuel_types', 'sales.fuel_type_id', '=', 'fuel_types.id')
 ->join('users', 'sales.staff_id', '=', 'users.id')
 ->select(
 'sales.*',
 'fuel_types.name as fuel_name',
 DB::raw("CONCAT(users.first_name, ' ', users.last_name) as staff_name")
 )
 ->orderBy('sales.sale_date', 'desc')
 ->limit(6)
 ->get();
 // Recent activity logs
 $recentLogs = DB::table('activity_logs')
 ->orderBy('created_at', 'desc')
 ->limit(5)
 ->get();
 return view('admin.dashboard', compact(
 'totalSalesToday',
 'totalLitersToday',
 'transactionCountToday',
 'stockLevels',
 'lowStockCount',
 'activeStaffCount',
 'recentSales',
 'recentLogs'
 ));
 }
}
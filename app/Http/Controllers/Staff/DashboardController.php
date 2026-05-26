<?php
namespace App\Http\Controllers\Staff;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class DashboardController extends Controller
{
 public function index()
 {
 $staffId = Session::get('user_id');
 $today = now()->toDateString();
 // Today's sales for this staff
 $todaySales = DB::table('sales')
 ->join('fuel_types', 'sales.fuel_type_id', '=', 'fuel_types.id')
 ->where('sales.staff_id', $staffId)
 ->whereDate('sales.sale_date', $today)
 ->select(
 'sales.*',
 'fuel_types.name as fuel_name'
 )
 ->orderBy('sales.sale_date', 'desc')
 ->get();
 // Total sales amount today
 $totalSalesToday = DB::table('sales')
 ->where('staff_id', $staffId)
 ->whereDate('sale_date', $today)
 ->sum('total_amount');
 // Total liters today
 $totalLitersToday = DB::table('sales')
 ->where('staff_id', $staffId)
 ->whereDate('sale_date', $today)
 ->sum('quantity_liters');
 // Transaction count today
 $transactionCount = DB::table('sales')
 ->where('staff_id', $staffId)
 ->whereDate('sale_date', $today)
 ->count();
 // Stock levels from view
 $stockLevels = DB::table('inventory')
 ->join('fuel_types', 'inventory.fuel_type_id', '=', 'fuel_types.id')
 ->select(
 'fuel_types.name as fuel_type',
 'fuel_types.price_per_liter',
 'inventory.current_stock_liters',
 'inventory.low_stock_threshold',
 DB::raw("CASE WHEN inventory.current_stock_liters <= inventory.low_stock_threshold THEN 'LOW' ELSE 'OK' END as stock_status")
 )
 ->get();
 // Low stock items
 $lowStockItems = $stockLevels->where('stock_status', 'LOW');
 $lowStockCount = $lowStockItems->count();
 // Sales history (all time for this staff)
 $salesHistory = DB::table('sales')
 ->join('fuel_types', 'sales.fuel_type_id', '=', 'fuel_types.id')
 ->where('sales.staff_id', $staffId)
 ->select(
 'sales.*',
 'fuel_types.name as fuel_name'
 )
 ->orderBy('sales.sale_date', 'desc')
 ->limit(20)
 ->get();
 // Active fuel types
 $fuelTypes = DB::table('fuel_types')
 ->where('is_active', true)
 ->orderBy('name', 'asc')
 ->get();
 return view('staff.dashboard', compact(
 'todaySales',
 'totalSalesToday',
 'totalLitersToday',
 'transactionCount',
 'stockLevels',
 'lowStockItems',
 'lowStockCount',
 'salesHistory',
 'fuelTypes'
 ));
 }
}
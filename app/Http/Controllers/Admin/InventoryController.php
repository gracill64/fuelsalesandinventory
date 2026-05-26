<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class InventoryController extends Controller
{
 public function index()
 {
 $inventory = DB::table('inventory')
 ->join('fuel_types', 'inventory.fuel_type_id', '=', 'fuel_types.id')
 ->select(
 'inventory.*',
 'fuel_types.name as fuel_name',
 'fuel_types.price_per_liter',
 'fuel_types.is_active'
 )
 ->orderBy('inventory.id', 'asc')
 ->get();
 $totalTypes = $inventory->count();
 $totalStock = $inventory->sum('current_stock_liters');
 $sufficientCount = $inventory->filter(function ($item) {
 return $item->current_stock_liters > 2000;
 })->count();
 $lowStockCount = $inventory->filter(function ($item) {
 return $item->current_stock_liters > 500 && $item->current_stock_liters <= 2000;
 })->count();
 $criticalCount = $inventory->filter(function ($item) {
 return $item->current_stock_liters <= 500;
 })->count();
 return view('admin.inventory', compact(
 'inventory',
 'totalTypes',
 'totalStock',
 'sufficientCount',
 'lowStockCount',
 'criticalCount'
 ));
 }
}
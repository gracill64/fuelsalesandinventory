<?php
namespace App\Http\Controllers\Staff;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
class InventoryController extends Controller
{
 public function index()
 {
 $stockLevels = DB::table('inventory')
 ->join('fuel_types', 'inventory.fuel_type_id', '=', 'fuel_types.id')
 ->select(
 'fuel_types.name as fuel_type',
 'fuel_types.price_per_liter',
 'inventory.current_stock_liters',
 'inventory.low_stock_threshold',
 'inventory.last_updated',
 DB::raw("CASE WHEN inventory.current_stock_liters <= inventory.low_stock_threshold THEN 'LOW' ELSE 'OK' END as stock_status")
 )
 ->get();
 $lowStockItems = $stockLevels->where('stock_status', 'LOW');
 $fuelTypes = DB::table('fuel_types')->orderBy('name', 'asc')->get();
 return view('staff.inventory', compact('stockLevels', 'lowStockItems', 'fuelTypes'));
 }
}
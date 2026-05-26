<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
class SaleController extends Controller
{
 public function index()
 {
 $sales = DB::table('sales')
 ->join('fuel_types', 'sales.fuel_type_id', '=', 'fuel_types.id')
 ->join('users', 'sales.staff_id', '=', 'users.id')
 ->select(
 'sales.*',
 'fuel_types.name as fuel_name',
 DB::raw("CONCAT(users.first_name, ' ', users.last_name) as sold_by_name")
 )
 ->orderBy('sales.id', 'desc')
 ->get();
 $totalSales = $sales->count();
 $totalRevenue = $sales->sum('total_amount');
 $totalLiters = $sales->sum('quantity_liters');
 $today = Carbon::today();
 $todaySales = $sales->filter(function ($sale) use ($today) {
 return Carbon::parse($sale->sale_date)->isToday();
 })->count();
 $todayRevenue = $sales->filter(function ($sale) use ($today) {
 return Carbon::parse($sale->sale_date)->isToday();
 })->sum('total_amount');
 return view('admin.sales', compact(
 'sales',
 'totalSales',
 'totalRevenue',
 'totalLiters',
 'todaySales',
 'todayRevenue'
 ));
 }
 public function destroy(Request $request, $id)
 {
 $sale = DB::table('sales')->where('id', $id)->first();
 if (!$sale) {
 return response()->json(['success' => false, 'message' => 'Sale not found.'], 404);
 }
 // Return quantity to inventory
 $inventory = DB::table('inventory')->where('fuel_type_id', $sale->fuel_type_id)->first();
 if ($inventory) {
 DB::table('inventory')->where('fuel_type_id', $sale->fuel_type_id)->update([
 'current_stock_liters' => $inventory->current_stock_liters + $sale->quantity_liters,
 'updated_at' => now(),
 ]);
 }
 // Delete the sale
 DB::table('sales')->where('id', $id)->delete();
 // Log activity
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'deleted',
 'model_type' => 'Sale',
 'model_id' => $id,
 'old_values' => json_encode([
 'fuel_type_id' => $sale->fuel_type_id,
 'quantity_liters' => $sale->quantity_liters,
 'total_amount' => $sale->total_amount,
 ]),
 'new_values' => null,
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['success' => true, 'message' => 'Sale deleted! Quantity returned to inventory.']);
 }
}
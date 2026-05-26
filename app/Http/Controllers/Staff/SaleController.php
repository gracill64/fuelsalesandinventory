<?php
namespace App\Http\Controllers\Staff;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
class SaleController extends Controller
{
 public function index()
{
 $fuelTypes = DB::table('fuel_types')
 ->where('is_active', 1)
 ->orderBy('name', 'asc')
 ->get();
 $inventory = DB::table('inventory')->get();
 return view('staff.new-sale', compact('fuelTypes', 'inventory'));
}
 public function store(Request $request)
 {
 $request->validate([
 'fuel_type_id' => 'required|integer|exists:fuel_types,id',
 'quantity_liters' => 'required|numeric|min:0.01',
 'price_per_liter' => 'required|numeric|min:0',
 'total_amount' => 'required|numeric|min:0',
 'payment_method' => 'required|in:cash,card,gcash,paymaya',
 'transaction_ref' => 'nullable|string|max:100',
 ], [
 'fuel_type_id.required' => 'Please select a fuel type.',
 'fuel_type_id.exists' => 'Selected fuel type does not exist.',
 'quantity_liters.required' => 'Please enter liters dispensed.',
 'quantity_liters.min' => 'Liters must be at least 0.01.',
 'payment_method.required' => 'Please select a payment method.',
 'payment_method.in' => 'Invalid payment method.',
 ]);
 $staffId = Session::get('user_id');
 // Check inventory stock
 $inv = DB::table('inventory')
 ->where('fuel_type_id', $request->fuel_type_id)
 ->first();
 if (!$inv || $inv->current_stock_liters < $request->quantity_liters) {
 return response()->json([
 'success' => false,
 'message' => 'Insufficient stock. Only ' . ($inv ? $inv->current_stock_liters : 0) . ' liters available.'
 ], 422);
 }
 // Insert sale
 $saleId = DB::table('sales')->insertGetId([
 'fuel_type_id' => $request->fuel_type_id,
 'staff_id' => $staffId,
 'quantity_liters' => $request->quantity_liters,
 'price_per_liter' => $request->price_per_liter,
 'total_amount' => $request->total_amount,
 'payment_method' => $request->payment_method,
 'transaction_ref' => $request->transaction_ref,
 'sale_date' => now(),
 'created_at' => now(),
 ]);
 // Deduct from inventory
 DB::table('inventory')
 ->where('fuel_type_id', $request->fuel_type_id)
 ->update([
 'current_stock_liters' => $inv->current_stock_liters - $request->quantity_liters,
 ]);
 // Log activity
 DB::table('activity_logs')->insert([
 'user_id' => $staffId,
 'action' => 'created',
 'model_type' => 'Sales',
 'model_id' => $saleId,
 'old_values' => null,
 'new_values' => json_encode([
 'fuel_type_id' => $request->fuel_type_id,
 'quantity_liters' => $request->quantity_liters,
 'total_amount' => $request->total_amount,
 'payment_method' => $request->payment_method,
 ]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json([
 'success' => true,
 'message' => 'Sale recorded successfully!',
 'sale_id' => $saleId,
 ], 201);
 }
 public function salesHistory()
{
 $staffId = Session::get('user_id');
 $sales = DB::table('sales')
 ->join('fuel_types', 'sales.fuel_type_id', '=', 'fuel_types.id')
 ->select(
 'sales.*',
 'fuel_types.name as fuel_name'
 )
 ->where('sales.staff_id', $staffId)
 ->orderBy('sales.id', 'desc')
 ->get();
 $totalSales = $sales->sum('total_amount');
 $totalTransactions = $sales->count();
 $totalLiters = $sales->sum('quantity_liters');
 $todaySalesTotal = $sales->filter(function ($sale) {
 return \Carbon\Carbon::parse($sale->sale_date)->isToday();
 })->sum('total_amount');
 $todayTransactionCount = $sales->filter(function ($sale) {
 return \Carbon\Carbon::parse($sale->sale_date)->isToday();
 })->count();
 return view('staff.sales-history', compact(
 'sales',
 'totalSales',
 'totalTransactions',
 'totalLiters',
 'todaySalesTotal',
 'todayTransactionCount'
 ));
}
}
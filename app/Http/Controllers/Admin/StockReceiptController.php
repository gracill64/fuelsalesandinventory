<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class StockReceiptController extends Controller
{
 public function index()
 {
 $stockReceipts = DB::table('stock_receipts')
 ->join('fuel_types', 'stock_receipts.fuel_type_id', '=', 'fuel_types.id')
 ->join('users', 'stock_receipts.added_by', '=', 'users.id')
 ->select(
 'stock_receipts.*',
 'fuel_types.name as fuel_name',
 DB::raw("CONCAT(users.first_name, ' ', users.last_name) as added_by_name")
 )
 ->orderBy('stock_receipts.id', 'desc')
 ->get();
 $fuelTypes = DB::table('fuel_types')->where('is_active', 1)->orderBy('name')->get();
 return view('admin.stock-receipts', compact('stockReceipts', 'fuelTypes'));
 }
 public function store(Request $request)
 {
 $request->validate([
 'fuel_type_id' => 'required|integer|exists:fuel_types,id',
 'quantity_liters' => 'required|numeric|min:0.01',
 'cost_per_liter' => 'required|numeric|min:0',
 'supplier_name' => 'required|string|min:2|max:150',
 'receipt_number' => 'nullable|string|max:100',
 'received_at' => 'required|date',
 ]);
 try {
 $stockId = DB::table('stock_receipts')->insertGetId([
 'fuel_type_id' => $request->fuel_type_id,
 'quantity_liters' => $request->quantity_liters,
 'cost_per_liter' => $request->cost_per_liter,
 'total_cost' => $request->quantity_liters * $request->cost_per_liter,
 'supplier_name' => $request->supplier_name,
 'receipt_number' => $request->receipt_number ?: null,
 'added_by' => Session::get('user_id'),
 'received_at' => $request->received_at,
 'created_at' => now(),
 'updated_at' => now(),
 ]);
 // Update inventory
 $inventory = DB::table('inventory')->where('fuel_type_id', $request->fuel_type_id)->first();
 if ($inventory) {
 DB::table('inventory')->where('fuel_type_id', $request->fuel_type_id)->update([
 'current_stock_liters' => $inventory->current_stock_liters + $request->quantity_liters,
 ]);
 } else {
 DB::table('inventory')->insert([
 'fuel_type_id' => $request->fuel_type_id,
 'current_stock_liters' => $request->quantity_liters,
 ]);
 }
 // Log activity
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'created',
 'model_type' => 'StockReceipt',
 'model_id' => $stockId,
 'old_values' => null,
 'new_values' => json_encode([
 'fuel_type_id' => $request->fuel_type_id,
 'quantity_liters' => $request->quantity_liters,
 'cost_per_liter' => $request->cost_per_liter,
 'supplier_name' => $request->supplier_name,
 ]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['success' => true, 'message' => 'Stock receipt added! Inventory updated.'], 201);
 } catch (\Exception $e) {
 return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
 }
 }
 public function update(Request $request, $id)
 {
 $request->validate([
 'fuel_type_id' => 'required|integer|exists:fuel_types,id',
 'quantity_liters' => 'required|numeric|min:0.01',
 'cost_per_liter' => 'required|numeric|min:0',
 'supplier_name' => 'required|string|min:2|max:150',
 'receipt_number' => 'nullable|string|max:100',
 'received_at' => 'required|date',
 ]);
 try {
 $stock = DB::table('stock_receipts')->where('id', $id)->first();
 if (!$stock) {
 return response()->json(['success' => false, 'message' => 'Not found.'], 404);
 }
 // Subtract old quantity from old fuel type inventory
 $oldInventory = DB::table('inventory')->where('fuel_type_id', $stock->fuel_type_id)->first();
 if ($oldInventory) {
 DB::table('inventory')->where('fuel_type_id', $stock->fuel_type_id)->update([
 'current_stock_liters' => max(0, $oldInventory->current_stock_liters - $stock->quantity_liters),
 ]);
 }
 // Add new quantity to (possibly different) fuel type
 $newInventory = DB::table('inventory')->where('fuel_type_id', $request->fuel_type_id)->first();
 if ($newInventory) {
 DB::table('inventory')->where('fuel_type_id', $request->fuel_type_id)->update([
 'current_stock_liters' => $newInventory->current_stock_liters + $request->quantity_liters,
 ]);
 } else {
 DB::table('inventory')->insert([
 'fuel_type_id' => $request->fuel_type_id,
 'current_stock_liters' => $request->quantity_liters,
 ]);
 }
 // Update stock receipt
 DB::table('stock_receipts')->where('id', $id)->update([
 'fuel_type_id' => $request->fuel_type_id,
 'quantity_liters' => $request->quantity_liters,
 'cost_per_liter' => $request->cost_per_liter,
 'total_cost' => $request->quantity_liters * $request->cost_per_liter,
 'supplier_name' => $request->supplier_name,
 'receipt_number' => $request->receipt_number ?: null,
 'received_at' => $request->received_at,
 'updated_at' => now(),
 ]);
 // Log activity
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'updated',
 'model_type' => 'StockReceipt',
 'model_id' => $id,
 'old_values' => json_encode([
 'quantity_liters' => $stock->quantity_liters,
 'cost_per_liter' => $stock->cost_per_liter,
 'supplier_name' => $stock->supplier_name,
 ]),
 'new_values' => json_encode([
 'quantity_liters' => $request->quantity_liters,
 'cost_per_liter' => $request->cost_per_liter,
 'supplier_name' => $request->supplier_name,
 ]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['success' => true, 'message' => 'Stock receipt updated! Inventory adjusted.']);
 } catch (\Exception $e) {
 return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
 }
 }
 public function destroy(Request $request, $id)
 {
 try {
 $stock = DB::table('stock_receipts')->where('id', $id)->first();
 if (!$stock) {
 return response()->json(['success' => false, 'message' => 'Not found.'], 404);
 }
 // Subtract from inventory
 $inventory = DB::table('inventory')->where('fuel_type_id', $stock->fuel_type_id)->first();
 if ($inventory) {
 DB::table('inventory')->where('fuel_type_id', $stock->fuel_type_id)->update([
 'current_stock_liters' => max(0, $inventory->current_stock_liters - $stock->quantity_liters),
 ]);
 }
 // Delete the stock receipt
 DB::table('stock_receipts')->where('id', $id)->delete();
 // Log activity
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'deleted',
 'model_type' => 'StockReceipt',
 'model_id' => $id,
 'old_values' => json_encode([
 'quantity_liters' => $stock->quantity_liters,
 'supplier_name' => $stock->supplier_name,
 ]),
 'new_values' => null,
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['success' => true, 'message' => 'Stock receipt deleted! Inventory adjusted.']);
 } catch (\Exception $e) {
 return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
 }
 }
}
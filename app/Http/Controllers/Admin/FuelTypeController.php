<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class FuelTypeController extends Controller
{
 public function index()
 {
 $fuelTypes = DB::table('fuel_types')->orderBy('id', 'asc')->get();
 $totalFuelTypes = $fuelTypes->count();
 $activeFuelTypes = $fuelTypes->where('is_active', 1)->count();
 $inactiveFuelTypes = $fuelTypes->where('is_active', 0)->count();
 return view('admin.fuel-types', compact(
 'fuelTypes',
 'totalFuelTypes',
 'activeFuelTypes',
 'inactiveFuelTypes'
 ));
 }
 public function store(Request $request)
 {
 $request->validate([
 'name' => 'required|string|min:2|max:100',
 'description' => 'nullable|string|max:255',
 'price_per_liter' => 'required|numeric|min:0.01',
 ]);
 $fuelId = DB::table('fuel_types')->insertGetId([
 'name' => $request->name,
 'description' => $request->description,
 'price_per_liter' => $request->price_per_liter,
 'is_active' => 1,
 'created_at' => now(),
 'updated_at' => now(),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'created',
 'model_type' => 'FuelType',
 'model_id' => $fuelId,
 'old_values' => null,
 'new_values' => json_encode(['name' => $request->name, 'price_per_liter' => $request->price_per_liter]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['success' => true, 'message' => 'Petrol type added successfully!'], 201);
 }
 public function update(Request $request, $id)
 {
 $request->validate([
 'name' => 'required|string|min:2|max:100',
 'description' => 'nullable|string|max:255',
 'price_per_liter' => 'required|numeric|min:0.01',
 'is_active' => 'nullable|in:0,1',
 ]);
 $fuel = DB::table('fuel_types')->where('id', $id)->first();
 if (!$fuel) {
 return response()->json(['success' => false, 'message' => 'Fuel type not found.'], 404);
 }
 $updateData = [
 'name' => $request->name,
 'description' => $request->description,
 'price_per_liter' => $request->price_per_liter,
 'updated_at' => now(),
 ];
 if ($request->has('is_active')) {
 $updateData['is_active'] = $request->is_active;
 }
 DB::table('fuel_types')->where('id', $id)->update($updateData);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'updated',
 'model_type' => 'FuelType',
 'model_id' => $id,
 'old_values' => json_encode(['name' => $fuel->name, 'price_per_liter' => $fuel->price_per_liter, 'is_active' => $fuel->is_active]),
 'new_values' => json_encode(['name' => $request->name, 'price_per_liter' => $request->price_per_liter, 'is_active' => $request->is_active]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['success' => true, 'message' => 'Petrol type updated successfully!']);
 }
 public function destroy(Request $request, $id)
 {
 $fuel = DB::table('fuel_types')->where('id', $id)->first();
 if (!$fuel) {
 return response()->json(['success' => false, 'message' => 'Not found.'], 404);
 }
 // Delete all related records first
 DB::table('activity_logs')->where('model_type', 'FuelType')->where('model_id', $id)->delete();
 DB::table('sales')->where('fuel_type_id', $id)->delete();
 DB::table('stock_receipts')->where('fuel_type_id', $id)->delete();
 DB::table('inventory')->where('fuel_type_id', $id)->delete();
 // Delete the fuel type
 DB::table('fuel_types')->where('id', $id)->delete();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'deleted',
 'model_type' => 'FuelType',
 'model_id' => $id,
 'old_values' => json_encode(['name' => $fuel->name]),
 'new_values' => null,
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['success' => true, 'message' => $fuel->name . ' deleted successfully!']);
 }
}
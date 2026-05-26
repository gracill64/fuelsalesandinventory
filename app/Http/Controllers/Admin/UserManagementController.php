<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
class UserManagementController extends Controller
{
 public function index()
 {
 $users = DB::table('users')->orderBy('id', 'desc')->get();
 $totalUsers = $users->count();
 $totalAdmins = $users->where('role', 'admin')->count();
 $totalStaff = $users->where('role', 'staff')->count();
 $inactiveUsers = $users->where('is_active', 0)->count();
 return view('admin.users', compact(
 'users',
 'totalUsers',
 'totalAdmins',
 'totalStaff',
 'inactiveUsers'
 ));
 }
 public function store(Request $request)
 {
 $request->validate([
 'first_name' => 'required|string|min:2|max:50',
 'last_name' => 'required|string|min:2|max:50',
 'email' => 'required|email|unique:users,email',
 'password' => 'required|string|min:6',
 'role' => 'required|in:admin,staff',
 ]);
 $userId = DB::table('users')->insertGetId([
 'first_name' => $request->first_name,
 'last_name' => $request->last_name,
 'email' => $request->email,
 'password' => Hash::make($request->password),
 'role' => $request->role,
 'is_active' => 1,
 'created_at' => now(),
 'updated_at' => now(),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'created',
 'model_type' => 'User',
 'model_id' => $userId,
 'old_values' => null,
 'new_values' => json_encode(['name' => $request->first_name . ' ' . $request->last_name, 'email' => $request->email, 'role' => $request->role]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['success' => true, 'message' => 'Staff account created!'], 201);
 }
 public function update(Request $request, $id)
 {
 $request->validate([
 'first_name' => 'required|string|min:2|max:50',
 'last_name' => 'required|string|min:2|max:50',
 'email' => 'required|email|unique:users,email,' . $id,
 'password' => 'nullable|string|min:6',
 'role' => 'required|in:admin,staff',
 'is_active' => 'nullable|in:0,1',
 ]);
 $user = DB::table('users')->where('id', $id)->first();
 if (!$user) {
 return response()->json(['success' => false, 'message' => 'User not found.'], 404);
 }
 $updateData = [
 'first_name' => $request->first_name,
 'last_name' => $request->last_name,
 'email' => $request->email,
 'role' => $request->role,
 'updated_at' => now(),
 ];
 if ($request->has('is_active')) {
 $updateData['is_active'] = $request->is_active;
 }
 if ($request->filled('password')) {
 $updateData['password'] = Hash::make($request->password);
 }
 DB::table('users')->where('id', $id)->update($updateData);
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'updated',
 'model_type' => 'User',
 'model_id' => $id,
 'old_values' => json_encode(['name' => $user->first_name . ' ' . $user->last_name, 'role' => $user->role]),
 'new_values' => json_encode(['name' => $request->first_name . ' ' . $request->last_name, 'role' => $request->role]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['success' => true, 'message' => 'Staff account updated!']);
 }
 public function destroy(Request $request, $id)
 {
 $user = DB::table('users')->where('id', $id)->first();
 if (!$user) {
 return response()->json(['success' => false, 'message' => 'User not found.'], 404);
 }
 // Prevent deleting yourself
 if ($id == Session::get('user_id')) {
 return response()->json(['success' => false, 'message' => 'You cannot delete your own account.'], 403);
 }
 // Delete related records
 DB::table('activity_logs')->where('user_id', $id)->delete();
 DB::table('sales')->where('staff_id', $id)->delete();
 DB::table('stock_receipts')->where('added_by', $id)->delete();
 // Delete the user
 DB::table('users')->where('id', $id)->delete();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'deleted',
 'model_type' => 'User',
 'model_id' => $id,
 'old_values' => json_encode(['name' => $user->first_name . ' ' . $user->last_name, 'email' => $user->email]),
 'new_values' => null,
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['success' => true, 'message' => $user->first_name . ' ' . $user->last_name . ' deleted!']);
 }
}
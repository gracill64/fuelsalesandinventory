<?php
namespace App\Http\Controllers\Staff;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
class ProfileController extends Controller
{
 public function index()
 {
 $user = DB::table('users')
 ->where('id', Session::get('user_id'))
 ->first();
 return view('staff.profile', compact('user'));
 }
 public function update(Request $request)
 {
 $request->validate([
 'first_name' => 'required|string|min:2|max:100',
 'last_name' => 'required|string|min:2|max:100',
 'phone' => 'nullable|string|max:20',
 'address' => 'nullable|string|max:500',
 ]);
 $userId = Session::get('user_id');
 DB::table('users')
 ->where('id', $userId)
 ->update([
 'first_name' => $request->first_name,
 'last_name' => $request->last_name,
 'phone' => $request->phone,
 'address' => $request->address,
 'updated_at' => now(),
 ]);
 // Update session
 Session::put('user_first_name', $request->first_name);
 Session::put('user_last_name', $request->last_name);
 Session::put('user_full_name', $request->first_name . ' ' . $request->last_name);
 // Log activity
 DB::table('activity_logs')->insert([
 'user_id' => $userId,
 'action' => 'updated',
 'model_type' => 'User',
 'model_id' => $userId,
 'old_values' => null,
 'new_values' => json_encode([
 'first_name' => $request->first_name,
 'last_name' => $request->last_name,
 ]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json([
 'success' => true,
 'message' => 'Profile updated successfully!'
 ]);
 }
 public function updatePassword(Request $request)
 {
 $request->validate([
 'current_password' => 'required|string',
 'password' => 'required|string|min:6|confirmed',
 ]);
 $userId = Session::get('user_id');
 $user = DB::table('users')->where('id', $userId)->first();
 if (!Hash::check($request->current_password, $user->password)) {
 return response()->json([
 'success' => false,
 'message' => 'Current password is incorrect.'
 ], 422);
 }
 DB::table('users')
 ->where('id', $userId)
 ->update([
 'password' => Hash::make($request->password),
 'updated_at' => now(),
 ]);
 DB::table('activity_logs')->insert([
 'user_id' => $userId,
 'action' => 'password_changed',
 'model_type' => 'User',
 'model_id' => $userId,
 'old_values' => null,
 'new_values' => json_encode(['password_changed' => now()->toDateTimeString()]),
 'ip_address' => $request->ip(),
 'created_at' => now(),
 ]);
 return response()->json([
 'success' => true,
 'message' => 'Password changed successfully!'
 ]);
 }
}
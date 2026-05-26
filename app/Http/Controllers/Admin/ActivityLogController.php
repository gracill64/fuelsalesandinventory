<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
class ActivityLogController extends Controller
{
 public function index()
 {
 $logs = DB::table('activity_logs')
 ->join('users', 'activity_logs.user_id', '=', 'users.id')
 ->select(
 'activity_logs.*',
 DB::raw("CONCAT(users.first_name, ' ', users.last_name) as user_name")
 )
 ->orderBy('activity_logs.id', 'desc')
 ->get();
 return view('admin.logs', compact('logs'));
 }
 public function clear()
 {
 DB::table('activity_logs')->truncate();
 DB::table('activity_logs')->insert([
 'user_id' => Session::get('user_id'),
 'action' => 'cleared',
 'model_type' => 'ActivityLog',
 'model_id' => 0,
 'old_values' => null,
 'new_values' => json_encode(['note' => 'All logs cleared']),
 'ip_address' => request()->ip(),
 'created_at' => now(),
 ]);
 return response()->json(['success' => true, 'message' => 'All activity logs cleared!']);
 }
}
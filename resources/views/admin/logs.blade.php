@extends('layouts.admin')
@section('title', 'Activity Logs')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-logs.css') }}">
@endsection
@section('content')
<!-- Header -->
<div class="bg-white border border-slate-300 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
 <div>
 <h2 class="text-lg font-bold text-slate-800">Activity Logs</h2>
 <p class="text-xs text-slate-500 mt-0.5">Track all system actions performed by users.</p>
 </div>
 <button id="clearLogsBtn" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs flex items-center gap-2">
 <i class="ti ti-trash"></i> Clear All Logs
 </button>
</div>
<!-- Table -->
<div class="bg-white border border-slate-300">
 <div class="p-5 overflow-x-auto">
 <table id="logsTable" class="display w-full text-xs">
 <thead>
 <tr>
 <th>ID</th>
 <th>User</th>
 <th>Action</th>
 <th>Model</th>
 <th>Model ID</th>
 <th>IP Address</th>
 <th>Date & Time</th>
 </tr>
 </thead>
 <tbody>
 @foreach($logs as $log)
 <tr>
 <td class="font-mono font-bold text-slate-500">{{ $log->id }}</td>
 <td class="font-bold text-slate-800">{{ $log->user_name }}</td>
 <td>
 @if($log->action === 'created')
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-emerald-600 bg-emerald-50 border-emerald-200">Created</span>
 @elseif($log->action === 'updated')
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-sky-600 bg-sky-50 border-sky-200">Updated</span>
 @elseif($log->action === 'deleted')
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-rose-600 bg-rose-50 border-rose-200">Deleted</span>
 @elseif($log->action === 'deactivated')
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-amber-600 bg-amber-50 border-amber-200">Deactivated</span>
 @else
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-slate-600 bg-slate-50 border-slate-200">{{ $log->action }}</span>
 @endif
 </td>
 <td class="text-slate-600">{{ $log->model_type }}</td>
 <td class="font-mono text-slate-500">{{ $log->model_id }}</td>
 <td class="font-mono text-slate-400">{{ $log->ip_address }}</td>
 <td class="text-slate-400">{{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y h:i A') }}</td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
</div>
<!-- Clear Logs Modal -->
<div id="clearModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
 <div class="bg-white border border-slate-300 w-full max-w-sm p-5">
 <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-200">
 <h3 class="text-sm font-bold text-slate-800">Clear All Logs</h3>
 <button class="close-clear text-slate-400 hover:text-slate-600 text-lg"><i class="ti ti-x"></i></button>
 </div>
 <p class="text-xs text-slate-700 mb-1">Are you sure you want to delete <b class="text-rose-600">all activity logs</b>?</p>
 <p class="text-[10px] text-slate-400 mb-4">This action cannot be undone.</p>
 <div id="clearStatus" class="hidden text-xs p-2 text-center font-bold border mb-3"></div>
 <div class="flex gap-2">
 <button id="confirmClearBtn" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold py-2.5 text-xs">Yes, Clear All</button>
 <button class="close-clear px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs">Cancel</button>
 </div>
 </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/js/admin-logs.js') }}"></script>
@endsection
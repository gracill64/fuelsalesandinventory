@extends('layouts.admin')
@section('title', 'Admin Dashboard')
@section('content')
 <div class="bg-white border border-slate-300 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
 <div>
 <h2 class="text-lg font-bold text-slate-800">Welcome, System Administrator</h2>
 <p class="text-xs text-slate-500 mt-0.5">Station activity metrics, fuel reserve parameters, and log indicators — {{ now()->format('M d, Y') }}.</p>
 </div>
 <div class="text-[10px] font-bold text-slate-700 bg-slate-50 border border-slate-200 px-3 py-1.5 uppercase tracking-wider self-start sm:self-auto">
 Owner Access Granted
 </div>
 </div>
 <!-- Stats Cards -->
 <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
 <div class="bg-white border border-slate-300 p-5 flex flex-col justify-between">
 <div class="flex justify-between items-start">
 <div>
 <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Sales Today</span>
 <div class="text-xl font-bold text-slate-800 mt-1">₱ {{ number_format($totalSalesToday, 2) }}</div>
 </div>
 <div class="w-8 h-8 bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-base shrink-0">
 <i class="ti ti-cash"></i>
 </div>
 </div>
 <span class="text-[10px] text-emerald-600 font-bold mt-3 block">{{ $transactionCountToday }} Transactions</span>
 </div>
 <div class="bg-white border border-slate-300 p-5 flex flex-col justify-between">
 <div class="flex justify-between items-start">
 <div>
 <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Liters Sold Today</span>
 <div class="text-xl font-bold text-slate-800 mt-1">{{ number_format($totalLitersToday, 0) }} L</div>
 </div>
 <div class="w-8 h-8 bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-base shrink-0">
 <i class="ti ti-droplet-filled"></i>
 </div>
 </div>
 <span class="text-[10px] text-sky-600 font-bold mt-3 block">Across All Petrol Types</span>
 </div>
 <div class="bg-white border border-slate-300 p-5 flex flex-col justify-between">
 <div class="flex justify-between items-start">
 <div>
 <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Low Stock Alerts</span>
 <div class="text-xl font-bold text-rose-600 mt-1">{{ $lowStockCount }} {{ $lowStockCount === 1 ? 'Warning' : 'Warnings' }}</div>
 </div>
 <div class="w-8 h-8 bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center text-base shrink-0">
 <i class="ti ti-alert-triangle"></i>
 </div>
 </div>
 <span class="text-[10px] text-rose-600 font-bold mt-3 block">Inventory Critical</span>
 </div>
 <div class="bg-white border border-slate-300 p-5 flex flex-col justify-between">
 <div class="flex justify-between items-start">
 <div>
 <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Active Staff</span>
 <div class="text-xl font-bold text-slate-800 mt-1">{{ $activeStaffCount }} Accounts</div>
 </div>
 <div class="w-8 h-8 bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center text-base shrink-0">
 <i class="ti ti-users"></i>
 </div>
 </div>
 <span class="text-[10px] text-amber-600 font-bold mt-3 block">Currently Registered</span>
 </div>
 </div>
 <!-- Stock Levels Chart -->
 <div class="bg-white border border-slate-300 overflow-hidden">
 <div class="px-5 py-4 border-b border-slate-300 bg-slate-50">
 <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
 <i class="ti ti-chart-bar text-slate-600"></i> Stock Levels Overview
 </h3>
 </div>
 <div class="p-5">
 <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
 @foreach($stockLevels as $stock)
 <div class="border border-slate-200 p-4">
 <div class="flex justify-between items-center mb-2">
 <span class="text-[10px] font-bold text-slate-600 uppercase">{{ $stock->fuel_type }}</span>
 <span class="text-[9px] font-bold {{ $stock->stock_status === 'LOW' ? 'text-rose-600' : 'text-emerald-600' }} uppercase">{{ $stock->stock_status }}</span>
 </div>
 <div class="text-lg font-bold text-slate-800">{{ number_format($stock->current_stock_liters) }} L</div>
 <div class="w-full bg-slate-100 h-2 mt-2">
 @php
 $percent = min(($stock->current_stock_liters / max($stock->low_stock_threshold * 20, 1)) * 100, 100);
 @endphp
 <div class="h-2 {{ $stock->stock_status === 'LOW' ? 'bg-rose-500' : 'bg-emerald-500' }}" style="width: {{ $percent }}%"></div>
 </div>
 <div class="text-[9px] text-slate-400 mt-1">Threshold: {{ number_format($stock->low_stock_threshold) }} L</div>
 </div>
 @endforeach
 </div>
 </div>
 </div>
 <!-- Recent Sales -->
 <div class="bg-white border border-slate-300 overflow-hidden">
 <div class="px-5 py-4 border-b border-slate-300 bg-slate-50 flex items-center justify-between">
 <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
 <i class="ti ti-receipt text-slate-600"></i> Recent Sales
 </h3>
 <a href="{{ url('/admin/sales') }}" class="text-[11px] font-semibold text-sky-600 hover:underline">View all</a>
 </div>
 <div class="p-5 overflow-x-auto">
 <table class="w-full whitespace-nowrap text-xs">
 <thead>
 <tr class="bg-slate-50 border-b border-slate-200">
 <th class="py-3 px-4 text-left text-[10px] font-bold text-slate-500 uppercase">Ref</th>
 <th class="py-3 px-4 text-left text-[10px] font-bold text-slate-500 uppercase">Fuel</th>
 <th class="py-3 px-4 text-left text-[10px] font-bold text-slate-500 uppercase">Staff</th>
 <th class="py-3 px-4 text-left text-[10px] font-bold text-slate-500 uppercase">Liters</th>
 <th class="py-3 px-4 text-left text-[10px] font-bold text-slate-500 uppercase">Total</th>
 <th class="py-3 px-4 text-left text-[10px] font-bold text-slate-500 uppercase">Payment</th>
 <th class="py-3 px-4 text-left text-[10px] font-bold text-slate-500 uppercase">Date</th>
 </tr>
 </thead>
 <tbody class="divide-y divide-slate-200">
 @foreach($recentSales as $sale)
 <tr class="hover:bg-slate-50">
 <td class="py-3 px-4 font-mono font-bold text-slate-600">{{ $sale->transaction_ref ?? 'TXN-' . str_pad($sale->id, 4, '0', STR_PAD_LEFT) }}</td>
 <td class="py-3 px-4 font-bold text-slate-800">{{ $sale->fuel_name }}</td>
 <td class="py-3 px-4 text-slate-600">{{ $sale->staff_name }}</td>
 <td class="py-3 px-4">{{ number_format($sale->quantity_liters, 2) }} L</td>
 <td class="py-3 px-4 font-bold text-slate-800">₱ {{ number_format($sale->total_amount, 2) }}</td>
 <td class="py-3 px-4 font-semibold text-slate-600">{{ ucfirst($sale->payment_method) }}</td>
 <td class="py-3 px-4 text-slate-400">{{ \Carbon\Carbon::parse($sale->sale_date)->format('M d, h:i A') }}</td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
 </div>
 <!-- Recent Activity Logs -->
 <div class="bg-white border border-slate-300 overflow-hidden">
 <div class="px-5 py-4 border-b border-slate-300 bg-slate-50 flex items-center justify-between">
 <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
 <i class="ti ti-history text-slate-600"></i> Recent Activity
 </h3>
 <a href="{{ url('/admin/activity-logs') }}" class="text-[11px] font-semibold text-sky-600 hover:underline">View all</a>
 </div>
 <div class="divide-y divide-slate-200 px-5">
 @foreach($recentLogs as $log)
 <div class="py-3 flex items-center justify-between gap-2">
 <div class="truncate">
 <div class="text-xs font-bold text-slate-800">
 <span class="text-[9px] font-bold px-1.5 py-0.5 border uppercase {{ $log->action === 'created' ? 'text-emerald-600 bg-emerald-50 border-emerald-100' : ($log->action === 'updated' ? 'text-amber-600 bg-amber-50 border-amber-100' : 'text-rose-600 bg-rose-50 border-rose-100') }}">{{ strtoupper($log->action) }}</span>
 {{ $log->model_type }} #{{ $log->model_id }}
 </div>
 <div class="text-[10px] text-slate-400 mt-0.5">{{ \Carbon\Carbon::parse($log->created_at)->format('M d, Y h:i A') }}</div>
 </div>
 <span class="text-[10px] text-slate-400 font-mono shrink-0">{{ $log->ip_address }}</span>
 </div>
 @endforeach
 </div>
 </div>
@endsection
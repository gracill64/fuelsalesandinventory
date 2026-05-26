@extends('layouts.admin')
@section('title', 'Sales Management')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-sales.css') }}">
@endsection
@section('content')
<!-- Header -->
<div class="bg-white border border-slate-300 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
 <div>
 <h2 class="text-lg font-bold text-slate-800">Sales Management</h2>
 <p class="text-xs text-slate-500 mt-0.5">View and manage all fuel sales transactions.</p>
 </div>
 <div class="flex items-center gap-3">
 <div class="text-right">
 <span class="text-[10px] font-bold text-slate-400 uppercase block">Total Revenue</span>
 <span class="text-sm font-bold text-emerald-600">₱ {{ number_format($totalRevenue, 2) }}</span>
 </div>
 </div>
</div>
<!-- Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
 <div class="bg-white border border-slate-300 p-4">
 <span class="text-[10px] font-bold text-slate-400 uppercase">Total Sales</span>
 <div class="text-lg font-bold text-slate-800 mt-1">{{ $totalSales }}</div>
 </div>
 <div class="bg-white border border-slate-300 p-4">
 <span class="text-[10px] font-bold text-slate-400 uppercase">Today's Sales</span>
 <div class="text-lg font-bold text-sky-600 mt-1">{{ $todaySales }}</div>
 </div>
 <div class="bg-white border border-slate-300 p-4">
 <span class="text-[10px] font-bold text-slate-400 uppercase">Today's Revenue</span>
 <div class="text-lg font-bold text-emerald-600 mt-1">₱ {{ number_format($todayRevenue, 2) }}</div>
 </div>
 <div class="bg-white border border-slate-300 p-4">
 <span class="text-[10px] font-bold text-slate-400 uppercase">Total Liters Sold</span>
 <div class="text-lg font-bold text-slate-800 mt-1">{{ number_format($totalLiters, 2) }} L</div>
 </div>
</div>
<!-- Table -->
<div class="bg-white border border-slate-300">
 <div class="p-5 overflow-x-auto">
 <table id="salesTable" class="display w-full text-xs">
 <thead>
 <tr>
 <th>ID</th>
 <th>Fuel Type</th>
 <th>Qty (L)</th>
 <th>Total Price</th>
 <th>Payment</th>
 <th>Sold By</th>
 <th>Date</th>
 <th>Actions</th>
 </tr>
 </thead>
 <tbody>
 @foreach($sales as $sale)
 <tr>
 <td class="font-mono font-bold text-slate-500">{{ $sale->id }}</td>
 <td class="font-bold text-slate-800">{{ $sale->fuel_name }}</td>
 <td class="font-bold">{{ number_format($sale->quantity_liters, 2) }} L</td>
 <td class="font-bold text-emerald-700">₱ {{ number_format($sale->total_price, 2) }}</td>
 <td>
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border
 @if($sale->payment_method === 'cash')
 text-emerald-600 bg-emerald-50 border-emerald-200
 @elseif($sale->payment_method === 'gcash')
 text-blue-600 bg-blue-50 border-blue-200
 @else
 text-slate-600 bg-slate-50 border-slate-200
 @endif
 ">{{ $sale->payment_method }}</span>
 </td>
 <td class="text-slate-500">{{ $sale->sold_by_name }}</td>
 <td class="text-slate-400">{{ \Carbon\Carbon::parse($sale->created_at)->format('M d, Y h:i A') }}</td>
 <td>
 <button class="delete-btn text-rose-600 hover:underline font-bold"
 data-id="{{ $sale->id }}"
 data-name="Sale #{{ $sale->id }} — {{ $sale->fuel_name }} (₱{{ number_format($sale->total_price, 2) }})">Delete</button>
 </td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
</div>
<!-- Delete Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
 <div class="bg-white border border-slate-300 w-full max-w-sm p-5">
 <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-200">
 <h3 class="text-sm font-bold text-slate-800">Confirm Delete</h3>
 <button class="close-delete text-slate-400 hover:text-slate-600 text-lg"><i class="ti ti-x"></i></button>
 </div>
 <p class="text-xs text-slate-700 mb-1">Are you sure you want to delete:</p>
 <p class="text-xs font-bold text-rose-600 mb-3" id="deleteSaleName"></p>
 <p class="text-[10px] text-slate-400 mb-4">This action cannot be undone. The sold quantity will be returned to inventory.</p>
 <input type="hidden" id="deleteSaleId" value="">
 <div id="deleteStatus" class="hidden text-xs p-2 text-center font-bold border mb-3"></div>
 <div class="flex gap-2">
 <button id="confirmDeleteBtn" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold py-2.5 text-xs">Yes, Delete</button>
 <button class="close-delete px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs">Cancel</button>
 </div>
 </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/js/admin-sales.js') }}"></script>
@endsection
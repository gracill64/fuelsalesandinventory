@extends('layouts.admin')
@section('title', 'Inventory View')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-inventory.css') }}">
@endsection
@section('content')
<!-- Header -->
<div class="bg-white border border-slate-300 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
 <div>
 <h2 class="text-lg font-bold text-slate-800">Inventory Overview</h2>
 <p class="text-xs text-slate-500 mt-0.5">Current fuel stock levels across all commodities.</p>
 </div>
 <div class="text-right">
 <span class="text-[10px] font-bold text-slate-400 uppercase block">Total Stock</span>
 <span class="text-sm font-bold text-slate-800">{{ number_format($totalStock, 2) }} Liters</span>
 </div>
</div>
<!-- Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
 <div class="bg-white border border-slate-300 p-4">
 <span class="text-[10px] font-bold text-slate-400 uppercase">Total Fuel Types</span>
 <div class="text-lg font-bold text-slate-800 mt-1">{{ $totalTypes }}</div>
 </div>
 <div class="bg-white border border-slate-300 p-4">
 <span class="text-[10px] font-bold text-slate-400 uppercase">Sufficient Stock</span>
 <div class="text-lg font-bold text-emerald-600 mt-1">{{ $sufficientCount }}</div>
 </div>
 <div class="bg-white border border-slate-300 p-4">
 <span class="text-[10px] font-bold text-slate-400 uppercase">Low Stock</span>
 <div class="text-lg font-bold text-amber-600 mt-1">{{ $lowStockCount }}</div>
 </div>
 <div class="bg-white border border-slate-300 p-4">
 <span class="text-[10px] font-bold text-slate-400 uppercase">Critical / Empty</span>
 <div class="text-lg font-bold text-rose-600 mt-1">{{ $criticalCount }}</div>
 </div>
</div>
<!-- Table -->
<div class="bg-white border border-slate-300">
 <div class="p-5 overflow-x-auto">
 <table id="inventoryTable" class="display w-full text-xs">
 <thead>
 <tr>
 <th>ID</th>
 <th>Fuel Type</th>
 <th>Current Stock (L)</th>
 <th>Price/Liter</th>
 <th>Stock Value</th>
 <th>Status</th>
 <th>Fuel Status</th>
 <th>Last Updated</th>
 </tr>
 </thead>
 <tbody>
 @foreach($inventory as $item)
 @php
 $stockValue = $item->current_stock_liters * $item->price_per_liter;
 $stockLevel = 'sufficient';
 if ($item->current_stock_liters <= 0) {
 $stockLevel = 'empty';
 } elseif ($item->current_stock_liters <= 500) {
 $stockLevel = 'critical';
 } elseif ($item->current_stock_liters <= 2000) {
 $stockLevel = 'low';
 }
 @endphp
 <tr>
 <td class="font-mono font-bold text-slate-500">{{ $item->id }}</td>
 <td class="font-bold text-slate-800">{{ $item->fuel_name }}</td>
 <td class="font-bold
 @if($stockLevel === 'empty' || $stockLevel === 'critical') text-rose-600
 @elseif($stockLevel === 'low') text-amber-600
 @else text-slate-800
 @endif
 ">{{ number_format($item->current_stock_liters, 2) }} L</td>
 <td class="text-slate-600">₱ {{ number_format($item->price_per_liter, 2) }}</td>
 <td class="font-bold text-emerald-700">₱ {{ number_format($stockValue, 2) }}</td>
 <td>
 @if($stockLevel === 'empty')
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-rose-600 bg-rose-50 border-rose-200">Empty</span>
 @elseif($stockLevel === 'critical')
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-rose-600 bg-rose-50 border-rose-200">Critical</span>
 @elseif($stockLevel === 'low')
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-amber-600 bg-amber-50 border-amber-200">Low Stock</span>
 @else
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-emerald-600 bg-emerald-50 border-emerald-200">Sufficient</span>
 @endif
 </td>
 <td>
 @if($item->is_active)
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-emerald-600 bg-emerald-50 border-emerald-200">Active</span>
 @else
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-slate-400 bg-slate-50 border-slate-200">Inactive</span>
 @endif
 </td>
 <td class="text-slate-400">{{ $item->last_updated ? \Carbon\Carbon::parse($item->last_updated)->format('M d, Y h:i A') : '—' }}</td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
</div>

@endsection
@section('scripts')
<script src="{{ asset('assets/js/admin-inventory.js') }}"></script>
@endsection
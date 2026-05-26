@extends('layouts.staff')
@section('title', 'Inventory')
@section('content')
 <!-- Low Stock Alert -->
 @if($lowStockItems->count() > 0)
 <div class="bg-amber-50 border border-amber-300 p-4 flex items-start gap-3">
 <i class="ti ti-alert-triangle text-amber-600 text-lg mt-0.5"></i>
 <div class="text-xs text-amber-800">
 <span class="font-bold">Low stock alert:</span>
 @foreach($lowStockItems as $item)
 {{ $item->fuel_type }} is at {{ number_format($item->current_stock_liters) }} L (threshold: {{ number_format($item->low_stock_threshold) }} L).
 @if(!$loop->last) | @endif
 @endforeach
 </div>
 </div>
 @endif
 <!-- Stock Levels Table -->
 <div class="bg-white border border-slate-300 overflow-hidden">
 <div class="px-5 py-4 border-b border-slate-300 bg-slate-50 flex items-center justify-between">
 <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
 <i class="ti ti-database text-slate-600"></i> Current Stock Levels
 </h3>
 <span class="text-[9px] font-bold text-slate-400 bg-slate-50 border border-slate-200 px-2 py-0.5">Read only</span>
 </div>
 <div class="p-5">
 <div class="overflow-x-auto">
 <table id="inventoryTable" class="display w-full whitespace-nowrap">
 <thead>
 <tr>
 <th>Fuel Type</th>
 <th>Price/L</th>
 <th>Current Stock</th>
 <th>Threshold</th>
 <th>Status</th>
 <th>Last Updated</th>
 </tr>
 </thead>
 <tbody>
 @foreach($stockLevels as $stock)
 <tr>
 <td class="font-bold text-slate-800">{{ $stock->fuel_type }}</td>
 <td>₱ {{ number_format($stock->price_per_liter, 2) }}</td>
 <td class="font-bold {{ $stock->stock_status === 'LOW' ? 'text-rose-600' : 'text-slate-800' }}">{{ number_format($stock->current_stock_liters) }} L</td>
 <td>{{ number_format($stock->low_stock_threshold) }} L</td>
 <td>
 @if($stock->stock_status === 'LOW')
 <span class="text-[10px] font-bold text-rose-600 bg-rose-50 border border-rose-200 px-2 py-0.5 uppercase">Low</span>
 @else
 <span class="text-[10px] font-bold text-emerald-600 bg-emerald-50 border border-emerald-200 px-2 py-0.5 uppercase">OK</span>
 @endif
 </td>
 <td class="text-slate-500 text-xs">{{ \Carbon\Carbon::parse($stock->last_updated)->format('M d, Y h:i A') }}</td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
 </div>
 </div>
 <!-- Fuel Types Info -->
 <div class="bg-white border border-slate-300 overflow-hidden">
 <div class="px-5 py-4 border-b border-slate-300 bg-slate-50">
 <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
 <i class="ti ti-droplet text-slate-600"></i> Available Petrol Types & Pricing
 </h3>
 </div>
 <div class="divide-y divide-slate-200 px-5">
 @foreach($fuelTypes as $fuel)
 <div class="py-3.5 flex items-center justify-between gap-3">
 <div class="overflow-hidden">
 <div class="text-xs font-bold text-slate-800 truncate">{{ $fuel->name }}</div>
 <div class="text-[10px] text-slate-400 mt-0.5 truncate">{{ $fuel->description ?? 'No description' }}</div>
 </div>
 <div class="flex items-center gap-4 shrink-0">
 <div class="text-xs font-bold text-emerald-600">₱ {{ number_format($fuel->price_per_liter, 2) }} / L</div>
 <span class="text-[10px] font-bold {{ $fuel->is_active ? 'text-emerald-600' : 'text-slate-400' }} uppercase tracking-wider">{{ $fuel->is_active ? 'Active' : 'Inactive' }}</span>
 </div>
 </div>
 @endforeach
 </div>
 </div>
@endsection
@section('scripts')
<script>
 $(document).ready(function () {
 $('#inventoryTable').DataTable({
 pageLength: 10,
 lengthChange: false,
 searching: false,
 paging: false,
 info: false,
 order: [[0, 'asc']]
 });
 });
</script>
@endsection
@extends('layouts.staff')
@section('title', 'Staff Dashboard')
@section('content')
 <div class="bg-white border border-slate-300 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
 <div>
 <h2 class="text-lg font-bold text-slate-800">Good morning, {{ session('user_first_name', 'Staff') }}!</h2>
 <p class="text-xs text-slate-400 mt-0.5">Here is your shift summary for today — {{ now()->format('M d, Y') }}.</p>
 <div class="inline-flex items-center gap-1.5 text-[10px] font-bold text-emerald-800 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 mt-2.5">
 <i class="ti ti-user-check"></i> Staff on duty
 </div>
 </div>
 <a href="{{ url('/staff/point-of-sale') }}" class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs flex items-center gap-1.5 transition-colors self-start sm:self-auto">
 <i class="ti ti-plus"></i> Record new sale
 </a>
 </div>
 @if($lowStockItems->count() > 0)
 <div class="bg-amber-50 border border-amber-300 p-4 flex items-start gap-3">
 <i class="ti ti-alert-triangle text-amber-600 text-lg mt-0.5"></i>
 <div class="text-xs text-amber-800">
 <span class="font-bold">Low stock alert:</span>
 @foreach($lowStockItems as $item)
 {{ $item->fuel_type }} is at {{ number_format($item->current_stock_liters) }} liters — below the {{ number_format($item->low_stock_threshold) }} liter threshold.
 @if(!$loop->last) | @endif
 @endforeach
 Please notify the admin.
 </div>
 </div>
 @endif
 <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
 <div class="bg-white border border-slate-300 p-5 flex flex-col justify-between">
 <div class="flex justify-between items-start">
 <div>
 <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">My sales today</span>
 <div class="text-xl font-bold text-slate-800 mt-1">₱ {{ number_format($totalSalesToday, 2) }}</div>
 </div>
 <div class="w-8 h-8 bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-base shrink-0">
 <i class="ti ti-cash"></i>
 </div>
 </div>
 <div class="text-[10px] text-emerald-600 font-bold mt-3 flex items-center gap-1">
 <i class="ti ti-arrow-up"></i> {{ $transactionCount }} transactions
 </div>
 </div>
 <div class="bg-white border border-slate-300 p-5 flex flex-col justify-between">
 <div class="flex justify-between items-start">
 <div>
 <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Liters dispensed today</span>
 <div class="text-xl font-bold text-slate-800 mt-1">{{ number_format($totalLitersToday, 0) }} L</div>
 </div>
 <div class="w-8 h-8 bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-base shrink-0">
 <i class="ti ti-droplet"></i>
 </div>
 </div>
 <div class="text-[10px] text-sky-600 font-bold mt-3">All fuel types</div>
 </div>
 <div class="bg-white border border-slate-300 p-5 flex flex-col justify-between">
 <div class="flex justify-between items-start">
 <div>
 <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Transactions today</span>
 <div class="text-xl font-bold text-slate-800 mt-1">{{ $transactionCount }}</div>
 </div>
 <div class="w-8 h-8 bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center text-base shrink-0">
 <i class="ti ti-clock"></i>
 </div>
 </div>
 <div class="text-[10px] text-amber-600 font-bold mt-3">Shift: {{ now()->format('h:i A') }}</div>
 </div>
 <div class="bg-white border border-slate-300 p-5 flex flex-col justify-between">
 <div class="flex justify-between items-start">
 <div>
 <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Low stock alerts</span>
 <div class="text-xl font-bold text-rose-600 mt-1">{{ $lowStockCount }}</div>
 </div>
 <div class="w-8 h-8 bg-rose-50 text-rose-600 border border-rose-100 flex items-center justify-center text-base shrink-0">
 <i class="ti ti-alert-triangle"></i>
 </div>
 </div>
 <div class="text-[10px] text-rose-600 font-bold mt-3">
 @if($lowStockItems->count() > 0)
 {{ $lowStockItems->first()->fuel_type }}
 @else
 None
 @endif
 </div>
 </div>
 </div>
 <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
 <div class="bg-white border border-slate-300 overflow-hidden">
 <div class="px-5 py-4 border-b border-slate-300 bg-slate-50 flex items-center justify-between">
 <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
 <i class="ti ti-receipt text-slate-600"></i> My sales today
 </h3>
 <a href="{{ url('/staff/my-sales') }}" class="text-[11px] font-semibold text-sky-600 hover:underline">View all</a>
 </div>
 <div class="divide-y divide-slate-200 px-5">
 @forelse($todaySales as $sale)
 <div class="py-3.5 flex items-center justify-between gap-2">
 <div class="truncate">
 <div class="text-xs font-bold text-slate-800 truncate">{{ $sale->fuel_name }}</div>
 <div class="text-[10px] text-slate-500 mt-0.5 truncate">{{ number_format($sale->quantity_liters, 0) }} L · ₱{{ number_format($sale->price_per_liter, 2) }}/L · {{ \Carbon\Carbon::parse($sale->sale_date)->format('h:i A') }}</div>
 </div>
 <div class="text-right shrink-0 flex items-center gap-4">
 <span class="text-xs font-bold text-slate-800">₱ {{ number_format($sale->total_amount, 0) }}</span>
 <span class="text-[10px] font-bold text-slate-600 uppercase tracking-wider">{{ ucfirst($sale->payment_method) }}</span>
 </div>
 </div>
 @empty
 <div class="py-6 text-center text-xs text-slate-400">No sales recorded today yet.</div>
 @endforelse
 </div>
 </div>
 <div class="bg-white border border-slate-300 overflow-hidden">
 <div class="px-5 py-4 border-b border-slate-300 bg-slate-50 flex items-center justify-between">
 <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
 <i class="ti ti-database text-slate-600"></i> Current stock levels
 </h3>
 <a href="{{ url('/staff/inventory') }}" class="text-[11px] font-semibold text-sky-600 hover:underline">View all</a>
 </div>
 <div class="divide-y divide-slate-200 px-5">
 @foreach($stockLevels as $stock)
 <div class="py-4 flex items-center justify-between gap-2">
 <div class="truncate">
 <div class="text-xs font-bold text-slate-800 truncate">{{ $stock->fuel_type }}</div>
 <div class="text-[10px] text-slate-400 mt-0.5 truncate">Threshold: {{ number_format($stock->low_stock_threshold) }} L</div>
 </div>
 <div class="text-right shrink-0 flex items-center gap-4">
 <div class="text-xs font-bold {{ $stock->stock_status === 'LOW' ? 'text-rose-600' : 'text-slate-800' }}">{{ number_format($stock->current_stock_liters) }} L</div>
 <span class="text-[10px] font-bold uppercase tracking-wider {{ $stock->stock_status === 'LOW' ? 'text-rose-600' : 'text-emerald-600' }}">{{ $stock->stock_status }}</span>
 </div>
 </div>
 @endforeach
 </div>
 </div>
 </div>
 <div class="bg-white border border-slate-300 overflow-hidden">
 <div class="px-5 py-4 border-b border-slate-300 bg-slate-50 flex items-center justify-between">
 <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
 <i class="ti ti-history text-slate-600"></i> My sales history
 </h3>
 <a href="{{ url('/staff/my-sales') }}" class="text-[11px] font-semibold text-sky-600 hover:underline">Full history</a>
 </div>
 <div class="p-5">
 <div class="overflow-x-auto">
 <table id="salesTable" class="display w-full whitespace-nowrap">
 <thead>
 <tr>
 <th>Ref #</th>
 <th>Fuel type</th>
 <th>Liters</th>
 <th>Price/L</th>
 <th>Total</th>
 <th>Payment</th>
 <th>Date & Time</th>
 </tr>
 </thead>
 <tbody>
 @foreach($salesHistory as $sale)
 <tr>
 <td class="font-mono text-xs">TXN-{{ str_pad($sale->id, 4, '0', STR_PAD_LEFT) }}</td>
 <td class="font-bold text-slate-800">{{ $sale->fuel_name }}</td>
 <td>{{ number_format($sale->quantity_liters, 2) }}</td>
 <td>₱ {{ number_format($sale->price_per_liter, 2) }}</td>
 <td class="font-bold">₱ {{ number_format($sale->total_amount, 2) }}</td>
 <td><span class="text-xs font-semibold text-slate-700">{{ ucfirst($sale->payment_method) }}</span></td>
 <td class="text-slate-500 text-xs">{{ \Carbon\Carbon::parse($sale->sale_date)->format('M d, Y h:i A') }}</td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
 </div>
 </div>
 <div class="bg-white border border-slate-300 overflow-hidden">
 <div class="px-5 py-4 border-b border-slate-300 bg-slate-50 flex items-center justify-between">
 <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
 <i class="ti ti-droplet text-slate-600"></i> Available petrol types
 </h3>
 <span class="text-[9px] font-bold text-slate-400 bg-slate-50 border border-slate-200 px-2 py-0.5">Read only</span>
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
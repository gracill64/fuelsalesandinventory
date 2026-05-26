@extends('layouts.staff')
@section('title', 'Sales History')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/staff-sales-history.css') }}">
@endsection
@section('content')
<!-- Header -->
<div class="bg-white border border-slate-300 p-5">
 <h2 class="text-lg font-bold text-slate-800">Sales History</h2>
 <p class="text-xs text-slate-500 mt-0.5">View all your past sales transactions.</p>
</div>

<!-- Table -->
<div class="bg-white border border-slate-300">
 <div class="p-5 overflow-x-auto">
 <table id="salesHistoryTable" class="display w-full text-xs">
 <thead>
 <tr>
 <th>ID</th>
 <th>Fuel Type</th>
 <th>Qty (L)</th>
 <th>Price/L</th>
 <th>Total</th>
 <th>Payment</th>
 <th>Reference</th>
 <th>Date</th>
 </tr>
 </thead>
 <tbody>
 @foreach($sales as $sale)
 <tr>
 <td class="font-mono font-bold text-slate-500">{{ $sale->id }}</td>
 <td class="font-bold text-slate-800">{{ $sale->fuel_name }}</td>
 <td class="font-bold">{{ number_format($sale->quantity_liters, 2) }} L</td>
 <td class="text-slate-600">₱ {{ number_format($sale->price_per_liter, 2) }}</td>
 <td class="font-bold text-emerald-700">₱ {{ number_format($sale->total_amount, 2) }}</td>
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
 <td class="font-mono text-slate-400">{{ $sale->transaction_ref ?? '—' }}</td>
 <td class="text-slate-400">{{ \Carbon\Carbon::parse($sale->sale_date)->format('M d, Y h:i A') }}</td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/js/staff-sales-history.js') }}"></script>
@endsection
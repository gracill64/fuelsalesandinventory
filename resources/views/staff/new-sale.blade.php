@extends('layouts.staff')
@section('title', 'Record New Sale')
@section('content')
 <form id="dispenseForm" class="grid grid-cols-1 md:grid-cols-2 gap-5">
 @csrf
 <div class="bg-white border border-slate-300 p-4 flex flex-col justify-between">
 <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider border-b border-slate-200 pb-2 mb-3">
 1. Select Petrol Type
 </h2>
 <div class="grid grid-cols-1 gap-2.5" id="petrolSelectGrid"></div>
 </div>
 <div class="space-y-4">
 <div class="bg-white border border-slate-300 p-4">
 <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider border-b border-slate-200 pb-2 mb-3">
 2. Dispense Calculation
 </h2>
 <div class="grid grid-cols-2 gap-3">
 <div>
 <label for="litersInput" class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-tight">Liters (L)</label>
 <input type="number" step="0.01" min="0.1" id="litersInput" name="quantity_liters" required class="flat-input text-xs" placeholder="Enter liters">
 </div>
 <div>
 <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase tracking-tight">Price Per Liter</label>
 <input type="text" id="priceDisplay" readonly class="flat-input text-xs" value="₱ 0.00">
 </div>
 </div>
 <div class="mt-4 p-3 bg-slate-50 border border-slate-200 flex justify-between items-center">
 <div>
 <span class="text-[9px] font-bold text-slate-500 uppercase tracking-wider block">Estimated Total</span>
 <span class="text-[10px] text-slate-400 block" id="calculationNotice">Please input dispensed liters.</span>
 </div>
 <div class="text-right">
 <span class="text-xl font-extrabold text-slate-800" id="totalDisplay">₱ 0.00</span>
 </div>
 </div>
 </div>
 <div class="bg-white border border-slate-300 p-4">
 <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider border-b border-slate-200 pb-2 mb-3">
 3. Payment & Reference
 </h2>
 <div class="grid grid-cols-2 gap-3">
 <div>
 <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">Transaction Ref</label>
 <input type="text" id="transactionRefDisplay" name="transaction_ref" readonly class="flat-input font-mono text-xs" value="TXN-XXXXXX">
 </div>
 <div>
 <label for="paymentMethod" class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">Method</label>
 <select id="paymentMethod" name="payment_method" class="flat-input text-xs" required>
 <option value="" disabled selected>Select payment...</option>
 <option value="cash">Cash</option>
 <option value="gcash">GCash</option>
 <option value="card">Card</option>
 <option value="paymaya">PayMaya</option>
 </select>
 </div>
 </div>
 </div>
 <input type="hidden" id="selectedFuelId" name="fuel_type_id" value="">
 <input type="hidden" id="pricePerLiter" name="price_per_liter" value="">
 <input type="hidden" id="totalAmount" name="total_amount" value="">
 <div id="stockAlertBox" class="hidden p-3 border flex items-start gap-2.5">
 <i id="alertIcon" class="ti text-base mt-0.5"></i>
 <div class="text-[11px]">
 <span class="font-bold block" id="stockAlertTitle">Inventory Alert</span>
 <span class="mt-0.5 block" id="stockAlertMessage">Stock status notice.</span>
 </div>
 </div>
 <div id="statusMessage" class="hidden p-3 border text-xs text-center font-bold"></div>
 <div class="grid grid-cols-2 gap-3">
 <button type="submit" id="submitBtn" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 text-xs transition-colors">
 Dispense & Complete
 </button>
 <a href="{{ url('/staff/dashboard') }}" class="bg-slate-300 hover:bg-slate-400 text-slate-800 font-bold py-2.5 text-xs flex items-center justify-center transition-colors">
 Cancel
 </a>
 </div>
 </div>
 </form>
 <div id="receiptModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
 <div class="bg-white w-full max-w-sm overflow-hidden border border-slate-300 flex flex-col justify-between">
 <div class="p-5 border-b border-dashed border-slate-300 text-center">
 <div class="w-10 h-10 bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg mx-auto mb-2">
 <i class="ti ti-circle-check"></i>
 </div>
 <h3 class="text-sm font-bold text-slate-800">Sale Successfully Logged</h3>
 <p class="text-[10px] text-slate-500 font-mono mt-0.5" id="receiptTxnId">TXN-0000</p>
 </div>
 <div class="p-5 space-y-3">
 <div class="flex justify-between text-xs"><span class="text-slate-400">Fuel Type:</span><span class="font-bold text-slate-800" id="receiptFuel"></span></div>
 <div class="flex justify-between text-xs"><span class="text-slate-400">Dispensed Volume:</span><span class="font-bold text-slate-800" id="receiptLiters"></span></div>
 <div class="flex justify-between text-xs"><span class="text-slate-400">Price per Liter:</span><span class="font-bold text-slate-800" id="receiptRate"></span></div>
 <div class="flex justify-between text-xs"><span class="text-slate-400">Payment Channel:</span><span class="font-bold text-slate-800" id="receiptPayment"></span></div>
 <div class="flex justify-between text-xs"><span class="text-slate-400">Staff:</span><span class="font-bold text-slate-800">{{ session('user_full_name') }}</span></div>
 <div class="border-t border-slate-200 pt-2.5 flex justify-between items-center">
 <span class="text-[9px] font-bold text-slate-500 uppercase tracking-wider">Total amount paid</span>
 <h3 class="text-xl font-bold text-slate-800" id="receiptTotal">₱ 0.00</h3>
 </div>
 </div>
 <div class="p-5 bg-slate-50 border-t border-slate-200 flex gap-2">
 <button id="receiptNewSaleBtn" class="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 text-xs transition-colors">
 New Sale
 </button>
 <a href="{{ url('/staff/dashboard') }}" class="bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 font-semibold px-4 py-2 text-xs transition-colors flex items-center justify-center">
 Dashboard
 </a>
 </div>
 </div>
 </div>
@endsection
@section('scripts')
<script>
 var fuelTypes = @json($fuelTypes);
 var inventory = @json($inventory);
</script>
<script src="{{ asset('assets/js/new-sale.js') }}"></script>
@endsection
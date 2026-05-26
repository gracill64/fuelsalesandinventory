@extends('layouts.admin')
@section('title', 'Stock-In Records')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-stock-receipts.css') }}">
@endsection
@section('content')
<!-- Header -->
<div class="bg-white border border-slate-300 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
 <div>
 <h2 class="text-lg font-bold text-slate-800">Stock-In Records</h2>
 <p class="text-xs text-slate-500 mt-0.5">Track fuel deliveries and stock receipts from suppliers.</p>
 </div>
 <button id="openAddModal" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs flex items-center gap-2">
 <i class="ti ti-plus"></i> Add Stock Receipt
 </button>
</div>
<!-- Table -->
<div class="bg-white border border-slate-300 mt-4">
 <div class="p-5 overflow-x-auto">
 <table id="stockTable" class="display w-full text-xs">
 <thead>
 <tr>
 <th>ID</th>
 <th>Fuel Type</th>
 <th>Quantity (L)</th>
 <th>Cost/Liter</th>
 <th>Total Cost</th>
 <th>Supplier</th>
 <th>Receipt No.</th>
 <th>Received By</th>
 <th>Date Received</th>
 <th>Actions</th>
 </tr>
 </thead>
 <tbody>
 @foreach($stockReceipts as $stock)
 <tr>
 <td class="font-mono font-bold text-slate-500">{{ $stock->id }}</td>
 <td class="font-bold text-slate-800">{{ $stock->fuel_name }}</td>
 <td class="font-bold">{{ number_format($stock->quantity_liters, 2) }} L</td>
 <td class="text-slate-700">₱{{ number_format($stock->cost_per_liter, 2) }}</td>
 <td class="font-bold text-emerald-600">₱{{ number_format($stock->total_cost, 2) }}</td>
 <td class="text-slate-700">{{ $stock->supplier_name }}</td>
 <td class="font-mono text-slate-500">{{ $stock->receipt_number ?? '—' }}</td>
 <td class="text-slate-500">{{ $stock->added_by_name }}</td>
 <td class="text-slate-400">{{ \Carbon\Carbon::parse($stock->received_at)->format('M d, Y') }}</td>
 <td>
 <button class="edit-btn text-sky-600 hover:underline font-bold mr-2"
 data-id="{{ $stock->id }}"
 data-fuel-type-id="{{ $stock->fuel_type_id }}"
 data-quantity="{{ $stock->quantity_liters }}"
 data-cost="{{ $stock->cost_per_liter }}"
 data-supplier="{{ $stock->supplier_name }}"
 data-receipt="{{ $stock->receipt_number }}"
 data-received="{{ \Carbon\Carbon::parse($stock->received_at)->format('Y-m-d') }}">Edit</button>
 <button class="delete-btn text-rose-600 hover:underline font-bold"
 data-id="{{ $stock->id }}"
 data-name="Receipt #{{ $stock->id }} ({{ $stock->fuel_name }})">Delete</button>
 </td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
</div>
<!-- Add/Edit Modal -->
<div id="stockModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
 <div class="bg-white border border-slate-300 w-full max-w-sm p-5">
 <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-200">
 <h3 id="modalTitle" class="text-sm font-bold text-slate-800">Add Stock Receipt</h3>
 <button class="close-modal text-slate-400 hover:text-slate-600 text-lg"><i class="ti ti-x"></i></button>
 </div>
 <form id="stockForm">
 <input type="hidden" id="stockId" value="">
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Fuel Type</label>
 <select id="stockFuelType" class="flat-input" required>
 <option value="">Select fuel type</option>
 @foreach($fuelTypes as $fuel)
 <option value="{{ $fuel->id }}">{{ $fuel->name }} (₱{{ number_format($fuel->price_per_liter, 2) }}/L)</option>
 @endforeach
 </select>
 <span class="text-[10px] text-rose-500" id="fuelTypeError"></span>
 </div>
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Quantity (Liters)</label>
 <input type="number" step="0.01" min="0.01" id="stockQuantity" class="flat-input" placeholder="e.g. 5000" required>
 <span class="text-[10px] text-rose-500" id="quantityError"></span>
 </div>
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Cost Per Liter (₱)</label>
 <input type="number" step="0.01" min="0" id="stockCostPerLiter" class="flat-input" placeholder="e.g. 55.00" required>
 <span class="text-[10px] text-rose-500" id="costError"></span>
 </div>
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Supplier Name</label>
 <input type="text" id="stockSupplier" class="flat-input" placeholder="e.g. Petron Corp" required>
 <span class="text-[10px] text-rose-500" id="supplierError"></span>
 </div>
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Receipt Number (Optional)</label>
 <input type="text" id="stockReceipt" class="flat-input" placeholder="e.g. REC-20260101">
 <span class="text-[10px] text-rose-500" id="receiptError"></span>
 </div>
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Date Received</label>
 <input type="date" id="stockDate" class="flat-input" required>
 <span class="text-[10px] text-rose-500" id="dateError"></span>
 </div>
 <div id="formStatus" class="hidden text-xs p-2 text-center font-bold border mb-3"></div>
 <div class="flex gap-2">
 <button type="submit" id="submitBtn" class="flex-1 bg-slate-800 hover:bg-slate-700 text-white font-bold py-2.5 text-xs">Save</button>
 <button type="button" class="close-modal px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs">Cancel</button>
 </div>
 </form>
 </div>
</div>
<!-- Delete Modal -->
<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
 <div class="bg-white border border-slate-300 w-full max-w-sm p-5">
 <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-200">
 <h3 class="text-sm font-bold text-slate-800">Confirm Delete</h3>
 <button class="close-delete text-slate-400 hover:text-slate-600 text-lg"><i class="ti ti-x"></i></button>
 </div>
 <p class="text-xs text-slate-700 mb-1">Are you sure you want to delete <b id="deleteStockName" class="text-rose-600"></b>?</p>
 <p class="text-[10px] text-slate-400 mb-4">This will also subtract the quantity from inventory.</p>
 <input type="hidden" id="deleteStockId" value="">
 <div id="deleteStatus" class="hidden text-xs p-2 text-center font-bold border mb-3"></div>
 <div class="flex gap-2">
 <button id="confirmDeleteBtn" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold py-2.5 text-xs">Yes, Delete</button>
 <button class="close-delete px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs">Cancel</button>
 </div>
 </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/js/admin-stock-receipts.js') }}"></script>
@endsection
@extends('layouts.admin')
@section('title', 'Petrol Types')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-fuel-types.css') }}">
@endsection
@section('content')
<!-- Header -->
<div class="bg-white border border-slate-300 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
 <div>
 <h2 class="text-lg font-bold text-slate-800">Petrol Types</h2>
 <p class="text-xs text-slate-500 mt-0.5">Manage fuel types and pricing.</p>
 </div>
 <button id="openAddModal" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs flex items-center gap-2">
 <i class="ti ti-plus"></i> Add Petrol Type
 </button>
</div>
<!-- Table -->
<div class="bg-white border border-slate-300">
 <div class="p-5 overflow-x-auto">
 <table id="fuelTypesTable" class="display w-full text-xs">
 <thead>
 <tr>
 <th>ID</th>
 <th>Fuel Name</th>
 <th>Description</th>
 <th>Price/Liter</th>
 <th>Status</th>
 <th>Date Added</th>
 <th>Actions</th>
 </tr>
 </thead>
 <tbody>
 @foreach($fuelTypes as $fuel)
 <tr>
 <td class="font-mono font-bold text-slate-500">{{ $fuel->id }}</td>
 <td class="font-bold text-slate-800">{{ $fuel->name }}</td>
 <td class="text-slate-500">{{ $fuel->description ?? '—' }}</td>
 <td class="font-bold">₱ {{ number_format($fuel->price_per_liter, 2) }}</td>
 <td>
 @if($fuel->is_active)
 <span class="text-[9px] font-bold text-emerald-600 bg-emerald-50 border border-emerald-200 px-2 py-0.5 uppercase">Active</span>
 @else
 <span class="text-[9px] font-bold text-slate-400 bg-slate-50 border border-slate-200 px-2 py-0.5 uppercase">Inactive</span>
 @endif
 </td>
 <td class="text-slate-400">{{ \Carbon\Carbon::parse($fuel->created_at)->format('M d, Y') }}</td>
 <td>
 <button class="edit-btn text-sky-600 hover:underline font-bold mr-2"
 data-id="{{ $fuel->id }}"
 data-name="{{ $fuel->name }}"
 data-description="{{ $fuel->description }}"
 data-price="{{ $fuel->price_per_liter }}"
 data-active="{{ $fuel->is_active }}">Edit</button>
 <button class="delete-btn text-rose-600 hover:underline font-bold"
 data-id="{{ $fuel->id }}"
 data-name="{{ $fuel->name }}">Delete</button>
 </td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
</div>
<!-- Add/Edit Modal -->
<div id="fuelModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
 <div class="bg-white border border-slate-300 w-full max-w-sm p-5">
 <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-200">
 <h3 id="modalTitle" class="text-sm font-bold text-slate-800">Add Petrol Type</h3>
 <button class="close-modal text-slate-400 hover:text-slate-600 text-lg"><i class="ti ti-x"></i></button>
 </div>
 <form id="fuelForm">
 <input type="hidden" id="fuelId" value="">
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Fuel Name</label>
 <input type="text" id="fuelName" class="flat-input" placeholder="e.g. Unleaded 95" required>
 <span class="text-[10px] text-rose-500" id="nameError"></span>
 </div>
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Description</label>
 <input type="text" id="fuelDescription" class="flat-input" placeholder="e.g. Premium gasoline">
 <span class="text-[10px] text-rose-500" id="descriptionError"></span>
 </div>
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Price per Liter (₱)</label>
 <input type="number" step="0.01" min="0" id="fuelPrice" class="flat-input" placeholder="0.00" required>
 <span class="text-[10px] text-rose-500" id="priceError"></span>
 </div>
 <div class="mb-3" id="statusGroup" style="display:none;">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Status</label>
 <select id="fuelStatus" class="flat-input">
 <option value="1">Active</option>
 <option value="0">Inactive</option>
 </select>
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
 <p class="text-xs text-slate-700 mb-1">Are you sure you want to delete <b id="deleteFuelName" class="text-rose-600"></b>?</p>
 <p class="text-[10px] text-slate-400 mb-4">This action cannot be undone. If this fuel type has sales or inventory records, it will be deactivated instead.</p>
 <input type="hidden" id="deleteFuelId" value="">
 <div id="deleteStatus" class="hidden text-xs p-2 text-center font-bold border mb-3"></div>
 <div class="flex gap-2">
 <button id="confirmDeleteBtn" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold py-2.5 text-xs">Yes, Delete</button>
 <button class="close-delete px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs">Cancel</button>
 </div>
 </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/js/admin-fuel-types.js') }}"></script>
@endsection
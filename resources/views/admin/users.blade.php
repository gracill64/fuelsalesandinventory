@extends('layouts.admin')
@section('title', 'Staff Accounts')
@section('styles')
<link rel="stylesheet" href="{{ asset('assets/css/admin-users.css') }}">
@endsection
@section('content')
<!-- Header -->
<div class="bg-white border border-slate-300 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
 <div>
 <h2 class="text-lg font-bold text-slate-800">Staff Accounts</h2>
 <p class="text-xs text-slate-500 mt-0.5">Manage staff and admin user accounts.</p>
 </div>
 <button id="openAddModal" class="px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white font-bold text-xs flex items-center gap-2">
 <i class="ti ti-plus"></i> Add Staff
 </button>
</div>
<!-- Summary Cards -->
<div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
 <div class="bg-white border border-slate-300 p-4">
 <span class="text-[10px] font-bold text-slate-400 uppercase">Total Users</span>
 <div class="text-lg font-bold text-slate-800 mt-1">{{ $totalUsers }}</div>
 </div>
 <div class="bg-white border border-slate-300 p-4">
 <span class="text-[10px] font-bold text-slate-400 uppercase">Admins</span>
 <div class="text-lg font-bold text-sky-600 mt-1">{{ $totalAdmins }}</div>
 </div>
 <div class="bg-white border border-slate-300 p-4">
 <span class="text-[10px] font-bold text-slate-400 uppercase">Staff</span>
 <div class="text-lg font-bold text-emerald-600 mt-1">{{ $totalStaff }}</div>
 </div>
 <div class="bg-white border border-slate-300 p-4">
 <span class="text-[10px] font-bold text-slate-400 uppercase">Inactive</span>
 <div class="text-lg font-bold text-rose-600 mt-1">{{ $inactiveUsers }}</div>
 </div>
</div>
<!-- Table -->
<div class="bg-white border border-slate-300">
 <div class="p-5 overflow-x-auto">
 <table id="usersTable" class="display w-full text-xs">
 <thead>
 <tr>
 <th>ID</th>
 <th>Name</th>
 <th>Email</th>
 <th>Role</th>
 <th>Status</th>
 <th>Date Joined</th>
 <th>Actions</th>
 </tr>
 </thead>
 <tbody>
 @foreach($users as $user)
 <tr>
 <td class="font-mono font-bold text-slate-500">{{ $user->id }}</td>
 <td class="font-bold text-slate-800">{{ $user->first_name }} {{ $user->last_name }}</td>
 <td class="text-slate-500">{{ $user->email }}</td>
 <td>
 @if($user->role === 'admin')
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-sky-600 bg-sky-50 border-sky-200">Admin</span>
 @else
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-slate-600 bg-slate-50 border-slate-200">Staff</span>
 @endif
 </td>
 <td>
 @if($user->is_active)
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-emerald-600 bg-emerald-50 border-emerald-200">Active</span>
 @else
 <span class="text-[9px] font-bold uppercase px-2 py-0.5 border text-rose-600 bg-rose-50 border-rose-200">Inactive</span>
 @endif
 </td>
 <td class="text-slate-400">{{ \Carbon\Carbon::parse($user->created_at)->format('M d, Y') }}</td>
 <td>
 <button class="edit-btn text-sky-600 hover:underline font-bold mr-2"
 data-id="{{ $user->id }}"
 data-first-name="{{ $user->first_name }}"
 data-last-name="{{ $user->last_name }}"
 data-email="{{ $user->email }}"
 data-role="{{ $user->role }}"
 data-active="{{ $user->is_active }}">Edit</button>
 <button class="delete-btn text-rose-600 hover:underline font-bold"
 data-id="{{ $user->id }}"
 data-name="{{ $user->first_name }} {{ $user->last_name }}">Delete</button>
 </td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
</div>
<!-- Add/Edit Modal -->
<div id="userModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
 <div class="bg-white border border-slate-300 w-full max-w-sm p-5">
 <div class="flex justify-between items-center mb-4 pb-2 border-b border-slate-200">
 <h3 id="modalTitle" class="text-sm font-bold text-slate-800">Add Staff</h3>
 <button class="close-modal text-slate-400 hover:text-slate-600 text-lg"><i class="ti ti-x"></i></button>
 </div>
 <form id="userForm">
 <input type="hidden" id="userId" value="">
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">First Name</label>
 <input type="text" id="userFirstName" class="flat-input" placeholder="e.g. Juan" required>
 <span class="text-[10px] text-rose-500" id="firstNameError"></span>
 </div>
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Last Name</label>
 <input type="text" id="userLastName" class="flat-input" placeholder="e.g. Dela Cruz" required>
 <span class="text-[10px] text-rose-500" id="lastNameError"></span>
 </div>
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Email Address</label>
 <input type="email" id="userEmail" class="flat-input" placeholder="e.g. juan@fuelflow.com" required>
 <span class="text-[10px] text-rose-500" id="emailError"></span>
 </div>
 <div class="mb-3" id="passwordGroup">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Password <span id="passwordHint" class="text-slate-400"></span></label>
 <input type="password" id="userPassword" class="flat-input" placeholder="Min 6 characters">
 <span class="text-[10px] text-rose-500" id="passwordError"></span>
 </div>
 <div class="mb-3">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Role</label>
 <select id="userRole" class="flat-input" required>
 <option value="staff">Staff</option>
 <option value="admin">Admin</option>
 </select>
 <span class="text-[10px] text-rose-500" id="roleError"></span>
 </div>
 <div class="mb-3" id="statusGroup" style="display:none;">
 <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Status</label>
 <select id="userStatus" class="flat-input">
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
 <p class="text-xs text-slate-700 mb-1">Are you sure you want to delete <b id="deleteUserName" class="text-rose-600"></b>?</p>
 <p class="text-[10px] text-slate-400 mb-4">This will permanently remove the account and all related activity logs.</p>
 <input type="hidden" id="deleteUserId" value="">
 <div id="deleteStatus" class="hidden text-xs p-2 text-center font-bold border mb-3"></div>
 <div class="flex gap-2">
 <button id="confirmDeleteBtn" class="flex-1 bg-rose-600 hover:bg-rose-700 text-white font-bold py-2.5 text-xs">Yes, Delete</button>
 <button class="close-delete px-4 py-2.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs">Cancel</button>
 </div>
 </div>
</div>
@endsection
@section('scripts')
<script src="{{ asset('assets/js/admin-users.js') }}"></script>
@endsection
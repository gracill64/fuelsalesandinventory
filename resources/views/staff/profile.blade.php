@extends('layouts.staff')
@section('title', 'My Profile')
@section('content')
 <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
 <!-- Update Profile -->
 <div class="bg-white border border-slate-300 overflow-hidden">
 <div class="px-5 py-4 border-b border-slate-300 bg-slate-50">
 <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
 <i class="ti ti-user text-slate-600"></i> Update Profile
 </h3>
 </div>
 <div class="p-5">
 <form id="profileForm">
 @csrf
 <div class="grid grid-cols-2 gap-3 mb-4">
 <div>
 <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">First Name</label>
 <input type="text" id="first_name" name="first_name" value="{{ $user->first_name }}" required class="flat-input text-xs">
 <span class="field-error text-[10px] text-rose-500" id="firstNameError"></span>
 </div>
 <div>
 <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">Last Name</label>
 <input type="text" id="last_name" name="last_name" value="{{ $user->last_name }}" required class="flat-input text-xs">
 <span class="field-error text-[10px] text-rose-500" id="lastNameError"></span>
 </div>
 </div>
 <div class="mb-4">
 <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">Email</label>
 <input type="email" value="{{ $user->email }}" readonly class="flat-input text-xs bg-slate-50 cursor-not-allowed">
 </div>
 <div class="mb-4">
 <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">Phone</label>
 <input type="tel" id="phone" name="phone" value="{{ $user->phone }}" class="flat-input text-xs" placeholder="Enter phone number">
 </div>
 <div class="mb-4">
 <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">Address</label>
 <textarea id="address" name="address" rows="3" class="flat-input text-xs" placeholder="Enter address">{{ $user->address }}</textarea>
 </div>
 <div id="profileStatus" class="hidden text-xs p-2 mb-3 text-center font-bold"></div>
 <button type="submit" id="profileBtn" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2.5 px-4 text-xs transition-colors w-full">
 Update Profile
 </button>
 </form>
 </div>
 </div>
 <!-- Change Password -->
 <div class="bg-white border border-slate-300 overflow-hidden h-fit">
 <div class="px-5 py-4 border-b border-slate-300 bg-slate-50">
 <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider flex items-center gap-2">
 <i class="ti ti-lock text-slate-600"></i> Change Password
 </h3>
 </div>
 <div class="p-5">
 <form id="passwordForm">
 @csrf
 <div class="mb-4">
 <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">Current Password</label>
 <input type="password" id="current_password" name="current_password" required class="flat-input text-xs" placeholder="Enter current password">
 <span class="field-error text-[10px] text-rose-500" id="currentPasswordError"></span>
 </div>
 <div class="mb-4">
 <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">New Password</label>
 <input type="password" id="new_password" name="password" required class="flat-input text-xs" placeholder="Enter new password">
 <span class="field-error text-[10px] text-rose-500" id="newPasswordError"></span>
 </div>
 <div class="mb-4">
 <label class="block text-[10px] font-bold text-slate-500 mb-1 uppercase">Confirm New Password</label>
 <input type="password" id="password_confirmation" name="password_confirmation" required class="flat-input text-xs" placeholder="Confirm new password">
 <span class="field-error text-[10px] text-rose-500" id="confirmPasswordError"></span>
 </div>
 <div id="passwordStatus" class="hidden text-xs p-2 mb-3 text-center font-bold"></div>
 <button type="submit" id="passwordBtn" class="bg-sky-600 hover:bg-sky-700 text-white font-bold py-2.5 px-4 text-xs transition-colors w-full">
 Change Password
 </button>
 </form>
 </div>
 </div>
 </div>
@endsection
@section('scripts')
<script src="{{ asset('assets/js/staff-profile.js') }}"></script>
@endsection
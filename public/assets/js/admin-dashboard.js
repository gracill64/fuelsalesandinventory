$(document).ready(function () {
 $.ajaxSetup({
 headers: {
 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
 }
 });
 // Sidebar toggle
 var $toggleBtn = $('#toggle-sidebar-btn');
 var $closeBtn = $('#close-sidebar-btn');
 var $sidebar = $('#sidebar-drawer');
 var $backdrop = $('#sidebar-backdrop');
 function openSidebar() {
 $sidebar.removeClass('-translate-x-full');
 $backdrop.removeClass('hidden');
 setTimeout(function () {
 $backdrop.removeClass('opacity-0').addClass('opacity-100');
 }, 10);
 }
 function closeSidebar() {
 $sidebar.addClass('-translate-x-full');
 $backdrop.removeClass('opacity-100').addClass('opacity-0');
 setTimeout(function () {
 $backdrop.addClass('hidden');
 }, 300);
 }
 $toggleBtn.on('click', openSidebar);
 $closeBtn.on('click', closeSidebar);
 $backdrop.on('click', closeSidebar);
 // Logout
 $('#adminLogoutForm').on('submit', function (e) {
 e.preventDefault();
 var $form = $(this);
 $.ajax({
 url: $form.attr('action'),
 type: 'POST',
 data: $form.serialize(),
 dataType: 'json',
 success: function (response) {
 window.location.href = response.redirect || '/admin/login';
 },
 error: function () {
 window.location.href = '/admin/login';
 }
 });
 });
});
$(document).ready(function () {
 // CSRF Setup
 $.ajaxSetup({
 headers: {
 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
 }
 });
 // DataTables init
 if ($('#salesTable').length) {
 $('#salesTable').DataTable({
 pageLength: 5,
 lengthChange: false,
 searching: false,
 order: [[6, 'desc']],
 language: {
 info: '_START_–_END_ of _TOTAL_ records',
 paginate: { previous: '←', next: '→' }
 }
 });
 }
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
 // Logout via AJAX
 $('#logoutForm').on('submit', function (e) {
 e.preventDefault();
 var $form = $(this);
 $.ajax({
 url: $form.attr('action'),
 type: 'POST',
 data: $form.serialize(),
 dataType: 'json',
 success: function (response) {
 if (response.redirect) {
 window.location.href = response.redirect;
 } else {
 window.location.href = '/login';
 }
 },
 error: function () {
 window.location.href = '/login';
 }
 });
 });
});
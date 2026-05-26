$(function () {
 $.ajaxSetup({
 headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
 });
 // DataTable
 $('#logsTable').DataTable({
 pageLength: 15,
 lengthChange: false,
 order: [[0, 'desc']],
 language: {
 search: 'Search:',
 info: 'Showing _START_ to _END_ of _TOTAL_ logs',
 paginate: { previous: '←', next: '→' },
 emptyTable: 'No activity logs recorded yet.'
 }
 });
 // CLEAR LOGS MODAL
 $(document).on('click', '#clearLogsBtn', function () {
 $('#clearStatus').addClass('hidden');
 $('#confirmClearBtn').prop('disabled', false).text('Yes, Clear All');
 $('#clearModal').removeClass('hidden');
 });
 // CLOSE CLEAR
 $(document).on('click', '.close-clear', function () { $('#clearModal').addClass('hidden'); });
 $(document).on('click', '#clearModal', function (e) { if (e.target === this) $(this).addClass('hidden'); });
 // CONFIRM CLEAR
 $(document).on('click', '#confirmClearBtn', function () {
 var $btn = $(this);
 $btn.prop('disabled', true).text('Clearing...');
 $.ajax({
 url: '/admin/logs/clear',
 type: 'DELETE',
 dataType: 'json',
 success: function (res) {
 $('#clearStatus').removeClass('hidden').css({ background: '#ecfdf5', color: '#059669', borderColor: '#a7f3d0' }).text(res.message);
 setTimeout(function () { location.reload(); }, 800);
 },
 error: function (xhr) {
 var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Failed.';
 $('#clearStatus').removeClass('hidden').css({ background: '#fef2f2', color: '#dc2626', borderColor: '#fecaca' }).text(msg);
 $btn.prop('disabled', false).text('Yes, Clear All');
 }
 });
 });
});
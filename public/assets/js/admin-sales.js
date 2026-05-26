$(function () {
 $.ajaxSetup({
 headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
 });
 // DataTable
 $('#salesTable').DataTable({
 pageLength: 15,
 lengthChange: false,
 order: [[0, 'desc']],
 language: {
 search: 'Search:',
 info: 'Showing _START_ to _END_ of _TOTAL_ sales',
 paginate: { previous: '←', next: '→' },
 emptyTable: 'No sales transactions yet.'
 }
 });
 // DELETE MODAL
 $(document).on('click', '.delete-btn', function () {
 $('#deleteSaleId').val($(this).attr('data-id'));
 $('#deleteSaleName').text($(this).attr('data-name'));
 $('#deleteStatus').addClass('hidden');
 $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');
 $('#deleteModal').removeClass('hidden');
 });
 // CLOSE DELETE
 $(document).on('click', '.close-delete', function () { $('#deleteModal').addClass('hidden'); });
 $(document).on('click', '#deleteModal', function (e) { if (e.target === this) $(this).addClass('hidden'); });
 // CONFIRM DELETE
 $(document).on('click', '#confirmDeleteBtn', function () {
 var id = $('#deleteSaleId').val();
 var $btn = $(this);
 $btn.prop('disabled', true).text('Deleting...');
 $.ajax({
 url: '/admin/sales/' + id,
 type: 'DELETE',
 dataType: 'json',
 success: function (res) {
 $('#deleteStatus').removeClass('hidden').css({ background: '#ecfdf5', color: '#059669', borderColor: '#a7f3d0' }).text(res.message);
 setTimeout(function () { location.reload(); }, 800);
 },
 error: function (xhr) {
 var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Failed to delete.';
 $('#deleteStatus').removeClass('hidden').css({ background: '#fef2f2', color: '#dc2626', borderColor: '#fecaca' }).text(msg);
 $btn.prop('disabled', false).text('Yes, Delete');
 }
 });
 });
});
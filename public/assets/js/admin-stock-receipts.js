$(function () {
 $.ajaxSetup({
 headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
 });
 $('#stockTable').DataTable({
 pageLength: 10,
 lengthChange: false,
 order: [[0, 'desc']],
 language: {
 search: 'Search:',
 info: 'Showing _START_ to _END_ of _TOTAL_ records',
 paginate: { previous: '←', next: '→' },
 emptyTable: 'No stock receipts yet.'
 }
 });
 // ADD
 $(document).on('click', '#openAddModal', function () {
 $('#stockForm')[0].reset();
 $('#stockId').val('');
 clearErrors();
 $('#formStatus').addClass('hidden');
 $('#stockDate').val(new Date().toISOString().split('T')[0]);
 $('#modalTitle').text('Add Stock Receipt');
 $('#submitBtn').text('Save').prop('disabled', false);
 $('#stockModal').removeClass('hidden');
 });
 // EDIT
 $(document).on('click', '.edit-btn', function () {
 $('#stockForm')[0].reset();
 clearErrors();
 $('#formStatus').addClass('hidden');
 $('#stockId').val($(this).attr('data-id'));
 $('#stockFuelType').val($(this).attr('data-fuel-type-id'));
 $('#stockQuantity').val($(this).attr('data-quantity'));
 $('#stockCostPerLiter').val($(this).attr('data-cost'));
 $('#stockSupplier').val($(this).attr('data-supplier'));
 $('#stockReceipt').val($(this).attr('data-receipt'));
 $('#stockDate').val($(this).attr('data-received'));
 $('#modalTitle').text('Edit Stock Receipt');
 $('#submitBtn').text('Update').prop('disabled', false);
 $('#stockModal').removeClass('hidden');
 });
 // CLOSE MODAL
 $(document).on('click', '.close-modal', function () { $('#stockModal').addClass('hidden'); });
 $(document).on('click', '#stockModal', function (e) { if (e.target === this) $(this).addClass('hidden'); });
 // SUBMIT
 $(document).on('submit', '#stockForm', function (e) {
 e.preventDefault();
 var id = $('#stockId').val();
 var url = id ? '/admin/stock-receipts/' + id : '/admin/stock-receipts';
 var method = id ? 'PUT' : 'POST';
 var $btn = $('#submitBtn');
 $btn.prop('disabled', true).text('Saving...');
 clearErrors();
 $('#formStatus').addClass('hidden');
 $.ajax({
 url: url,
 type: method,
 data: {
 fuel_type_id: $('#stockFuelType').val(),
 quantity_liters: $('#stockQuantity').val(),
 cost_per_liter: $('#stockCostPerLiter').val(),
 supplier_name: $('#stockSupplier').val().trim(),
 receipt_number: $('#stockReceipt').val().trim() || '',
 received_at: $('#stockDate').val()
 },
 dataType: 'json',
 success: function (res) {
 $('#formStatus').removeClass('hidden').css({ background: '#ecfdf5', color: '#059669', borderColor: '#a7f3d0' }).text(res.message);
 setTimeout(function () { location.reload(); }, 800);
 },
 error: function (xhr) {
 $btn.prop('disabled', false).text(id ? 'Update' : 'Save');
 if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
 var err = xhr.responseJSON.errors;
 if (err.fuel_type_id) $('#fuelTypeError').text(err.fuel_type_id[0]);
 if (err.quantity_liters) $('#quantityError').text(err.quantity_liters[0]);
 if (err.cost_per_liter) $('#costError').text(err.cost_per_liter[0]);
 if (err.supplier_name) $('#supplierError').text(err.supplier_name[0]);
 if (err.receipt_number) $('#receiptError').text(err.receipt_number[0]);
 if (err.received_at) $('#dateError').text(err.received_at[0]);
 } else {
 var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Error. Try again.';
 $('#formStatus').removeClass('hidden').css({ background: '#fef2f2', color: '#dc2626', borderColor: '#fecaca' }).text(msg);
 }
 }
 });
 });
 // DELETE MODAL
 $(document).on('click', '.delete-btn', function () {
 $('#deleteStockId').val($(this).attr('data-id'));
 $('#deleteStockName').text($(this).attr('data-name'));
 $('#deleteStatus').addClass('hidden');
 $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');
 $('#deleteModal').removeClass('hidden');
 });
 $(document).on('click', '.close-delete', function () { $('#deleteModal').addClass('hidden'); });
 $(document).on('click', '#deleteModal', function (e) { if (e.target === this) $(this).addClass('hidden'); });
 // CONFIRM DELETE
 $(document).on('click', '#confirmDeleteBtn', function () {
 var id = $('#deleteStockId').val();
 var $btn = $(this);
 $btn.prop('disabled', true).text('Deleting...');
 $.ajax({
 url: '/admin/stock-receipts/' + id,
 type: 'DELETE',
 dataType: 'json',
 success: function (res) {
 $('#deleteStatus').removeClass('hidden').css({ background: '#ecfdf5', color: '#059669', borderColor: '#a7f3d0' }).text(res.message);
 setTimeout(function () { location.reload(); }, 800);
 },
 error: function (xhr) {
 var msg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Failed.';
 $('#deleteStatus').removeClass('hidden').css({ background: '#fef2f2', color: '#dc2626', borderColor: '#fecaca' }).text(msg);
 $btn.prop('disabled', false).text('Yes, Delete');
 }
 });
 });
 function clearErrors() {
 $('#fuelTypeError, #quantityError, #costError, #supplierError, #receiptError, #dateError').text('');
 }
});
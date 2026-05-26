$(function () {
 $.ajaxSetup({
 headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
 });
 $('#fuelTypesTable').DataTable({
 pageLength: 10,
 lengthChange: false,
 order: [[0, 'asc']],
 language: {
 search: 'Search:',
 info: 'Showing _START_ to _END_ of _TOTAL_ records',
 paginate: { previous: '←', next: '→' },
 emptyTable: 'No fuel types yet.'
 }
 });
 // ADD
 $(document).on('click', '#openAddModal', function () {
 $('#fuelForm')[0].reset();
 $('#fuelId').val('');
 $('#nameError, #descriptionError, #priceError').text('');
 $('#formStatus').addClass('hidden');
 $('#statusGroup').hide();
 $('#modalTitle').text('Add Petrol Type');
 $('#submitBtn').text('Save').prop('disabled', false);
 $('#fuelModal').removeClass('hidden');
 });
 // EDIT
 $(document).on('click', '.edit-btn', function () {
 $('#fuelForm')[0].reset();
 $('#nameError, #descriptionError, #priceError').text('');
 $('#formStatus').addClass('hidden');
 $('#fuelId').val($(this).attr('data-id'));
 $('#fuelName').val($(this).attr('data-name'));
 $('#fuelDescription').val($(this).attr('data-description') || '');
 $('#fuelPrice').val($(this).attr('data-price'));
 $('#fuelStatus').val($(this).attr('data-active'));
 $('#statusGroup').show();
 $('#modalTitle').text('Edit Petrol Type');
 $('#submitBtn').text('Update').prop('disabled', false);
 $('#fuelModal').removeClass('hidden');
 });
 // CLOSE ADD/EDIT
 $(document).on('click', '.close-modal', function () { $('#fuelModal').addClass('hidden'); });
 $(document).on('click', '#fuelModal', function (e) { if (e.target === this) $(this).addClass('hidden'); });
 // SUBMIT
 $(document).on('submit', '#fuelForm', function (e) {
 e.preventDefault();
 var id = $('#fuelId').val();
 var url = id ? '/admin/fuel-types/' + id : '/admin/fuel-types';
 var method = id ? 'PUT' : 'POST';
 var $btn = $('#submitBtn');
 $btn.prop('disabled', true).text('Saving...');
 $('#nameError, #descriptionError, #priceError').text('');
 var data = {
 name: $('#fuelName').val().trim(),
 description: $('#fuelDescription').val().trim(),
 price_per_liter: $('#fuelPrice').val()
 };
 if (id) data.is_active = $('#fuelStatus').val();
 $.ajax({
 url: url, type: method, data: data, dataType: 'json',
 success: function (res) {
 $('#formStatus').removeClass('hidden').css({ background: '#ecfdf5', color: '#059669', borderColor: '#a7f3d0' }).text(res.message);
 setTimeout(function () { location.reload(); }, 800);
 },
 error: function (xhr) {
 $btn.prop('disabled', false).text(id ? 'Update' : 'Save');
 if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
 var err = xhr.responseJSON.errors;
 if (err.name) $('#nameError').text(err.name[0]);
 if (err.description) $('#descriptionError').text(err.description[0]);
 if (err.price_per_liter) $('#priceError').text(err.price_per_liter[0]);
 } else {
 $('#formStatus').removeClass('hidden').css({ background: '#fef2f2', color: '#dc2626', borderColor: '#fecaca' }).text('Error. Try again.');
 }
 }
 });
 });
 // DELETE MODAL
 $(document).on('click', '.delete-btn', function () {
 $('#deleteFuelId').val($(this).attr('data-id'));
 $('#deleteFuelName').text($(this).attr('data-name'));
 $('#deleteStatus').addClass('hidden');
 $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');
 $('#deleteModal').removeClass('hidden');
 });
 // CLOSE DELETE
 $(document).on('click', '.close-delete', function () { $('#deleteModal').addClass('hidden'); });
 $(document).on('click', '#deleteModal', function (e) { if (e.target === this) $(this).addClass('hidden'); });
 // CONFIRM DELETE
 $(document).on('click', '#confirmDeleteBtn', function () {
 var id = $('#deleteFuelId').val();
 var $btn = $(this);
 $btn.prop('disabled', true).text('Deleting...');
 $.ajax({
 url: '/admin/fuel-types/' + id,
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
});
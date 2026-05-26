$(function () {
 $.ajaxSetup({
 headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
 });
 // DataTable
 $('#usersTable').DataTable({
 pageLength: 10,
 lengthChange: false,
 order: [[0, 'desc']],
 language: {
 search: 'Search:',
 info: 'Showing _START_ to _END_ of _TOTAL_ users',
 paginate: { previous: '←', next: '→' },
 emptyTable: 'No users registered yet.'
 }
 });
 // ADD
 $(document).on('click', '#openAddModal', function () {
 $('#userForm')[0].reset();
 $('#userId').val('');
 clearErrors();
 $('#formStatus').addClass('hidden');
 $('#statusGroup').hide();
 $('#passwordHint').text('');
 $('#userPassword').attr('required', true);
 $('#modalTitle').text('Add Staff');
 $('#submitBtn').text('Save').prop('disabled', false);
 $('#userModal').removeClass('hidden');
 });
 // EDIT
 $(document).on('click', '.edit-btn', function () {
 $('#userForm')[0].reset();
 clearErrors();
 $('#formStatus').addClass('hidden');
 $('#userId').val($(this).attr('data-id'));
 $('#userFirstName').val($(this).attr('data-first-name'));
 $('#userLastName').val($(this).attr('data-last-name'));
 $('#userEmail').val($(this).attr('data-email'));
 $('#userRole').val($(this).attr('data-role'));
 $('#userStatus').val($(this).attr('data-active'));
 $('#statusGroup').show();
 $('#passwordHint').text('(Leave blank to keep current)');
 $('#userPassword').removeAttr('required');
 $('#modalTitle').text('Edit Staff');
 $('#submitBtn').text('Update').prop('disabled', false);
 $('#userModal').removeClass('hidden');
 });
 // CLOSE MODAL
 $(document).on('click', '.close-modal', function () { $('#userModal').addClass('hidden'); });
 $(document).on('click', '#userModal', function (e) { if (e.target === this) $(this).addClass('hidden'); });
 // SUBMIT
 $(document).on('submit', '#userForm', function (e) {
 e.preventDefault();
 var id = $('#userId').val();
 var url = id ? '/admin/staff/' + id : '/admin/staff';
 var method = id ? 'PUT' : 'POST';
 var $btn = $('#submitBtn');
 $btn.prop('disabled', true).text('Saving...');
 clearErrors();
 var data = {
 first_name: $('#userFirstName').val().trim(),
 last_name: $('#userLastName').val().trim(),
 email: $('#userEmail').val().trim(),
 role: $('#userRole').val()
 };
 var password = $('#userPassword').val();
 if (password) data.password = password;
 if (id) data.is_active = $('#userStatus').val();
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
 if (err.first_name) $('#firstNameError').text(err.first_name[0]);
 if (err.last_name) $('#lastNameError').text(err.last_name[0]);
 if (err.email) $('#emailError').text(err.email[0]);
 if (err.password) $('#passwordError').text(err.password[0]);
 if (err.role) $('#roleError').text(err.role[0]);
 } else {
 $('#formStatus').removeClass('hidden').css({ background: '#fef2f2', color: '#dc2626', borderColor: '#fecaca' }).text('Error. Try again.');
 }
 }
 });
 });
 // DELETE MODAL
 $(document).on('click', '.delete-btn', function () {
 $('#deleteUserId').val($(this).attr('data-id'));
 $('#deleteUserName').text($(this).attr('data-name'));
 $('#deleteStatus').addClass('hidden');
 $('#confirmDeleteBtn').prop('disabled', false).text('Yes, Delete');
 $('#deleteModal').removeClass('hidden');
 });
 // CLOSE DELETE
 $(document).on('click', '.close-delete', function () { $('#deleteModal').addClass('hidden'); });
 $(document).on('click', '#deleteModal', function (e) { if (e.target === this) $(this).addClass('hidden'); });
 // CONFIRM DELETE
 $(document).on('click', '#confirmDeleteBtn', function () {
 var id = $('#deleteUserId').val();
 var $btn = $(this);
 $btn.prop('disabled', true).text('Deleting...');
 $.ajax({
 url: '/admin/staff/' + id,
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
 // HELPER
 function clearErrors() {
 $('#firstNameError, #lastNameError, #emailError, #passwordError, #roleError').text('');
 }
});
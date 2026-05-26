$(function () {
 $('#inventoryTable').DataTable({
 pageLength: 10,
 lengthChange: false,
 order: [[2, 'asc']],
 language: {
 search: 'Search:',
 info: 'Showing _START_ to _END_ of _TOTAL_ records',
 paginate: { previous: '←', next: '→' },
 emptyTable: 'No inventory records found.'
 }
 });
});
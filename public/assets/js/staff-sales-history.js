$(function () {
 $('#salesHistoryTable').DataTable({
 pageLength: 15,
 lengthChange: false,
 order: [[0, 'desc']],
 language: {
 search: 'Search:',
 info: 'Showing _START_ to _END_ of _TOTAL_ sales',
 paginate: { previous: '←', next: '→' },
 emptyTable: 'No sales yet. Start selling at Point of Sale!'
 }
 });
});
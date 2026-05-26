$(function () {
 $.ajaxSetup({
 headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
 });
 // Generate transaction reference
 function generateTxnRef() {
 var chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
 var ref = 'TXN-';
 for (var i = 0; i < 6; i++) {
 ref += chars.charAt(Math.floor(Math.random() * chars.length));
 }
 return ref;
 }
 $('#transactionRefDisplay').val(generateTxnRef());
 // Render fuel type cards
 function renderFuelTypes() {
 var grid = $('#petrolSelectGrid');
 grid.empty();
 if (!fuelTypes || fuelTypes.length === 0) {
 grid.html('<p class="text-xs text-slate-400">No fuel types available.</p>');
 return;
 }
 fuelTypes.forEach(function (fuel) {
 var stock = 0;
 inventory.forEach(function (inv) {
 if (inv.fuel_type_id == fuel.id) {
 stock = parseFloat(inv.current_stock_liters);
 }
 });
 var stockColor = stock > 2000 ? 'text-emerald-600' : (stock > 500 ? 'text-amber-600' : 'text-rose-600');
 var card = '<div class="fuel-card cursor-pointer border border-slate-200 hover:border-sky-400 p-3 transition-colors" ' +
 'data-id="' + fuel.id + '" ' +
 'data-name="' + fuel.name + '" ' +
 'data-price="' + fuel.price_per_liter + '" ' +
 'data-stock="' + stock + '">' +
 '<div class="flex justify-between items-center">' +
 '<span class="text-xs font-bold text-slate-800">' + fuel.name + '</span>' +
 '<span class="text-[10px] font-bold text-emerald-600">₱ ' + parseFloat(fuel.price_per_liter).toFixed(2) + '/L</span>' +
 '</div>' +
 '<div class="text-[10px] ' + stockColor + ' font-bold mt-1">Stock: ' + stock.toFixed(2) + ' L</div>' +
 '</div>';
 grid.append(card);
 });
 }
 renderFuelTypes();
 // Select fuel type
 $(document).on('click', '.fuel-card', function () {
 $('.fuel-card').removeClass('border-sky-500 bg-sky-50').addClass('border-slate-200');
 $(this).removeClass('border-slate-200').addClass('border-sky-500 bg-sky-50');
 var id = $(this).attr('data-id');
 var price = parseFloat($(this).attr('data-price'));
 var stock = parseFloat($(this).attr('data-stock'));
 var name = $(this).attr('data-name');
 $('#selectedFuelId').val(id);
 $('#pricePerLiter').val(price);
 $('#priceDisplay').val('₱ ' + price.toFixed(2));
 // Stock alert
 if (stock <= 0) {
 showStockAlert('danger', 'Out of Stock', name + ' has 0 liters available.');
 } else if (stock <= 500) {
 showStockAlert('warning', 'Low Stock Warning', name + ' only has ' + stock.toFixed(2) + ' liters left.');
 } else {
 $('#stockAlertBox').addClass('hidden');
 }
 calculateTotal();
 });
 // Calculate total
 function calculateTotal() {
 var liters = parseFloat($('#litersInput').val()) || 0;
 var price = parseFloat($('#pricePerLiter').val()) || 0;
 var total = liters * price;
 $('#totalAmount').val(total.toFixed(2));
 $('#totalDisplay').text('₱ ' + total.toFixed(2));
 if (liters > 0 && price > 0) {
 $('#calculationNotice').text(liters.toFixed(2) + ' L × ₱ ' + price.toFixed(2) + '/L');
 } else {
 $('#calculationNotice').text('Please input dispensed liters.');
 }
 }
 $(document).on('input', '#litersInput', function () {
 calculateTotal();
 });
 // Stock alert helper
 function showStockAlert(type, title, message) {
 var box = $('#stockAlertBox');
 box.removeClass('hidden');
 if (type === 'danger') {
 box.css({ background: '#fef2f2', borderColor: '#fecaca', color: '#dc2626' });
 $('#alertIcon').attr('class', 'ti ti-alert-circle text-base mt-0.5');
 } else {
 box.css({ background: '#fffbeb', borderColor: '#fde68a', color: '#d97706' });
 $('#alertIcon').attr('class', 'ti ti-alert-triangle text-base mt-0.5');
 }
 $('#stockAlertTitle').text(title);
 $('#stockAlertMessage').text(message);
 }
 // Submit form
 $(document).on('submit', '#dispenseForm', function (e) {
 e.preventDefault();
 var $btn = $('#submitBtn');
 var fuelId = $('#selectedFuelId').val();
 var liters = parseFloat($('#litersInput').val()) || 0;
 var payment = $('#paymentMethod').val();
 // Validation
 if (!fuelId) {
 showStatus('error', 'Please select a fuel type.');
 return;
 }
 if (liters <= 0) {
 showStatus('error', 'Please enter liters dispensed.');
 return;
 }
 if (!payment) {
 showStatus('error', 'Please select a payment method.');
 return;
 }
 $btn.prop('disabled', true).text('Processing...');
 $.ajax({
 url: '/staff/sales',
 type: 'POST',
 data: {
 fuel_type_id: fuelId,
 quantity_liters: liters,
 price_per_liter: $('#pricePerLiter').val(),
 total_amount: $('#totalAmount').val(),
 payment_method: payment,
 transaction_ref: $('#transactionRefDisplay').val()
 },
 dataType: 'json',
 success: function (res) {
 showStatus('success', res.message);
 $btn.prop('disabled', false).text('Dispense & Complete');
 // Show receipt modal
 var selectedCard = $('.fuel-card.border-sky-500');
 $('#receiptFuel').text(selectedCard.attr('data-name'));
 $('#receiptLiters').text(liters.toFixed(2) + ' L');
 $('#receiptRate').text('₱ ' + parseFloat($('#pricePerLiter').val()).toFixed(2));
 $('#receiptPayment').text(payment.charAt(0).toUpperCase() + payment.slice(1));
 $('#receiptTotal').text('₱ ' + parseFloat($('#totalAmount').val()).toFixed(2));
 $('#receiptTxnId').text($('#transactionRefDisplay').val());
 $('#receiptModal').removeClass('hidden');
 },
 error: function (xhr) {
 $btn.prop('disabled', false).text('Dispense & Complete');
 if (xhr.responseJSON && xhr.responseJSON.message) {
 showStatus('error', xhr.responseJSON.message);
 } else if (xhr.responseJSON && xhr.responseJSON.errors) {
 var firstErr = Object.values(xhr.responseJSON.errors)[0][0];
 showStatus('error', firstErr);
 } else {
 showStatus('error', 'Something went wrong. Try again.');
 }
 }
 });
 });
 // Status message
 function showStatus(type, msg) {
 var box = $('#statusMessage');
 box.removeClass('hidden');
 if (type === 'success') {
 box.css({ background: '#ecfdf5', color: '#059669', borderColor: '#a7f3d0' });
 } else {
 box.css({ background: '#fef2f2', color: '#dc2626', borderColor: '#fecaca' });
 }
 box.text(msg);
 }
 // New Sale button in receipt
 $(document).on('click', '#receiptNewSaleBtn', function () {
 $('#receiptModal').addClass('hidden');
 $('#dispenseForm')[0].reset();
 $('.fuel-card').removeClass('border-sky-500 bg-sky-50').addClass('border-slate-200');
 $('#selectedFuelId').val('');
 $('#pricePerLiter').val('');
 $('#totalAmount').val('');
 $('#priceDisplay').val('₱ 0.00');
 $('#totalDisplay').text('₱ 0.00');
 $('#calculationNotice').text('Please input dispensed liters.');
 $('#transactionRefDisplay').val(generateTxnRef());
 $('#stockAlertBox').addClass('hidden');
 $('#statusMessage').addClass('hidden');
 });
});
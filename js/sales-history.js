function loadSalesHistory() {
  const fromDate = $('#fromDate').val();
  const toDate = $('#toDate').val();
  const transactionCode = $('#transactionCode').val();

  $.ajax({
    url: '/html/sales-history.php',
    type: 'GET',
    data: {
      fromDate: fromDate,
      toDate: toDate,
      transactionCode: transactionCode
    },
    success: function(data) {
      $('#salesHistoryTable').html(data);
    },
    error: function(xhr, status, error) {
      $('#salesHistoryTable').html('<tr><td colspan="5">Error loading data.</td></tr>');
      console.error(error);
    }
  });
}

$(document).ready(function() {
  $('#fromDate, #toDate, #transactionCode').on('change keyup', loadSalesHistory);

  $('#salesHistoryModal').on('shown.bs.modal', function () {
    const today = new Date().toISOString().split('T')[0];
    
    if (!$('#fromDate').val()) $('#fromDate').val(today);
    if (!$('#toDate').val()) $('#toDate').val(today);

    loadSalesHistory();
  });

  $('#salesHistoryModal').on('click', '.btn-secondary.me-2', function() {
    console.log('Print Sales History button clicked'); 

    const fromDate = $('#fromDate').val();
    const toDate = $('#toDate').val();
    const transactionCode = $('#transactionCode').val();

    let url = 'sales-history-receipt.php?';

    if (fromDate && toDate) {
        url += `fromDate=${fromDate}&toDate=${toDate}&`;
    }

    if (transactionCode) {
        url += `transactionCode=${transactionCode}&`;
    }

    url = url.slice(0, -1);

    window.location.href = encodeURI(url);
  });
});


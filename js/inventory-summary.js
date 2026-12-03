fetch('/html/inventory-summary.php?action=top_sold')
  .then(res => res.json())
  .then(data => {
      const tbody = document.querySelector('#topSoldTable tbody');
      tbody.innerHTML = '';
      data.forEach((item, index) => {
          const row = document.createElement('tr');
          row.innerHTML = ` 
              <td>${index + 1}</td>
              <td>${item.prod_name}</td>
              <td>${item.total_quantity_sold}</td>
              <td>₱${parseFloat(item.total_sales).toFixed(2)}</td>
          `;
          tbody.appendChild(row);
      });
  })
  .catch(err => console.error('Top sold fetch error:', err));

// transactions data numbers
fetch('/html/inventory-summary.php?action=transaction_counts')
  .then(res => res.json())
  .then(data => {
      document.getElementById('transactionsToday').textContent = data.today;
      document.getElementById('transactionsWeek').textContent = data.this_week;
      document.getElementById('transactionsMonth').textContent = data.this_month;
  })
  .catch(err => console.error('Transaction count fetch error:', err));

// transactions data bar chart
fetch('/html/inventory-summary.php?action=transactions_bar_chart')
  .then(res => res.json())
  .then(data => {
    const labels = data.map(item => item.date);
    const counts = data.map(item => item.total_transactions);

    const ctx = document.getElementById('transactionsBarChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Transactions',
          data: counts,
          backgroundColor: 'rgba(54, 162, 235, 0.6)',
          borderColor: 'rgba(54, 162, 235, 1)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: 'Number of Transactions'
            }
          },
          x: {
            title: {
              display: true,
              text: 'Date'
            }
          }
        }
      }
    });
  })
  .catch(err => console.error('Transactions bar chart fetch error:', err));

// items sold numbers
fetch('/html/inventory-summary.php?action=items_sold_summary')
  .then(res => res.json())
  .then(data => {
    document.getElementById('soldToday').textContent = data.today_sold ?? 0;
    document.getElementById('soldWeek').textContent = data.last_7_days_sold ?? 0;
    document.getElementById('soldMonth').textContent = data.last_30_days_sold ?? 0;
  })
  .catch(err => console.error('Fetch items sold summary error:', err));

// items sold bar chart
fetch('/html/inventory-summary.php?action=items_sold_bar_chart')
  .then(res => res.json())
  .then(data => {
    const labels = data.map(item => item.date);
    const quantities = data.map(item => item.total_sold);

    const ctx = document.getElementById('itemsSoldBarChart').getContext('2d');
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Items Sold',
          data: quantities,
          backgroundColor: 'rgba(0, 255, 47, 0.6)',
          borderColor: 'rgb(0, 255, 47)',
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: {
            beginAtZero: true,
            title: {
              display: true,
              text: 'Quantity'
            }
          },
          x: {
            title: {
              display: true,
              text: 'Date'
            }
          }
        }
      }
    });
  })
  .catch(err => console.error('Items sold bar chart fetch error:', err));



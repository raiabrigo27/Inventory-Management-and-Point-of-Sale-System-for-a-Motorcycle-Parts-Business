let cart = JSON.parse(localStorage.getItem('cart')) || [];
let total = 0;

document.addEventListener("DOMContentLoaded", function () {
  const addBtn = document.getElementById("add-btn");
  if (addBtn) {
    addBtn.addEventListener("click", handleAddProduct);
  } else {
    console.warn('No #add-btn found in the DOM.');
  }

  renderCart();
  refreshTransactionInfo();
});

document.getElementById('checkout-btn').addEventListener('click', function () {
  const salesNo = document.getElementById('sales-span').textContent;
  const transactionNo = document.getElementById('transaction-span').textContent;
  const date = document.getElementById('date-span').textContent;
  const payment_amount = parseFloat($('#payment_amount').val()) || 0;
  const amountDue = total;
  const change_amount = parseFloat($('#change_amount').val()) || 0;
  const paymentMethod = $('input[name="paymentMethod"]:checked').val() || 'Cash';

  if (cart.length === 0) {
    alert('Cart is empty!');
    return;
  }

  if (payment_amount < amountDue) {
    alert('Insufficient payment amount.');
    return;
  }
  //laman ng cart payload
  const payload = {
    cart,
    sales_no: salesNo,
    transaction_number: transactionNo,
    date: date,
    payment_amount: payment_amount,
    amount_due: amountDue,
    change_amount: change_amount,
    payment_method: paymentMethod
  };

  console.log("Payload to send:", payload);

  fetch('pos-checkout.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(payload)
})
.then(res => res.json())
.then(data => {
    if (data.success) {
        alert("Checkout complete!");
        localStorage.removeItem('cart');
        cart = [];
        renderCart();
        refreshTransactionInfo();

        //redirect sa pdf
        window.location.href = data.pdf_url;
    } else {
        alert("Checkout failed: " + data.message);
    }
})
.catch(err => {
    console.error("Checkout failed:", err);
    alert("Checkout error!");
});

});

// calcu ng sukli
function calculateChange() {
  const totalText = $('#checkout-total strong').text().trim();
  const total = parseFloat(totalText.replace(/[^\d.]/g, '')) || 0;
  const paymentAmount = parseFloat($('#payment_amount').val()) || 0;
  const change = paymentAmount - total;

  if (!isNaN(change) && change >= 0) {
    $('#change_amount').val(change.toFixed(2));
    $('[data-bs-target="#printReceiptModal"]').prop('disabled', false);
  } else {
    $('#change_amount').val('');
    $('[data-bs-target="#printReceiptModal"]').prop('disabled', true);
  }
}

//para sa transaction at sales no
function refreshTransactionInfo() {
  fetch('get-transactioninfo.php')
    .then(res => res.json())
    .then(data => {
      document.getElementById('date-span').textContent = data.date;
      document.getElementById('transaction-span').textContent = 'TXN-' + String(data.transactions_next_id).padStart(5, '0');
      document.getElementById('sales-span').textContent = data.sales_next_id;
    });
}

//connection ng calcChange sa checkout
$(document).ready(function () {
  $('#payment_amount').on('input', function () {
    calculateChange();
  });
});

//pangrender ng cart
function renderCart() {
  const cartBody = document.getElementById('cart-body');
  const purchaseDetails = document.getElementById('purchase-details');
  const checkoutTotal = document.getElementById('checkout-total');
  const totalText = document.getElementById('total-text');
  if (!cartBody) return;

  total = 0;
  cartBody.innerHTML = '';
  purchaseDetails.innerHTML = '';
  checkoutTotal.innerHTML = '';
  totalText.innerHTML = '';

  if (cart.length === 0) {
    cartBody.innerHTML = '<tr><td colspan="6" class="text-center">Cart is empty.</td></tr>';
    checkoutTotal.innerHTML = '<strong>Total:</strong>';
    totalText.innerHTML = 'TOTAL: ₱0.00';
    return;
  }

  cart.forEach((item, index) => {
    const itemPrice = parseFloat(item.price) || 0;
    const itemTotal = itemPrice * item.quantity;
    total += itemTotal;

    let bundleContent = '';
    if (item.type === 'bundle' && item.bundleItems && item.bundleItems.length > 0) {
      bundleContent = '<ul>';
      item.bundleItems.forEach(subItem => {
        bundleContent += `<li>${subItem.name} x${subItem.qty}</li>`;
      });
      bundleContent += '</ul>';
    }

    //format ng cart
    cartBody.innerHTML += `
      <tr>
        <td>
          ${item.type === 'bundle' ? 
            'Bundle: ' + item.name + bundleContent : 
            item.name
          }
        </td>
        <td>${item.brand || '-'}</td>
        <td>₱${itemPrice.toFixed(2)}</td>
        <td>${item.quantity}</td>
        <td>₱${itemTotal.toFixed(2)}</td>
        <td><button onclick="removeItem(${index})" class="btn btn-sm btn-danger">Remove</button></td>
      </tr>
    `;

    //format ng checkout details
    purchaseDetails.innerHTML += `
      <tr>
        <td>${item.name}</td>
        <td>${item.quantity}</td>
        <td>₱${itemTotal.toFixed(2)}</td>
      </tr>
    `;
  });

  //format para sa total
  totalText.innerHTML = `<h3>TOTAL: ₱${total.toFixed(2)}</h3>`;
  checkoutTotal.innerHTML = `<strong>Total: ₱${total.toFixed(2)}</strong>`;
}

//add to cart function na may product at bundle
//p sa product b sa bundle bago id
function addToCart(product) {
  let uniqueId = `${product.type}-${product.id}`;
  let existingItem = cart.find(item => item.uniqueId === uniqueId);

  //check kung may stock pa bago ipasok bundle
  if (product.isBundle) {
    if (product.stock <= 0) {
      alert(`Cannot add bundle "${product.name}". Insufficient stock.`);
      return;
    }

    if (existingItem) {
      if (existingItem.quantity + 1 > product.stock) {
        alert(`Only ${product.stock} units left for bundle "${product.name}".`);
        return;
      }
    }
  } else { 
    //sa product naman checking neto
    if (existingItem) {
      if (existingItem.quantity + 1 > product.stock) {
        alert(`Only ${product.stock} units available for "${product.name}".`);
        return;
      }
    } else {
      if (product.stock <= 0) {
        alert(`Product "${product.name}" is out of stock.`);
        return;
      }
    }
  }

  if (existingItem) {
    existingItem.quantity += 1;
  } else {
    cart.push({
      ...product,
      quantity: 1,
      uniqueId
    });
  }

  localStorage.setItem('cart', JSON.stringify(cart));
  renderCart();
  console.log(cart);
}

//connection sa add product button ng cart
function handleAddProduct() {
  const codeInput = document.querySelector('.productenter input');
  const code = codeInput.value.trim();

  if (!code) {
    alert("Please enter a product code.");
    return;
  }

  fetch(`pos-getproduct.php?code=${code}`)
    .then(res => res.json())
    .then(product => {
      if (product && product.id) {
        const productWithType = {
          ...product,
          type: product.isBundle ? 'bundle' : 'product',
          uniqueId: product.isBundle ? `bundle-${product.id}` : `product-${product.id}`
        };

        if (product.isBundle) {
          if (confirm(`"${product.name}" is a bundle. Do you want to add it?`)) {
            addToCart(productWithType);
          }
        } else {
          addToCart(productWithType);
        }
        codeInput.value = '';
      } else {
        alert('Product not available.');
      }
    })
    .catch(err => {
      console.error("Fetch error:", err);
      alert("Error fetching product.");
    });
}

function removeItem(index) {
  if (index >= 0 && index < cart.length) {
    cart.splice(index, 1);
    localStorage.setItem('cart', JSON.stringify(cart));
    renderCart();
  }
}

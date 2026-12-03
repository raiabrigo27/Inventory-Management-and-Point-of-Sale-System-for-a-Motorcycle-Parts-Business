<?php
include "db_connection.php";
session_start();

//Check if the user is logged in, if
//not then redirect them to the login page
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS</title>
    <link rel="stylesheet" href="/css/interface.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<!-- HEADER -->
<div class="container-fluid title-part d-flex justify-content-center px-4">
  <div class="d-flex align-items-center gap-3">
    <!-- Left Logo -->
    <img src="/images/logo.png" alt="Left Logo" class="title-logo">
    
    <!-- Title -->
    <h1 class="m-0 text-center">
      <span style="color: black; text-shadow: -1px -1px 0 white, 1px -1px 0 white, -1px 1px 0 white, 1px 1px 0 white;">M</span><span style="color: red; text-shadow: -1px -1px 0 white, 1px -1px 0 white, -1px 1px 0 white, 1px 1px 0 white;">D</span>
      MOTORCYCLE AND AUTOMOTIVE WIRING SERVICES
    </h1>
    
    <!-- Right Logo -->
    <img src="/images/logo.png" alt="Right Logo" class="title-logo">
  </div>
</div>
  
  
    <div class="container-fluid main-container">
        <div class="history mt-2 me-4">
            <button type="button" class="btn btn-secondary border-white" data-bs-toggle="modal" data-bs-target="#salesHistoryModal">
                Show Sales History
              </button>
        </div>
        <div class="container-fluid total d-flex justify-content-between align-items-center">
            <h3 class="total-text" name="total-text" id="total-text">TOTAL:</h3>
            <h2 class="amount"></h2>
        </div>
    </div>
    <div class="purchase container-fluid mt-4">
        <div class="row">
          <!-- Left Side: Purchase Cart -->
          <div class="col-md-7">
            <div class="cart border border-dark p-3" style="min-height: 500px; background-color: white;">
              <h4>Purchase Cart</h4>
              <div class="table-wrapper" style="max-height: 400px; overflow-y: auto; position:sticky;">
                <table class="table table-borderless mb-0">
                  <tbody id="cart-body">
                  </tbody>
                </table>
              </div>
            </div>              
          
            <div class="text-center mt-3 mb-3">
              <button type="button" class="btn btn-secondary w-50 border border-white" data-bs-toggle="modal" data-bs-target="#checkoutModal">
                Check out
              </button>                           
              </div>
          </div>
          
          <!-- Right Side: Product and Transaction Details -->
          <div class="col-md-5 d-flex flex-column transaction">
            <div class="border border-dark p-3 mb-3 flex-fill" style="background-color: white;" >
              <h5>Product Details</h5>
                <div class="productenter mt-3">
                <input type="text" class="form-control" placeholder="Enter product code (EG: P1/B9001)">
                </div>
                <div class="text-center mt-3 mb-3">
                  <button id="add-btn" class="btn btn-secondary sales-history py-2">ADD PRODUCT</button>
                </div>
            </div>
          
            <div class="border border-dark p-3 flex-fill" style="background-color: white;">
                <h5>Transaction Details</h5>
              
                <div class="mt-4 mb-3">
                  <label class="form-label">Date:</label>
                  <span id="date-span"></span>
                </div>
                
                <div class="mb-3" id="transaction_no">
                  <label class="form-label">Transaction No.:</label>
                  <span id="transaction-span"></span>
                </div>
                
                <div class="mb-3">
                  <label class="form-label">Sales No.:</label>
                  <span id="sales-span"></span>
                </div>
            </div>              
              
            <div class="d-flex justify-content-between mt-3 mb-3 gap-2">
              <button class="btn btn-secondary w-50 py-3 border-white" onclick="showLoadingModal('inventory')">GO TO INVENTORY</button>
              <a href="logout.php" class="btn btn-secondary w-50 py-3 border-white">LOG OUT</a>
            </div>
          </div>          
        </div>
    </div>   
    <!-- Sales History Modal -->
  <div class="modal fade" id="salesHistoryModal" tabindex="-1" aria-labelledby="salesHistoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" style="max-width: 90%;">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="salesHistoryModalLabel">Sales History</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="d-flex justify-content-between mb-4">
            <!-- FROM Field -->
            <div class="mb-3" style="width: 30%;">
              <label for="fromDate" class="form-label">FROM</label>
              <input type="date" name="fromDate" class="form-control" id="fromDate">
            </div>

            <!-- TO Field -->
            <div class="mb-3" style="width: 30%;">
              <label for="toDate" class="form-label">TO</label>
              <input type="date" name="toDate" class="form-control" id="toDate">
            </div>

            <!-- SEARCH Field -->
            <div class="mb-3" style="width: 30%;">
              <label for="transactionCode" class="form-label">SEARCH</label>
              <input type="text" class="form-control" id="transactionCode" placeholder="Transaction code">
            </div>
          </div>

          <!-- Table Section -->
          <div class="table-responsive mb-4">
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th scope="col">DATE</th>
                  <th scope="col">TRANSACTION #</th>
                  <th scope="col">ITEMS</th>
                  <th scope="col">TOTAL</th>
                  <th scope="col">PAYMENT METHOD</th>
                </tr>
              </thead>
              <tbody id="salesHistoryTable">
              </tbody>
            </table>
          </div>

          <div class="d-flex justify-content-end">
            <button type="button" class="btn btn-secondary me-2">Print Sales History</button>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
  </div>


<!-- Checkout Modal -->
<div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="checkoutModalLabel">Payment Processing</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex">
                <!-- Left Side -->
                <div class="left-side col-6">
                    <div class="payment-processing">
                        <div class="row">
                            <!-- Payment Method Stack -->
                            <div class="col-6">
                                <div class="option-container">
                                    <label>Payment Method</label>
                                    <div class="d-flex">
                                        <input type="radio" id="cash" name="paymentMethod" value="cash">
                                        <label for="cash" class="ms-1"> Cash</label>
                                    </div>
                                    <div class="d-flex">
                                        <input type="radio" id="e-wallet" name="paymentMethod" value="e-wallet">
                                        <label for="e-wallet" class="ms-1"> E-wallet</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="option-container">
                                <label></label>
                                    <div class="d-flex">
                                        <input type="radio" id="banktransfer" name="paymentMethod" value="banktransfer">
                                        <label for="cash" class="ms-1"> Bank Transfer</label>
                                    </div>
                                    <div class="d-flex">
                                        <input type="radio" id="creditcard" name="paymentMethod" value="creditcard">
                                        <label for="e-wallet" class="ms-1"> Credit Card</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Purchase Details -->
                    <div class="purchase-details mt-3">
                        <h6>Purchase Details:</h6>
                        <table class="table">
                          <tr>
                              <td>Product</td>
                              <td>Quantity</td>
                              <td>Price</td>
                          </tr>
                        </table>
                        <div class="table-wrapper" style="max-height: 250px; overflow-y: auto;">
                        <table class="table" id="purchase-details">
                        </table>
                        </div>
                        <div class="text-end me-4" id="checkout-total">
                            <strong >Total: $0.00</strong>
                        </div>
                    </div>
                </div>

                <!-- Right Side -->
            <div class="right-side col-6">
            <div class="payment-fields mb-3">
                <label for="payment_amount">Payment Amount</label>
                <input type="text" class="form-control" id="payment_amount" placeholder="Enter payment amount">
            </div>
            <div class="payment-fields mb-3">
                <label for="change_amount">Change</label>
                <input type="text" class="form-control" id="change_amount" placeholder="" readonly>
            </div>

            <div class="numpad d-flex mb-3">
                <div class="col-8">
                <div class="row g-2">
                    <div class="col-4"><button class="btn btn-light w-100 num-btn">1</button></div>
                    <div class="col-4"><button class="btn btn-light w-100 num-btn">2</button></div>
                    <div class="col-4"><button class="btn btn-light w-100 num-btn">3</button></div>
                    <div class="col-4"><button class="btn btn-light w-100 num-btn">4</button></div>
                    <div class="col-4"><button class="btn btn-light w-100 num-btn">5</button></div>
                    <div class="col-4"><button class="btn btn-light w-100 num-btn">6</button></div>
                    <div class="col-4"><button class="btn btn-light w-100 num-btn">7</button></div>
                    <div class="col-4"><button class="btn btn-light w-100 num-btn">8</button></div>
                    <div class="col-4"><button class="btn btn-light w-100 num-btn">9</button></div>
                    <div class="col-4"><button class="btn btn-light w-100 num-btn">0</button></div>
                    <div class="col-4"><button class="btn btn-light w-100 num-btn">.</button></div>
                    <div class="col-4"><button class="btn btn-danger w-100" id="delBtn">DEL</button></div>
                </div>
                </div>
                <div class="col-4">
                    <button class="btn btn-success w-100 h-100" id="checkout-btn">
                        Complete Payment
                      </button>                      
                </div>
            </div>
            </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Print Receipt Modal -->
<div class="modal fade" id="printReceiptModal" tabindex="-1" aria-labelledby="printReceiptLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-body text-center">
          <p class="fw-bold mb-3">DO YOU WANT TO PRINT RECEIPT?</p>
          <div class="d-flex justify-content-around">
            <button class="btn btn-primary" id="printReceiptBtn">PRINT RECEIPT</button>
            <button class="btn btn-secondary" data-bs-dismiss="modal">NO</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  
    <!-- POS Loading Modal -->
    <div class="modal fade" id="loadingModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
      <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content loading-modal-content">
              <div class="loading-overlay text-center text-white p-4">
                  <h2 class="m-0 text-center">
                      <span style="color: black; text-shadow: -1px -1px 0 white, 1px -1px 0 white, -1px 1px 0 white, 1px 1px 0 white;">M</span>
                      <span style="color: red; text-shadow: -1px -1px 0 white, 1px -1px 0 white, -1px 1px 0 white, 1px 1px 0 white;">D</span>
                      <span style="color: white;">MOTORCYCLE AND AUTOMOTIVE WIRING SERVICES</span>
                    </h2>                          
                    <br> <br>
                  <h5 id="modalSubtitle" class="mb-3">LOADING...</h5>
                  <div class="spinner-border text-light" role="status"></div>
              </div>
          </div>
      </div>
  </div>   

      
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="/js/numpad.js"></script>
  <script src="/js/option-loader.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="/js/sales-history.js"></script>
  <script src="/js/pos-cart.js"></script>
</body>
</html>

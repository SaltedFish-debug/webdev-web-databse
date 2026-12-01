<?php
$pageTitle   = 'Order management';
$pageHeading = 'Order management';
$activePage  = 'order';
require 'includes/header.php';
?>

        <div class="layout layout--with-list">

            <section class="form-column" aria-labelledby="formTitle">
                <h2 id="formTitle" class="form-title">New order</h2>

            <form id="orderForm" class="needs-validation form--4" novalidate autocomplete="off">

            <fieldset class="group">
                <legend>Details</legend>

        
                <input type="hidden" id="txtOrderId" name="txtOrderId">

                <div class="mb-3">
                    <label for="cboCustomer" class="form-label">Customer</label>
                    <select class="form-select" id="cboCustomer" name="cboCustomer" required autocomplete="off">
                        <option value="">Select customer</option>
                    </select>
                    <div class="invalid-feedback">Select a customer.</div>
                    <div id="customerHint" class="form-text d-none">No customers yet. <a href="customer_form.php">Add a customer</a> first.</div>
                </div>

                <div class="mb-3">
                    <label for="cboProduct" class="form-label">Product</label>
                    <select class="form-select" id="cboProduct" name="cboProduct" required autocomplete="off">
                        <option value="">Select product</option>
                    </select>
                    <div class="invalid-feedback">Select a product.</div>
                    <div id="productHint" class="form-text d-none">No products yet. <a href="product_form.php">Add a product</a> first.</div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label for="txtQuantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="txtQuantity" name="txtQuantity" min="1" step="1" value="1" required>
                        <div class="invalid-feedback">Enter a whole number of at least 1.</div>
                    </div>
                    <div class="col-6">
                        <label for="cboSize" class="form-label">Size</label>
                        <select class="form-select" id="cboSize" name="cboSize" autocomplete="off">
                            <option value="Small">Small</option>
                            <option value="Medium">Medium</option>
                            <option value="Large">Large</option>
                            <option value="X-Large">X-Large</option>
                            <option value="XX-Large">XX-Large</option>
                        </select>
                    </div>
                </div>

                <div class="mb-0">
                    <label for="cboOrderStatus" class="form-label">Order status</label>
                    <select class="form-select" id="cboOrderStatus" name="cboOrderStatus" autocomplete="off">
                        <option value="Pending">Pending</option>
                        <option value="Processing">Processing</option>
                        <option value="Shipped">Shipped</option>
                        <option value="Delivered">Delivered</option>
                        <option value="Cancelled">Cancelled</option>
                    </select>
                </div>
            </fieldset>

            <fieldset class="group">
                <legend>Dates</legend>

                <div class="mb-3">
                    <label for="txtOrderDate" class="form-label">Order date</label>
                    <input type="date" class="form-control" id="txtOrderDate" name="txtOrderDate" required>
                    <div class="invalid-feedback">Order date is required.</div>
                </div>

                <div class="mb-0">
                    <label for="txtDateNeeded" class="form-label">Date needed</label>
                    <input type="date" class="form-control" id="txtDateNeeded" name="txtDateNeeded" required aria-describedby="dateNeededHint">
                    <div class="invalid-feedback">Date needed is required and cannot be earlier than the order date.</div>
                    <div id="dateNeededHint" class="form-text">On or after the order date.</div>
                </div>
            </fieldset>

            <div class="form-footer">
                <div class="actions">
                    <button id="btnSave" class="btn btn-save" type="submit">Save order</button>
                    <button id="btnClear" class="btn btn-clear" type="button">Clear</button>
                </div>
                <div id="alertSuccess" class="status d-none" role="status"></div>
            </div>

            </form>
            </section>

            <section class="list-panel" aria-labelledby="listTitle">
                <div class="list-head">
                    <h2 id="listTitle">Orders</h2>
                    <span id="orderCount" class="list-count"></span>
                </div>

                <div class="list-tools">
                    <div class="list-search">
                        <label for="txtSearch" class="visually-hidden">Search orders</label>
                        <input type="search" id="txtSearch" class="form-control" placeholder="Search order ID or customer..." autocomplete="off">
                    </div>
                    <div class="sort-group" role="group" aria-label="Sort">
                        <select id="cboSortBy" class="form-select sort-select" aria-label="Sort by" autocomplete="off">
                            <option value="id">Order ID</option>
                            <option value="customer">Customer</option>
                            <option value="product">Product</option>
                            <option value="quantity">Quantity</option>
                            <option value="size">Size</option>
                            <option value="orderDate">Order date</option>
                            <option value="dateNeeded">Date needed</option>
                            <option value="status">Status</option>
                        </select>
                        <button type="button" id="btnSortAsc" class="btn btn-sort" aria-pressed="false" title="A to Z, lowest first">&#9650; Ascending</button>
                        <button type="button" id="btnSortDesc" class="btn btn-sort" aria-pressed="false" title="Z to A, highest first">&#9660; Descending</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tableOrders" class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Product</th>
                                <th title="Quantity">Qty</th>
                                <th>Size</th>
                                <th>Order date</th>
                                <th>Date needed</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </section>

        </div>

<?php require 'includes/footer.php'; ?>

<?php
$pageTitle   = 'Payment form';
$pageHeading = 'Payment form';
$activePage  = 'payment';
require 'includes/header.php';
?>

        <div class="layout layout--with-list">

            <section class="form-column" aria-labelledby="formTitle">
                <h2 id="formTitle" class="form-title">New payment</h2>

            <form id="paymentForm" class="needs-validation form--4" novalidate autocomplete="off">

            <fieldset class="group">
                <legend>Details</legend>

               
                <input type="hidden" id="txtPaymentId" name="txtPaymentId">

                <div class="mb-3">
                    <label for="cboOrder" class="form-label">Order</label>
                    <select class="form-select" id="cboOrder" name="cboOrder" required autocomplete="off">
                        <option value="">Select order</option>
                    </select>
                    <div class="invalid-feedback">Select the order this payment is for.</div>
                    <div id="orderHint" class="form-text d-none">No orders yet. <a href="order_form.php">Add an order</a> first.</div>
                </div>

                <div class="mb-0">
                    <label for="txtAmount" class="form-label">Payment amount (&#8369;)</label>
                    <input type="number" class="form-control" id="txtAmount" name="txtAmount" min="0.01" step="0.01" required>
                    <div class="invalid-feedback">Enter an amount of at least 0.01.</div>
                </div>
            </fieldset>

            <fieldset class="group">
                <legend>Payment</legend>

                <div class="mb-3">
                    <label for="txtPaymentDate" class="form-label">Payment date</label>
                    <input type="date" class="form-control" id="txtPaymentDate" name="txtPaymentDate" required>
                    <div class="invalid-feedback">Payment date is required.</div>
                </div>

                <div class="mb-0">
                    <label for="cboStatus" class="form-label">Payment status</label>
                    <select class="form-select" id="cboStatus" name="cboStatus" required autocomplete="off">
                        <option value="">Select status</option>
                        <option value="Pending">Pending</option>
                        <option value="Partially">Partially</option>
                        <option value="Paid">Paid</option>
                    </select>
                    <div class="invalid-feedback">Select a payment status.</div>
                </div>
            </fieldset>

            <div class="form-footer">
                <div class="actions">
                    <button id="btnSave" class="btn btn-save" type="submit">Save payment</button>
                    <button id="btnClear" class="btn btn-clear" type="button">Clear</button>
                </div>
                <div id="alertSuccess" class="status d-none" role="status"></div>
            </div>

            </form>
            </section>

            <section class="list-panel" aria-labelledby="listTitle">
                <div class="list-head">
                    <h2 id="listTitle">Payments</h2>
                    <span id="paymentCount" class="list-count"></span>
                </div>

                <div class="list-tools">
                    <div class="list-search">
                        <label for="txtSearch" class="visually-hidden">Search payments</label>
                        <input type="search" id="txtSearch" class="form-control" placeholder="Search payment ID or order..." autocomplete="off">
                    </div>
                    <div class="sort-group" role="group" aria-label="Sort">
                        <select id="cboSortBy" class="form-select sort-select" aria-label="Sort by" autocomplete="off">
                            <option value="id">Payment ID</option>
                            <option value="order">Order</option>
                            <option value="amount">Amount</option>
                            <option value="date">Date</option>
                            <option value="status">Status</option>
                        </select>
                        <button type="button" id="btnSortAsc" class="btn btn-sort" aria-pressed="false" title="A to Z, lowest first">&#9650; Ascending</button>
                        <button type="button" id="btnSortDesc" class="btn btn-sort" aria-pressed="false" title="Z to A, highest first">&#9660; Descending</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tablePayments" class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>Payment ID</th>
                                <th>Order</th>
                                <th>Amount (&#8369;)</th>
                                <th>Date</th>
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

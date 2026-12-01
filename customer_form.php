<?php
$pageTitle   = 'Customer register';
$pageHeading = 'Customer register';
$activePage  = 'customer';
require 'includes/header.php';
?>

        <div class="layout layout--with-list">

            <section class="form-column" aria-labelledby="formTitle">
                <h2 id="formTitle" class="form-title">New customer</h2>

            <form id="customerForm" class="needs-validation form--5" novalidate autocomplete="off">

            <fieldset class="group">
                <legend>Details</legend>

                <!--the system assigns the id -->
                <input type="hidden" id="txtCustomerId" name="txtCustomerId">

                <div class="row g-3">
                    <div class="col-6">
                        <label for="txtFirstName" class="form-label">First name</label>
                        <input type="text" class="form-control" id="txtFirstName" name="txtFirstName" maxlength="50" required>
                        <div class="invalid-feedback">First name is required.</div>
                    </div>
                    <div class="col-6">
                        <label for="txtLastName" class="form-label">Last name</label>
                        <input type="text" class="form-control" id="txtLastName" name="txtLastName" maxlength="50" required>
                        <div class="invalid-feedback">Last name is required.</div>
                    </div>
                </div>
            </fieldset>

            <fieldset class="group">
                <legend>Contact</legend>

                <div class="mb-3">
                    <label for="txtContactNo" class="form-label">Contact no.</label>
                    <input type="tel" class="form-control" id="txtContactNo" name="txtContactNo" maxlength="15" required pattern="[0-9+ \-]{7,15}" aria-describedby="contactHint">
                    <div class="invalid-feedback">Enter a valid contact number.</div>
                    <div id="contactHint" class="form-text"></div>
                </div>

                <div class="mb-3">
                    <label for="txtEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" id="txtEmail" name="txtEmail" maxlength="100" required>
                    <div class="invalid-feedback">Enter a valid email address.</div>
                </div>

                <div class="mb-0">
                    <label for="txtMessenger" class="form-label">Messenger <span class="optional">(optional)</span></label>
                    <input type="text" class="form-control" id="txtMessenger" name="txtMessenger" maxlength="100" aria-describedby="messengerHint">
                    <div id="messengerHint" class="form-text"></div>
                </div>
            </fieldset>

            <div class="form-footer">
                <div class="actions">
                    <button id="btnSave" class="btn btn-save" type="submit">Save customer</button>
                    <button id="btnClear" class="btn btn-clear" type="button">Clear</button>
                </div>
                <div id="alertSuccess" class="status d-none" role="status"></div>
            </div>

            </form>
            </section>

            <section class="list-panel" aria-labelledby="listTitle">
                <div class="list-head">
                    <h2 id="listTitle">Customers</h2>
                    <span id="customerCount" class="list-count"></span>
                </div>

                <div class="list-tools">
                    <div class="list-search">
                        <label for="txtSearch" class="visually-hidden">Search customers</label>
                        <input type="search" id="txtSearch" class="form-control" placeholder="Search first or last name..." autocomplete="off">
                    </div>
                    <div class="sort-group" role="group" aria-label="Sort">
                        <select id="cboSortBy" class="form-select sort-select" aria-label="Sort by" autocomplete="off">
                            <option value="name">Alphabetical (last name)</option>
                            <option value="id">Customer ID</option>
                        </select>
                        <button type="button" id="btnSortAsc" class="btn btn-sort" aria-pressed="false" title="A to Z, lowest first">&#9650; Ascending</button>
                        <button type="button" id="btnSortDesc" class="btn btn-sort" aria-pressed="false" title="Z to A, highest first">&#9660; Descending</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tableCustomers" class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th id="thCustomerId">ID</th>
                                <th>First name</th>
                                <th id="thLastName">Last name</th>
                                <th>Contact no.</th>
                                <th>Email</th>
                                <th>Messenger</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </section>

        </div>

<?php require 'includes/footer.php'; ?>

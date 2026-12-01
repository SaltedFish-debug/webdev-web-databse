<?php
$pageTitle   = 'Product register';
$pageHeading = 'Product register';
$activePage  = 'product';
require 'includes/header.php';
?>

        <div class="layout layout--with-list">

            <section class="form-column" aria-labelledby="formTitle">
                <h2 id="formTitle" class="form-title">New product</h2>

                <form id="productForm" class="needs-validation form--3" novalidate autocomplete="off">

                    <fieldset class="group">
                        <legend>Details</legend>

                        
                        <input type="hidden" id="txtProductId" name="txtProductId">

                        <div class="mb-3">
                            <label for="txtProductName" class="form-label">Product name</label>
                            <input type="text" class="form-control" id="txtProductName" name="txtProductName" maxlength="100" required>
                            <div class="invalid-feedback">Product name is required.</div>
                        </div>

                        <div class="mb-0">
                            <label for="txtProductType" class="form-label">Product type</label>
                            <input type="text" class="form-control" id="txtProductType" name="txtProductType" maxlength="50" required>
                            <div class="invalid-feedback">Product type is required.</div>
                        </div>
                    </fieldset>

                    <div class="form-footer">
                        <div class="actions">
                            <button id="btnSave" class="btn btn-save" type="submit">Save product</button>
                            <button id="btnClear" class="btn btn-clear" type="button">Clear</button>
                        </div>
                        <div id="alertSuccess" class="status d-none" role="status"></div>
                    </div>

                </form>
            </section>

            <section class="list-panel" aria-labelledby="listTitle">
                <div class="list-head">
                    <h2 id="listTitle">Products</h2>
                    <span id="productCount" class="list-count"></span>
                </div>

                <div class="list-tools">
                    <div class="list-search">
                        <label for="txtSearch" class="visually-hidden">Search products</label>
                        <input type="search" id="txtSearch" class="form-control" placeholder="Search name or type..." autocomplete="off">
                    </div>
                    <div class="sort-group" role="group" aria-label="Sort">
                        <select id="cboSortBy" class="form-select sort-select" aria-label="Sort by" autocomplete="off">
                            <option value="name">Alphabetical (product name)</option>
                            <option value="type">Product type</option>
                            <option value="id">Product ID</option>
                        </select>
                        <button type="button" id="btnSortAsc" class="btn btn-sort" aria-pressed="false" title="A to Z, lowest first">&#9650; Ascending</button>
                        <button type="button" id="btnSortDesc" class="btn btn-sort" aria-pressed="false" title="Z to A, highest first">&#9660; Descending</button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tableProducts" class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Product name</th>
                                <th>Product type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </section>

        </div>

<?php require 'includes/footer.php'; ?>

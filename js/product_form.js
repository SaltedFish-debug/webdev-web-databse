let allProducts = [];
let sortBy = $('#cboSortBy').val();
let sortDir = 'asc';
let isEditing = false;

LoadProducts();

$('#txtSearch').on('input', ApplyView);
$('#cboSortBy').on('change', function() { sortBy = this.value; ApplyView(); });
$('#btnSortAsc').on('click', function() { sortDir = 'asc'; ApplyView(); });
$('#btnSortDesc').on('click', function() { sortDir = 'desc'; ApplyView(); });


//CREATE/UPDATE
$('#productForm').on('submit', function(e) {
    e.preventDefault(); //stop the browser from reloading the page

    if (!this.checkValidity()) {
        $(this).addClass('was-validated');
        $('#alertSuccess').addClass('d-none');
        return;
    }
    if (!isEditing) {
        SaveProduct();
        return;
    }
    AppDialog.confirm({
        title: 'Update product',
        message: 'Update product ' + $('#txtProductId').val() + '?',
        confirmText: 'Update'
    }).then(function(ok) {
        if (ok) { SaveProduct(); }
    });
});

function SaveProduct() {
    const wasEditing = isEditing;

    $.post('php/dbproduct.php', {
            func_name: 'SaveProduct',
            mode: isEditing ? 'edit' : 'add',
            ProductId: $('#txtProductId').val().trim(),
            ProductName: $('#txtProductName').val().trim(),
            ProductType: $('#txtProductType').val().trim()
        }, null, 'json')
        .done(function(res) {
            ResetForm();
            ShowStatus(wasEditing ? 'Product updated.' : 'Product ' + res.id + ' saved.');
            LoadProducts();
        })
        .fail(function(xhr) {
            AppDialog.error('Save failed', xhr);
        });
}


//READ
function LoadProducts() {
    $.post('php/dbproduct.php', { func_name: 'GetProductData' }, function(list) {
        allProducts = list;
        ApplyView();
    }, 'json').fail(function(xhr) {
        AppDialog.error('Could not load products', xhr);
    });
}


//SEARCH N SORT
function ApplyView() {
    const term = $('#txtSearch').val().trim().toLowerCase();

    //SEARCH
    const list = allProducts.filter(function(p) {
        const text = [p.product_name, p.product_type]
            .join(' ').toLowerCase();
        return text.indexOf(term) !== -1;
    });

    //SORT
    list.sort(function(a, b) {
        let result;
        if (sortBy === 'id') {
            result = Compare(a.product_id, b.product_id);
        } else if (sortBy === 'type') {
            result = Compare(a.product_type, b.product_type);
            if (result === 0) {
                result = Compare(a.product_name, b.product_name);
            }
        } else {
            result = Compare(a.product_name, b.product_name);
        }
        return (sortDir === 'asc') ? result : -result;
    });

    $('#btnSortAsc').attr('aria-pressed', sortDir === 'asc');
    $('#btnSortDesc').attr('aria-pressed', sortDir === 'desc');

    DisplayProduct(list);
}

function Compare(a, b) {
    return (a || '').localeCompare(b || '', undefined, { sensitivity: 'base', numeric: true });
}


function DisplayProduct(list) {
    const $tbody = $('#tableProducts tbody').empty();
    $('#productCount').text(list.length + ' of ' + allProducts.length + ' shown');

    if (list.length === 0) {
        $tbody.append('<tr><td colspan="4" class="empty-state">No products found.</td></tr>');
        return;
    }

    const editingId = isEditing ? $('#txtProductId').val() : null;

    list.forEach(function(p) {
        const $actions = $('<td class="text-nowrap">')
            .append('<button type="button" class="row-action btnEditProduct">Edit</button>')
            .append('<button type="button" class="row-action row-action--delete btnDeleteProduct">Delete</button>');

        $('<tr>')
            .data('product', p)
            .toggleClass('is-editing', editingId === p.product_id)
            .append($('<td>').text(p.product_id))
            .append($('<td>').text(p.product_name))
            .append($('<td>').text(p.product_type))
            .append($actions)
            .appendTo($tbody);
    });
}


//EDIT
$(document).on('click', '.btnEditProduct', function() {
    const $row = $(this).closest('tr');
    const p = $row.data('product');

    isEditing = true;
    $('#tableProducts tbody tr').removeClass('is-editing');
    $row.addClass('is-editing');

    $('#txtProductId').val(p.product_id);
    $('#txtProductName').val(p.product_name);
    $('#txtProductType').val(p.product_type);

    $('#formTitle').text('Editing ' + p.product_id);
    $('#btnSave').text('Update product');
    $('#btnClear').text('Cancel');
    $('#productForm').removeClass('was-validated');
    $('#formTitle')[0].scrollIntoView();
    $('#txtProductName')[0].focus({ preventScroll: true });
});


//DELETE
$(document).on('click', '.btnDeleteProduct', function() {
    const p = $(this).closest('tr').data('product');

    AppDialog.confirm({
        title: 'Delete product',
        message: 'Delete ' + p.product_name + ' (' + p.product_id + ')?',
        confirmText: 'Delete',
        danger: true
    }).then(function(ok) {
        if (ok) { DeleteProduct(p); }
    });
});

function DeleteProduct(p) {
    $.post('php/dbproduct.php', { func_name: 'DeleteProduct', ProductId: p.product_id }, null, 'json')
        .done(function() {
            if (isEditing && $('#txtProductId').val() === p.product_id) {
                ResetForm();
            }
            ShowStatus('Product deleted.');
            LoadProducts();
        })
        .fail(function(xhr) {
            AppDialog.error('Delete failed', xhr);
        });
}


//CLEAR/CANCEL EDIT
$(document).on('click', '#btnClear', ResetForm);

function ResetForm() {
    $('#productForm')[0].reset();
    $('#productForm').removeClass('was-validated');
    $('#txtProductId').val('');   // a hidden box is not cleared by reset()
    $('#tableProducts tbody tr').removeClass('is-editing');
    $('#alertSuccess').addClass('d-none');

    isEditing = false;
    $('#formTitle').text('New product');
    $('#btnSave').text('Save product');
    $('#btnClear').text('Clear');
}

function ShowStatus(message) {
    const $status = $('#alertSuccess').text(message).removeClass('d-none');
    clearTimeout(ShowStatus.timer);
    ShowStatus.timer = setTimeout(function() { $status.addClass('d-none'); }, 3000);
}

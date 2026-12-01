const SIZES = ['Small', 'Medium', 'Large', 'X-Large', 'XX-Large'];
const STATUSES = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

let allOrders = [];
let sortBy = $('#cboSortBy').val();
let sortDir = 'asc';
let isEditing = false;

LoadCustomerOptions();
LoadProductOptions();
LoadOrders();

$('#txtSearch').on('input', ApplyView);
$('#cboSortBy').on('change', function() { sortBy = this.value; ApplyView(); });
$('#btnSortAsc').on('click', function() { sortDir = 'asc'; ApplyView(); });
$('#btnSortDesc').on('click', function() { sortDir = 'desc'; ApplyView(); });

//DATE NEEDED CANNOT BE EARLIER THAN ORDER DATE
$('#txtOrderDate').on('change', function() {
    $('#txtDateNeeded').attr('min', this.value);
});


//CREATE/UPDATE
$('#orderForm').on('submit', function(e) {
    e.preventDefault();//stop the browser from reloading the page

    if (!this.checkValidity()) {
        $(this).addClass('was-validated');
        return;
    }
    if (!isEditing) {
        SaveOrder();
        return;
    }
    AppDialog.confirm({
        title: 'Update order',
        message: 'Update order ' + $('#txtOrderId').val() + '?',
        confirmText: 'Update'
    }).then(function(ok) {
        if (ok) { SaveOrder(); }
    });
});

function SaveOrder() {
    const wasEditing = isEditing;

    $.post('php/dborder.php', {
            func_name: 'SaveOrder',
            mode: isEditing ? 'edit' : 'add',
            OrderId: $('#txtOrderId').val(),
            CustomerId: $('#cboCustomer').val(),
            ProductId: $('#cboProduct').val(),
            Quantity: $('#txtQuantity').val(),
            Size: $('#cboSize').val(),
            OrderDate: $('#txtOrderDate').val(),
            DateNeeded: $('#txtDateNeeded').val(),
            OrderStatus: $('#cboOrderStatus').val()
        }, null, 'json')
        .done(function(res) {
            ResetForm();
            ShowStatus(wasEditing ? 'Order updated.' : 'Order ' + res.id + ' saved.');
            LoadOrders();
        })
        .fail(function(xhr) {
            AppDialog.error('Save failed', xhr);
        });
}

//DROPDOWNS (customer and product come from their own tables)
function LoadCustomerOptions() {
    $.post('php/dbcustomer.php', { func_name: 'GetCustomerData' }, function(list) {
        FillSelect('#cboCustomer', '#customerHint', list, function(c) {
            return { value: c.customer_id, text: c.customer_id + ' - ' + c.first_name + ' ' + c.last_name };
        });
    }, 'json').fail(function(xhr) {
        AppDialog.error('Could not load customers', xhr);
    });
}

function LoadProductOptions() {
    $.post('php/dbproduct.php', { func_name: 'GetProductData' }, function(list) {
        FillSelect('#cboProduct', '#productHint', list, function(p) {
            return { value: p.product_id, text: p.product_id + ' - ' + p.product_name };
        });
    }, 'json').fail(function(xhr) {
        AppDialog.error('Could not load products', xhr);
    });
}

function FillSelect(selectId, hintId, list, toOption) {
    const $select = $(selectId);
    const keep = $select.val();

    $select.find('option:not(:first)').remove();
    list.forEach(function(item) {
        const o = toOption(item);
        $('<option>').val(o.value).text(o.text).appendTo($select);
    });

    $select.val(keep);
    $(hintId).toggleClass('d-none', list.length > 0);
}


//READ
function LoadOrders() {
    $.post('php/dborder.php', { func_name: 'GetOrderData' }, function(list) {
        allOrders = list;
        ApplyView();
    }, 'json').fail(function(xhr) {
        AppDialog.error('Could not load orders', xhr);
    });
}


//SEARCH N SORT
function ApplyView() {
    const term = $('#txtSearch').val().trim().toLowerCase();

    //SEARCH
    const list = allOrders.filter(function(o) {
        const text = [o.order_id, o.customer_name]
            .join(' ').toLowerCase();
        return text.indexOf(term) !== -1;
    });

    //SORT
    list.sort(function(a, b) {
        let result;
        if (sortBy === 'customer') {
            result = Compare(a.customer_name, b.customer_name);
        } else if (sortBy === 'product') {
            result = Compare(a.product_name, b.product_name);
        } else if (sortBy === 'quantity') {
            result = a.quantity - b.quantity;
        } else if (sortBy === 'size') {
            result = SIZES.indexOf(a.size) - SIZES.indexOf(b.size);
        } else if (sortBy === 'orderDate') {
            result = Compare(a.order_date, b.order_date);
        } else if (sortBy === 'dateNeeded') {
            result = Compare(a.date_needed, b.date_needed);
        } else if (sortBy === 'status') {
            result = STATUSES.indexOf(a.order_status) - STATUSES.indexOf(b.order_status);
        } else {
            result = Compare(a.order_id, b.order_id);
        }
        return (sortDir === 'asc') ? result : -result;
    });

    $('#btnSortAsc').attr('aria-pressed', sortDir === 'asc');
    $('#btnSortDesc').attr('aria-pressed', sortDir === 'desc');

    DisplayOrder(list);
}

function Compare(a, b) {
    return (a || '').localeCompare(b || '', undefined, { sensitivity: 'base', numeric: true });
}


function DisplayOrder(list) {
    const $tbody = $('#tableOrders tbody').empty();
    $('#orderCount').text(list.length + ' of ' + allOrders.length + ' shown');

    if (list.length === 0) {
        $tbody.append('<tr><td colspan="9" class="empty-state">No orders found.</td></tr>');
        return;
    }

    list.forEach(function(o) {
        const $actions = $('<td class="text-nowrap">')
            .append('<button type="button" class="row-action btnEditOrder">Edit</button>')
            .append('<button type="button" class="row-action row-action--delete btnDeleteOrder">Delete</button>');

        $('<tr>')
            .data('order', o)
            .append($('<td>').text(o.order_id))
            .append($('<td>').text(o.customer_name + ' (' + o.customer_id + ')'))
            .append($('<td>').text(o.product_name))
            .append($('<td class="text-nowrap">').text(o.quantity))
            .append($('<td class="text-nowrap">').text(o.size))
            .append($('<td class="text-nowrap">').text(o.order_date))
            .append($('<td class="text-nowrap">').text(o.date_needed))
            .append($('<td class="text-nowrap">').text(o.order_status))
            .append($actions)
            .appendTo($tbody);
    });
}


//EDIT
$(document).on('click', '.btnEditOrder', function() {
    const $row = $(this).closest('tr');
    const o = $row.data('order');

    isEditing = true;
    $('#tableOrders tbody tr').removeClass('is-editing');
    $row.addClass('is-editing');

    $('#txtOrderId').val(o.order_id);
    $('#cboCustomer').val(o.customer_id);
    $('#cboProduct').val(o.product_id);
    $('#txtQuantity').val(o.quantity);
    $('#cboSize').val(o.size);
    $('#txtOrderDate').val(o.order_date);
    $('#txtDateNeeded').val(o.date_needed).attr('min', o.order_date);
    $('#cboOrderStatus').val(o.order_status);

    $('#formTitle').text('Editing ' + o.order_id);
    $('#btnSave').text('Update order');
    $('#btnClear').text('Cancel');
    $('#orderForm').removeClass('was-validated');
    $('#formTitle')[0].scrollIntoView();
});


//DELETE
$(document).on('click', '.btnDeleteOrder', function() {
    const o = $(this).closest('tr').data('order');

    AppDialog.confirm({
        title: 'Delete order',
        message: 'Delete order ' + o.order_id + '?',
        confirmText: 'Delete',
        danger: true
    }).then(function(ok) {
        if (ok) { DeleteOrder(o); }
    });
});

function DeleteOrder(o) {
    $.post('php/dborder.php', { func_name: 'DeleteOrder', OrderId: o.order_id }, null, 'json')
        .done(function() {
            if (isEditing && $('#txtOrderId').val() === o.order_id) {
                ResetForm();
            }
            ShowStatus('Order deleted.');
            LoadOrders();
        })
        .fail(function(xhr) {
            AppDialog.error('Delete failed', xhr);
        });
}


//CLEAR/CANCEL EDIT
$(document).on('click', '#btnClear', ResetForm);

function ResetForm() {
    $('#orderForm')[0].reset();
    $('#orderForm').removeClass('was-validated');
    $('#txtOrderId').val('');   // a hidden box is not cleared by reset()
    $('#txtDateNeeded').removeAttr('min');
    $('#tableOrders tbody tr').removeClass('is-editing');
    $('#alertSuccess').addClass('d-none');

    isEditing = false;
    $('#formTitle').text('New order');
    $('#btnSave').text('Save order');
    $('#btnClear').text('Clear');
}

function ShowStatus(message) {
    $('#alertSuccess').text(message).removeClass('d-none');
    setTimeout(function() { $('#alertSuccess').addClass('d-none'); }, 3000);
}

let allPayments = [];
let sortBy = $('#cboSortBy').val();
let sortDir = 'asc';
let isEditing = false;

LoadOrderOptions();
LoadPayments();

$('#txtSearch').on('input', ApplyView);
$('#cboSortBy').on('change', function() { sortBy = this.value; ApplyView(); });
$('#btnSortAsc').on('click', function() { sortDir = 'asc'; ApplyView(); });
$('#btnSortDesc').on('click', function() { sortDir = 'desc'; ApplyView(); });


//CREATE/UPDATE
$('#paymentForm').on('submit', function(e) {
    e.preventDefault();//stop the browser from reloading the page

    if (!this.checkValidity()) {
        $(this).addClass('was-validated');
        return;
    }
    if (!isEditing) {
        SavePayment();
        return;
    }
    AppDialog.confirm({
        title: 'Update payment',
        message: 'Update payment ' + $('#txtPaymentId').val() + '?',
        confirmText: 'Update'
    }).then(function(ok) {
        if (ok) { SavePayment(); }
    });
});

function SavePayment() {
    const wasEditing = isEditing;

    $.post('php/dbpayment.php', {
            func_name: 'SavePayment',
            mode: isEditing ? 'edit' : 'add',
            PaymentId: $('#txtPaymentId').val(),
            OrderId: $('#cboOrder').val(),
            Amount: $('#txtAmount').val(),
            PaymentDate: $('#txtPaymentDate').val(),
            Status: $('#cboStatus').val()
        }, null, 'json')
        .done(function(res) {
            ResetForm();
            ShowStatus(wasEditing ? 'Payment updated.' : 'Payment ' + res.id + ' saved.');
            LoadPayments();
        })
        .fail(function(xhr) {
            AppDialog.error('Save failed', xhr);
        });
}

//DROPDOWN (orders come from the order table; the JOIN gives us the names)
function LoadOrderOptions() {
    $.post('php/dborder.php', { func_name: 'GetOrderData' }, function(list) {
        const $select = $('#cboOrder');
        const keep = $select.val();

        $select.find('option:not(:first)').remove();
        list.forEach(function(o) {
            $('<option>').val(o.order_id)
                .text(o.order_id + ' - ' + o.customer_name + ' - ' + o.product_name)
                .appendTo($select);
        });

        $select.val(keep);
        $('#orderHint').toggleClass('d-none', list.length > 0);
    }, 'json').fail(function(xhr) {
        AppDialog.error('Could not load orders', xhr);
    });
}


//READ
function LoadPayments() {
    $.post('php/dbpayment.php', { func_name: 'GetPaymentData' }, function(list) {
        allPayments = list;
        ApplyView();
    }, 'json').fail(function(xhr) {
        AppDialog.error('Could not load payments', xhr);
    });
}


//SEARCH N SORT
function ApplyView() {
    const term = $('#txtSearch').val().trim().toLowerCase();

    //SEARCH
    const list = allPayments.filter(function(p) {
        const text = [p.payment_id, p.order_id]
            .join(' ').toLowerCase();
        return text.indexOf(term) !== -1;
    });

    //SORT
    list.sort(function(a, b) {
        let result;
        if (sortBy === 'order') {
            result = Compare(a.order_id, b.order_id);
        } else if (sortBy === 'amount') {
            result = a.payment_amount - b.payment_amount;
        } else if (sortBy === 'date') {
            result = Compare(a.payment_date, b.payment_date);
        } else if (sortBy === 'status') {
            result = Compare(a.payment_status, b.payment_status);
        } else {
            result = Compare(a.payment_id, b.payment_id);
        }
        return (sortDir === 'asc') ? result : -result;
    });

    $('#btnSortAsc').attr('aria-pressed', sortDir === 'asc');
    $('#btnSortDesc').attr('aria-pressed', sortDir === 'desc');

    DisplayPayment(list);
}

function Compare(a, b) {
    return (a || '').localeCompare(b || '', undefined, { sensitivity: 'base', numeric: true });
}


function DisplayPayment(list) {
    const $tbody = $('#tablePayments tbody').empty();
    $('#paymentCount').text(list.length + ' of ' + allPayments.length + ' shown');

    if (list.length === 0) {
        $tbody.append('<tr><td colspan="6" class="empty-state">No payments found.</td></tr>');
        return;
    }

    list.forEach(function(p) {
        const $actions = $('<td class="text-nowrap">')
            .append('<button type="button" class="row-action btnEditPayment">Edit</button>')
            .append('<button type="button" class="row-action row-action--delete btnDeletePayment">Delete</button>');

        $('<tr>')
            .data('payment', p)
            .append($('<td>').text(p.payment_id))
            .append($('<td>').text(p.order_id))
            .append($('<td>').text('\u20B1' + Number(p.payment_amount).toLocaleString('en-PH', { minimumFractionDigits: 2, maximumFractionDigits: 2 })))
            .append($('<td class="text-nowrap">').text(p.payment_date))
            .append($('<td class="text-nowrap">').text(p.payment_status))
            .append($actions)
            .appendTo($tbody);
    });
}


//EDIT
$(document).on('click', '.btnEditPayment', function() {
    const $row = $(this).closest('tr');
    const p = $row.data('payment');

    isEditing = true;
    $('#tablePayments tbody tr').removeClass('is-editing');
    $row.addClass('is-editing');

    $('#txtPaymentId').val(p.payment_id);
    $('#cboOrder').val(p.order_id);
    $('#txtAmount').val(p.payment_amount);
    $('#txtPaymentDate').val(p.payment_date);
    $('#cboStatus').val(p.payment_status);

    $('#formTitle').text('Editing ' + p.payment_id);
    $('#btnSave').text('Update payment');
    $('#btnClear').text('Cancel');
    $('#paymentForm').removeClass('was-validated');
    $('#formTitle')[0].scrollIntoView();
});


//DELETE
$(document).on('click', '.btnDeletePayment', function() {
    const p = $(this).closest('tr').data('payment');

    AppDialog.confirm({
        title: 'Delete payment',
        message: 'Delete payment ' + p.payment_id + '?',
        confirmText: 'Delete',
        danger: true
    }).then(function(ok) {
        if (ok) { DeletePayment(p); }
    });
});

function DeletePayment(p) {
    $.post('php/dbpayment.php', { func_name: 'DeletePayment', PaymentId: p.payment_id }, null, 'json')
        .done(function() {
            if (isEditing && $('#txtPaymentId').val() === p.payment_id) {
                ResetForm();
            }
            ShowStatus('Payment deleted.');
            LoadPayments();
        })
        .fail(function(xhr) {
            AppDialog.error('Delete failed', xhr);
        });
}


//CLEAR/CANCEL EDIT
$(document).on('click', '#btnClear', ResetForm);

function ResetForm() {
    $('#paymentForm')[0].reset();
    $('#paymentForm').removeClass('was-validated');
    $('#txtPaymentId').val('');   // a hidden box is not cleared by reset()
    $('#tablePayments tbody tr').removeClass('is-editing');
    $('#alertSuccess').addClass('d-none');

    isEditing = false;
    $('#formTitle').text('New payment');
    $('#btnSave').text('Save payment');
    $('#btnClear').text('Clear');
}

function ShowStatus(message) {
    $('#alertSuccess').text(message).removeClass('d-none');
    setTimeout(function() { $('#alertSuccess').addClass('d-none'); }, 3000);
}

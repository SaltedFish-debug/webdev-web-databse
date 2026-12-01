let allCustomers = [];
let sortBy = $('#cboSortBy').val();
let sortDir = 'asc';
let isEditing = false;

LoadCustomers();

$('#txtSearch').on('input', ApplyView);
$('#cboSortBy').on('change', function() { sortBy = this.value; ApplyView(); });
$('#btnSortAsc').on('click', function() { sortDir = 'asc'; ApplyView(); });
$('#btnSortDesc').on('click', function() { sortDir = 'desc'; ApplyView(); });


//CREATE/UPDATE
$('#customerForm').on('submit', function(e) {
    e.preventDefault();//stop the browser from reloading the page

    if (!this.checkValidity()) {
        $(this).addClass('was-validated');
        return;
    }
    if (!isEditing) {
        SaveCustomer();
        return;
    }
    AppDialog.confirm({
        title: 'Update customer',
        message: 'Update customer ' + $('#txtCustomerId').val() + '?',
        confirmText: 'Update'
    }).then(function(ok) {
        if (ok) { SaveCustomer(); }
    });
});

function SaveCustomer() {
    const wasEditing = isEditing;

    $.post('php/dbcustomer.php', {
            func_name: 'SaveCustomer',
            mode: isEditing ? 'edit' : 'add',
            CustomerId: $('#txtCustomerId').val(),
            FirstName: $('#txtFirstName').val(),
            LastName: $('#txtLastName').val(),
            ContactNo: $('#txtContactNo').val(),
            Email: $('#txtEmail').val(),
            Messenger: $('#txtMessenger').val()
        }, null, 'json')
        .done(function(res) {
            ResetForm();
            ShowStatus(wasEditing ? 'Customer updated.' : 'Customer ' + res.id + ' saved.');
            LoadCustomers();
        })
        .fail(function(xhr) {
            AppDialog.error('Save failed', xhr);
        });
}

//READ
function LoadCustomers() {
    $.post('php/dbcustomer.php', { func_name: 'GetCustomerData' }, function(list) {
        allCustomers = list;
        ApplyView();
    }, 'json').fail(function(xhr) {
        AppDialog.error('Could not load customers', xhr);
    });
}


//SEARCH N SORT
function ApplyView() {
    const term = $('#txtSearch').val().trim().toLowerCase();

    //SEARCH
    const list = allCustomers.filter(function(c) {
        const text = [c.first_name, c.last_name]
            .join(' ').toLowerCase();
        return text.indexOf(term) !== -1;
    });

    //SORT
    list.sort(function(a, b) {
        let result;
        if (sortBy === 'id') {
            result = Compare(a.customer_id, b.customer_id);
        } else {
            result = Compare(a.last_name, b.last_name);
            if (result === 0) {
                result = Compare(a.first_name, b.first_name);
            }
        }
        return (sortDir === 'asc') ? result : -result;
    });

    $('#btnSortAsc').attr('aria-pressed', sortDir === 'asc');
    $('#btnSortDesc').attr('aria-pressed', sortDir === 'desc');

    DisplayCustomer(list);
}

function Compare(a, b) {
    return (a || '').localeCompare(b || '', undefined, { sensitivity: 'base', numeric: true });
}


function DisplayCustomer(list) {
    const $tbody = $('#tableCustomers tbody').empty();
    $('#customerCount').text(list.length + ' of ' + allCustomers.length + ' shown');

    if (list.length === 0) {
        $tbody.append('<tr><td colspan="7" class="empty-state">No customers found.</td></tr>');
        return;
    }

    list.forEach(function(c) {
        const $actions = $('<td class="text-nowrap">')
            .append('<button type="button" class="row-action btnEditCustomer">Edit</button>')
            .append('<button type="button" class="row-action row-action--delete btnDeleteCustomer">Delete</button>');

        $('<tr>')
            .data('customer', c)
            .append($('<td>').text(c.customer_id))
            .append($('<td>').text(c.first_name))
            .append($('<td>').text(c.last_name))
            .append($('<td>').text(c.contact_no))
            .append($('<td>').text(c.email))
            .append($('<td>').text(c.messenger))
            .append($actions)
            .appendTo($tbody);
    });
}


//EDIT
$(document).on('click', '.btnEditCustomer', function() {
    const $row = $(this).closest('tr');
    const c = $row.data('customer');

    isEditing = true;
    $('#tableCustomers tbody tr').removeClass('is-editing');
    $row.addClass('is-editing');

    $('#txtCustomerId').val(c.customer_id);
    $('#txtFirstName').val(c.first_name);
    $('#txtLastName').val(c.last_name);
    $('#txtContactNo').val(c.contact_no);
    $('#txtEmail').val(c.email);
    $('#txtMessenger').val(c.messenger);

    $('#formTitle').text('Editing ' + c.customer_id);
    $('#btnSave').text('Update customer');
    $('#btnClear').text('Cancel');
    $('#customerForm').removeClass('was-validated');
    $('#formTitle')[0].scrollIntoView();
});


//DELETE
$(document).on('click', '.btnDeleteCustomer', function() {
    const c = $(this).closest('tr').data('customer');

    AppDialog.confirm({
        title: 'Delete customer',
        message: 'Delete ' + c.first_name + ' ' + c.last_name + '?',
        confirmText: 'Delete',
        danger: true
    }).then(function(ok) {
        if (ok) { DeleteCustomer(c); }
    });
});

function DeleteCustomer(c) {
    $.post('php/dbcustomer.php', { func_name: 'DeleteCustomer', CustomerId: c.customer_id }, null, 'json')
        .done(function() {
            if (isEditing && $('#txtCustomerId').val() === c.customer_id) {
                ResetForm();
            }
            ShowStatus('Customer deleted.');
            LoadCustomers();
        })
        .fail(function(xhr) {
            AppDialog.error('Delete failed', xhr);
        });
}


//CLEAR/CANCEL EDIT
$(document).on('click', '#btnClear', ResetForm);

function ResetForm() {
    $('#customerForm')[0].reset();
    $('#customerForm').removeClass('was-validated');
    $('#txtCustomerId').val('');   // a hidden box is not cleared by reset()
    $('#tableCustomers tbody tr').removeClass('is-editing');
    $('#alertSuccess').addClass('d-none');

    isEditing = false;
    $('#formTitle').text('New customer');
    $('#btnSave').text('Save customer');
    $('#btnClear').text('Clear');
}

function ShowStatus(message) {
    $('#alertSuccess').text(message).removeClass('d-none');
    setTimeout(function() { $('#alertSuccess').addClass('d-none'); }, 3000);
}
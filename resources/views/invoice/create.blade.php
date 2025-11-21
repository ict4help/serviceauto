@extends('layouts.app')

@section('content')

<title>{{ __('general.Invoice') }}</title>

<div class="shadow p-2 text-start px-4"> 

        <div class="text-left fs-4" style="margin-left: 90px;">
            <b><i class="bi bi-file-spreadsheet-fill"></i> {{ __('general.Invoice') }} | {{ __('general.Create') }}</b>
            <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill float-end" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('invoice.store') }}">
        @csrf

    <div class="row">
        <div class="col-12 text-center mb-2">{{ __('general.Invoice') }} {{ __('general.Details') }}<hr>
            <div class="border p-2 align-items-start">
                <div class="row">
                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="companyID">{{ __('general.Company') }}</label>
                        <select class="form-select" name="company_id" id="companyID" aria-label="companyID" required="true">
                            <option value="" disabled selected>{{ __('general.Select') }}</option>
                            @foreach($companies as $company) <option value="{{ $company->id }}">{{ $company->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="clientId">{{ __('general.Client') }}</label>
                        <select class="form-select" name="client_id" id="clientId" aria-label="clientId" required="true">
                            <option value="" disabled selected>{{ __('general.Select') }}</option>
                            @foreach($clients as $client) <option value="{{ $client->id }}">({{ $client->id }}) - {{ $client->name }}</option>@endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="serviceId">{{ __('general.Service') }}</label>
                        <select class="form-select" name="service_id" id="serviceId" aria-label="serviceId" required>
                            <option value="" disabled selected>{{ __('general.Select') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-3 mb-4">
                        <label class="input-group mb-1" for="invoiceDate">{{ __('general.Date') }}</label>
                        <input type="date" name="invoicedate" id="invoiceDate" class="form-control" aria-label="invoiceDate" required>
                    </div>

                    <div class="col-sm-12 col-md-3 mb-4">
                        <label class="input-group mb-1" for="dueDate">{{ __('general.Due_Date') }}</label>
                        <input type="date" name="duedate" id="dueDate" class="form-control" aria-label="dueDate" required>
                    </div>

                    <div class="col-sm-12 col-md-3 mb-4">
                        <label class="input-group mb-1" for="statusInvoice">{{ __('general.Status') }}</label>
                        <select class="form-select" name="status" id="statusInvoice" aria-label="statusInvoice" required="true">
                            <!-- <option value="" disabled selected>{{ __('general.Select') }}</option> -->
                            <option value="Draft">{{ __('general.Draft') }}</option>
                            <option value="Overdue">{{ __('general.Overdue') }}</option>
                            <option value="Unpaid">{{ __('general.Unpaid') }}</option>
                            <option value="Paid">{{ __('general.Paid') }}</option>
                            <option value="Cancelled">{{ __('general.Cancelled') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-3 mb-4">
                        <label class="input-group mb-1" for="paidInvoice">{{ __('general.Paid_Amount') }}</label>
                        <input type="number" step="any" name="paid" value="0" id="paidInvoice" class="form-control" aria-label="paidInvoice" required>
                    </div>

                    <div class="col-sm-12 col-md-6 mb-4">
                        <label class="input-group mb-1" for="InvoiceTypeCode">{{ __('general.Invoice_Type_Code') }}</label>
                        <select class="form-select" name="typecode" id="InvoiceTypeCode" aria-label="InvoiceTypeCode">
                            <option value="" disabled selected>{{ __('general.Select') }}</option>
                            <option value="380">{{ __('general.380_Sales_Invoice') }}</option>
                            <option value="381">{{ __('general.381_Cancellation_Invoice_Credit_Note') }}</option>
                            <option value="384">{{ __('general.384_Corrected_Invoice') }}</option>
                            <option value="389">{{ __('general.389_Self_Invoice') }}</option>
                            <option value="751">{{ __('general.751_Self_Invoice') }}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-6 mb-4">
                        <label class="input-group mb-1" for="DescriptionCode">{{ __('general.Description_Code') }}</label>
                        <select class="form-select" name="descriptioncode" id="DescriptionCode" aria-label="DescriptionCode">
                            <option value="" disabled selected>{{ __('general.Select') }}</option>
                            <option value="3">{{ __('general.3_Invoice_Issue_Date') }}</option>
                            <option value="35">{{ __('general.35_Actual_Delivery_Date') }}</option>
                            <option value="432">{{ __('general.432_Payment_Date') }}</option>
                        </select>
                    </div>                    

                    <div class="col-sm-12 col-md-12 mb-4">
                        <label class="input-group mb-1" for="noteInvoice">{{ __('general.Note') }}</label>
                        <textarea type="textarea" name="note" id="noteInvoice" class="form-control" aria-label="noteInvoice" placeholder="{{ __('general.Invoice_Note_Placeholder') }}" required rows="5"></textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 text-center">{{ __('general.Item') }} {{ __('general.Details') }}<hr>
            <div class="border p-2 align-items-start mb-2">
                <div class="row">
                    <div class="col-sm-12 p-4 mb-2">
                        <button type="button" name="add" id="add" class="btn btn-success"><i class="bi bi-plus-square"></i></button>
                        @include('invoice.invoiceitemaddrow')
                    </div>
                </div>
                <div class="row p-4">
                    <div class="col-sm-12">{{ __('general.Total') }} {{ __('general.Update') }}<hr>
                        <div class="row">
                            <div class="col-sm-12 p-4 mb-2 text-end">
                                <label>{{ __('general.Subtotal') }}:</label>
                                <input type="text" id="totalnetupdated" class="text-end totalnetupdated" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 p-4 mb-2 text-end">
                                <label>{{ __('general.VAT') }}:</label>
                                <input type="text" id="totalvatupdated" class="text-end totalvatupdated" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-12 p-4 mb-2 text-end">
                                <label>{{ __('general.Total') }}:</label>
                                <input type="text" id="totalbrutupdated" class="text-end text-white bg-success totalbrutupdated" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

        <input type="submit" class="btn btn-sm btn-success" name="submit" value="{{ __('general.Submit') }}">
        <!-- <a href="{{ url()->previous() }}" class="btn btn-danger">{{ __('general.Cancel') }}</a> -->
        <a href="{{ route('invoice.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>

    </form>

</div>
<style>
    /* Responsive invoice / creditnote tables */
    @media (max-width: 1080px) {
        table.display thead {
            display: none;
        }

        table.display, 
        table.display tbody, 
        table.display tr, 
        table.display td {
            display: block;
            width: 100%;
        }

        table.display tr {
            margin-bottom: 1rem;
            border: 1px solid #ddd;
            padding: 10px;
            border-radius: 8px;
            background: #fafafa;
        }

        table.display td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 6px 8px;
            border-bottom: 1px solid #eee;
        }

        table.display td:last-child {
            border-bottom: none;
        }

        table.display td::before {
            content: attr(data-label);
            font-weight: bold;
            text-align: left;
            padding-right: 10px;
            color: #333;
        }

        /* Make inputs fit */
        table.display td input,
        table.display td select {
            max-width: 250px;
        }
    }
</style>
@stop

@section('javascripts')

<script type="text/javascript" >

    $('#exampleInvoiceItemAddRow').DataTable({
    layout: {
      topStart: {
          buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    columnDefs: [{ width: '4%', targets: 0 }, { width: '15%', targets: 1 }, { width: '15%', targets: 2 }, { width: '8%', targets: 3 }, { width: '10%', targets: 4 }, { width: '8%', targets: 5 }, { width: '7%', targets: 6 }, { width: '6%', targets: 7 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script type="text/javascript"> 

$(document).ready(function() {
    var i = 1;

    // Butonul de adăugare a unui nou rând
    $('#add').click(function() {
    i++;

        $('#exampleInvoiceItemAddRow tbody').append(`
            <tr id="row${i}">
                <td data-label="Remove">
                    <button type="button" name="remove" id="${i}" class="btn btn-danger btn_remove">
                        <i class="bi bi-x-square"></i>
                    </button>
                </td>

                <td data-label="{{ __('general.Item') }}">
                    <select class="form-select item-select" name="item_id[]" required>
                        <option value="" disabled selected>{{ __("general.Select") }}</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                        @endforeach
                    </select>
                </td>

                <td data-label="{{ __('general.Code') }}">
                    <input type="text" name="code[]" class="form-control code" readonly>
                </td>

                <td data-label="{{ __('general.Tax') }} %">
                    <input type="text" name="tax_id[]" class="form-control tax_id" readonly>
                </td>

                <td data-label="{{ __('general.Price') }}">
                    <input type="text" name="price[]" class="form-control price" readonly>
                </td>

                <td data-label="{{ __('general.QTY') }}">
                    <input type="number" step="any" min="0" max="15" name="qty[]" class="form-control qty" required>
                </td>

                <td data-label="{{ __('general.Discount') }}">
                    <input type="number" step="any" min="0" max="5" value="0" name="discount[]" class="form-control discount" required>
                </td>

                <td data-label="{{ __('general.Subtotal') }}">
                    <input type="text" name="subtotal[]" class="form-control subtotal" readonly>
                </td>

                <td data-label="{{ __('general.VAT') }}">
                    <input type="text" name="subtotalvat[]" class="form-control subtotalvat" readonly>
                </td>

                <td data-label="{{ __('general.Total') }}">
                    <input type="text" name="subtotalbrut[]" class="form-control subtotalbrut" readonly>
                </td>
            </tr>
        `);
    });
    
    // Ștergere rând
    /*$(document).on('click', '.btn_remove', function() {
        var buttonId = $(this).attr("id");
        $('#row' + buttonId).remove();
    });*/

    // Remove a row
    $(document).on('click', '.btn_remove', function(){  
        const buttonId = $(this).attr("id");  
        $('#row' + buttonId).remove();

        // Update the total when a row is removed
        calculateTotalNetUpdated();
        calculateTotalVATUpdated();
        calculateTotalBrutUpdated();
    });

    // Populate item details dynamically
    $(document).on('change', '[name="item_id[]"]', function(e){
        var item_id1 = $(this).val(); // Selected ID
        var row = $(this).closest('tr'); // Find the current row

        // Perform AJAX call
        // $.get('{{ url('itemid-dropdown') }}?item_id=' + item_id1, function(data) {
        $.get('{{ url('itemid-dropdown') }}', { item_id: item_id1 }, function(data) {
            if (data.error) {
                alert(data.error); // Show error if item is not found
                return;
            }

            // Reset fields before updating
            row.find('[name="code[]"]').val('');
            row.find('[name="tax_id[]"]').val('');
            row.find('[name="price[]"]').val('');
            // Works too
            /*row.find('.code').val('');
            row.find('.tax_id').val('');
            row.find('.price').val('');*/

            // Update fields with received data
            row.find('[name="code[]"]').val(data.code);
            row.find('[name="tax_id[]"]').val(data.tax_id);
            row.find('[name="price[]"]').val(data.price).trigger('change');
            // Works too
            /*row.find('.code').val(data.code);
            row.find('.tax_id').val(data.tax_id);
            row.find('.price').val(data.price).trigger('change');*/

            // Manually trigger calculations after updating fields
            row.find('.price, .qty, .discount').trigger('input');
        }).fail(function(xhr) {
            alert("Error: " + xhr.responseText); // Display error message
        });
    });

    // Update subtotal, totalnet and totalbrut dynamically
    $(document).on('input change', '.price, .qty, .discount', function(){
        calculateSubtotals();
        calculateTotalNetUpdated();
        calculateTotalVATUpdated();
        calculateTotalBrutUpdated();
    });

    // Function to calculate subtotal for each row
    function calculateSubtotals() {
        $('#exampleInvoiceItemAddRow tr').each(function() {
            const row = $(this);
            const tax_id = parseFloat(row.find('.tax_id').val()) || 0;
            const price = parseFloat(row.find('.price').val()) || 0;
            const qty = parseFloat(row.find('.qty').val()) || 0;
            const discount = parseFloat(row.find('.discount').val()) || 0;
            const subtotal = (price * qty) - discount;
            const subtotalvat = (subtotal * tax_id) / 100;
            //const subtotalvat = (((price * qty) - discount) * (tax_id/100));
            const subtotalbrut = subtotal + subtotalvat;
            row.find('.subtotal').val(subtotal.toFixed(2));
            row.find('.subtotalvat').val(subtotalvat.toFixed(2));
            row.find('.subtotalbrut').val(subtotalbrut.toFixed(2));
        });
    }

    // Function to calculate the totalnetupdated for all rows
    function calculateTotalNetUpdated() {
        let totalnetupdated = 0;
        $('.subtotal').each(function() {
            const value = parseFloat($(this).val()) || 0;            
            totalnetupdated += value;            
        });

        $('#totalnetupdated').val(totalnetupdated.toFixed(2)); // Update the totalnetupdated field
    }

    // Function to calculate the totalvatupdated for all rows
    function calculateTotalVATUpdated() {
        let totalvatupdated = 0;
        $('.subtotalvat').each(function() {
            const value = parseFloat($(this).val()) || 0;
            totalvatupdated += value;
        });

        $('#totalvatupdated').val(totalvatupdated.toFixed(2)); // Update the totalvatupdated field
    }

    // Function to calculate the totalbrutupdated for all rows
    function calculateTotalBrutUpdated() {
        let totalbrutupdated = 0;
        $('.subtotalbrut').each(function() {
            const value = parseFloat($(this).val()) || 0;
            totalbrutupdated += value;
        });

        $('#totalbrutupdated').val(totalbrutupdated.toFixed(2)); // Update the totalbrutupdated field
    }
});

</script>

<script>
    document.getElementById('clientId').addEventListener('change', function () {
        const clientId = this.value;
        const serviceSelect = document.getElementById('serviceId');
        const BASE_URL = "{{ url('/') }}";

        // Clear current options
        serviceSelect.innerHTML = '<option disabled selected>Loading...</option>';

        fetch(`${BASE_URL}/get-services-by-client/${clientId}`)
            .then(response => response.json())
            .then(data => {
                serviceSelect.innerHTML = '<option disabled selected>Select...</option>';

                if (data.length === 0) {
                    serviceSelect.innerHTML += '<option disabled>No services found</option>';
                }

                data.forEach(service => {
                    const appointment = service.appointmentID;
                    const vehicle = appointment?.vehicleName;
                    const option = document.createElement('option');

                    option.value = service.id;
                    option.text = `(${service.id}) - ${service.vehicle.brand} ${service.vehicle.model} - ${service.vehicle.plate} - ${service.appointment_date}`;
                    serviceSelect.appendChild(option);
                });
            })
            .catch(error => {
                serviceSelect.innerHTML = '<option disabled>Error loading services</option>';
                console.error('Error:', error);
            });
    });
</script>

@stop
@extends('layouts.app')

@section('content')

<title>{{ __('general.Invoice') }}</title>

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-file-spreadsheet-fill"></i> {{ __('general.Invoice') }} | {{ __('general.View') }}</b>
        <div class="float-end">
        <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        <a href="{{ route('invoice.generatePDF',[$invoice->id]) }}" target="_blank"><i class="bi bi-filetype-pdf fs-2" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Export')}}"></i></a></div>
    </div><hr>

    <div class="row">
        <div class="col-12 text-center mb-2">{{ __('general.Invoice') }} {{ __('general.Details') }}<hr>
            <div class="border p-2 align-items-start">
                <div class="row">

                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="companyId">{{ __('Company') }}</label>
                        <select class="form-select" name="company_id" id="companyId" aria-label="companyId" disabled>
                            <option value="{{ $invoice->company_id }}" selected>{!! $invoice->invoiceService->appointmentID->companyName['name'] ?? ''!!}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="clientId">{{ __('general.Client') }}</label>
                        <select class="form-select" name="client_id" id="clientId" aria-label="clientId" disabled>
                            <option value="{{ $invoice->client_id }}" selected>({!! $invoice->invoiceService->appointmentID->clientName['id'] ?? ''!!}) - {!! $invoice->invoiceService->appointmentID->clientName['name'] ?? ''!!}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="serviceId">{{ __('general.Service') }}</label>
                        <select class="form-select" name="service_id" id="serviceId" aria-label="serviceId" disabled>
                            <option value="{{ $invoice->service_id }}" selected>({!! $invoice->invoiceService['id'] ?? ''!!}) - {!! $invoice->invoiceService->appointmentID->vehicleName['brand'] ?? ''!!} {!! $invoice->invoiceService->appointmentID->vehicleName['model'] ?? ''!!} - {!! $invoice->invoiceService->appointmentID->vehicleName['plate'] ?? ''!!} - {!! $invoice->invoiceService->appointmentID['appointment_date'] ?? ''!!}</option>
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="invoiceNumber">{{ __('general.Invoice_Number') }}</label>
                        <input type="text" name="invoice_number" value="{{ $invoice->invoice_number }}" id="invoiceNumber" class="form-control" aria-label="invoiceNumber" disabled>
                    </div>

                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="invoiceDate">{{ __('general.Date') }}</label>
                        <input type="text" name="invoicedate" value="{{ $invoice->invoicedate }}" id="invoiceDate" class="form-control" aria-label="invoiceDate" disabled>
                    </div>

                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="dueDate">{{ __('general.Due_Date') }}</label>
                        <input type="text" name="duedate" value="{{ $invoice->duedate }}" id="dueDate" class="form-control" aria-label="dueDate" disabled>
                    </div>

                    <div class="col-sm-12 col-md-3 mb-4">
                        <label class="input-group mb-1" for="InvoiceTypeCode">{{ __('general.Invoice_Type_Code') }}</label>
                        <select class="form-select" name="typecode" id="InvoiceTypeCode" aria-label="InvoiceTypeCode" disabled>
                        <option value="380" {{ $invoice->typecode == '380' ? 'selected' : '' }}>
                            {{ __('general.380_Sales_Invoice') }}
                        </option>
                        <option value="381" {{ $invoice->typecode == '381' ? 'selected' : '' }}>
                            {{ __('general.381_Cancellation_Invoice_Credit_Note') }}
                        </option>
                        <option value="384" {{ $invoice->typecode == '384' ? 'selected' : '' }}>
                            {{ __('general.384_Corrected_Invoice') }}
                        </option>
                        <option value="389" {{ $invoice->typecode == '389' ? 'selected' : '' }}>
                            {{ __('general.389_Self_Invoice') }}
                        </option>
                        <option value="751" {{ $invoice->typecode == '751' ? 'selected' : '' }}>
                            {{ __('general.751_Self_Invoice') }}
                        </option>
                    </select>
                    </div>

                    <div class="col-sm-12 col-md-3 mb-4">
                        <label class="input-group mb-1" for="DescriptionCode">{{ __('general.Description_Code') }}</label>
                        <select class="form-select" name="descriptioncode" id="DescriptionCode" aria-label="DescriptionCode" disabled>
                            <option value="3" {{ $invoice->descriptioncode == '3' ? 'selected' : '' }}>
                                {{ __('general.3_Invoice_Issue_Date') }}
                            </option>
                            <option value="35" {{ $invoice->descriptioncode == '35' ? 'selected' : '' }}>
                                {{ __('general.35_Actual_Delivery_Date') }}
                            </option>
                            <option value="432" {{ $invoice->descriptioncode == '432' ? 'selected' : '' }}>
                                {{ __('general.432_Payment_Date') }}
                            </option>
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-2 mb-4">
                        <label class="input-group mb-1" for="statusInvoice">{{ __('general.Status') }}</label>
                        <select class="form-select" name="status" id="statusInvoice" aria-label="statusInvoice" disabled>
                            <option value="Draft" {{ $invoice->status == 'Draft' ? 'selected' : '' }}>
                                {{ __('general.Draft') }}
                            </option>
                            <option value="Overdue" {{ $invoice->status == 'Overdue' ? 'selected' : '' }}>
                                {{ __('general.Overdue') }}
                            </option>
                            <option value="Unpaid" {{ $invoice->status == 'Unpaid' ? 'selected' : '' }}>
                                {{ __('general. Unpaid') }}
                            </option>
                            <option value="Paid" {{ $invoice->status == 'Paid' ? 'selected' : '' }}>
                                {{ __('general.Paid') }}
                            </option>
                            <option value="Cancelled" {{ $invoice->status == 'Cancelled' ? 'selected' : '' }}>
                                {{ __('general.Cancelled') }}
                            </option>
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-2 mb-4">
                        <label class="input-group mb-1" for="totalInvoice">{{ __('general.Total') }}</label>
                        <input type="number" step="0.01" name="total" value="{{ $invoice->total }}" id="totalInvoice" class="form-control" aria-label="totalInvoice" disabled>
                    </div>

                    <div class="col-sm-12 col-md-2 mb-4">
                        <label class="input-group mb-1" for="paidInvoice">{{ __('general.Paid_Amount') }}</label>
                        <input type="number" step="0.01" name="paid" value="{{ $invoice->paid }}" id="paidInvoice" class="form-control" aria-label="paidInvoice" disabled>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="noteInvoice">{{ __('general.Note') }}</label>
                        <textarea type="textarea" name="note" id="noteInvoice" class="form-control" aria-label="noteInvoice" placeholder="This will be visible in the Invoice footer page." disabled rows="5">{{ $invoice->note }}</textarea>
                    </div>
                </div>
            </div>
        </div>
            <a href="{{ route('invoice.index') }}" class="btn btn-sm btn-danger">{{ __('general.Cancel') }}</a>
    </div>    

    </form><br>

    <div class="col-sm-12 col-md-12 col-lg-12 col-xlg-12 text-center">Item Details<hr>
        <div class="border p-2 align-items-start mb-2 bg-secondary bg-opacity-10">
            <div class="row">
                <div class="col-sm-12 p-4 mb-2">
                    
                    @include('invoice.invoiceitem_show')
                    
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('javascripts')

<script type="text/javascript" >

    $('#exampleInvoiceItemAddRow').DataTable({
    layout: {
      topStart: {
          //buttons: ['copy', 'csv', 'excel', 'print']
      }
    },
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '4%', targets: 0 }, { width: '10%', targets: 1 }, { width: '10%', targets: 2 }, { width: '8%', targets: 3 }, { width: '10%', targets: 4 }, { width: '10%', targets: 5 }, { width: '8%', targets: 6 }, { width: '8%', targets: 7 }, { width: '8%', targets: 8 }, { width: '6%', targets: 9 }, { width: '8%', targets: 10 }] //the width of an column (e.g. 0 is first one)

});
</script>

<script type="text/javascript">

    $('#invoiceInvoiceItem').DataTable({
        layout: {
          topStart: {
              buttons: ['copy', 'csv', 'excel', 'print']
          }
        },
        scrollX: true,
        responsive: true,
        order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
        //columnDefs: [{ width: '6%', targets: 0 }, { width: '20%', targets: 1 }, { width: '20%', targets: 2 }, { width: '6%', targets: 3 }, { width: '6%', targets: 4 }, { width: '6%', targets: 5 }, { width: '6%', targets: 6 }, { width: '6%', targets: 7 }] //the width of an column (e.g. 0 is first one)

    });

</script>

<script type="text/javascript"> 
$(document).ready(function(){  
    var i = 1;
    var totalnetDB = {{ $totalnet }}; // Fetch service fee from backend
    var totalvatDB = {{ $totalvat }};
    var totalbrutDB = {{ $totalbrut }};

    // Add new rows dynamically
    $('#add').click(function(){  
        i++;

        $('#exampleInvoiceItemAddRow tbody').append(`
            <tr id="row${i}">
                <th><button type="button" name="remove" id="${i}" class="btn btn-danger btn_remove"><i class="bi bi-x-square"></i></button></th>
                <th>
                    <select class="form-select item-select" name="item_id[]" aria-label="itemId" disabled>
                        <option value="" disabled selected>{{ __("general.Select") }}</option>
                        @foreach($items as $item)
                            <option value="{{ $item->id }}">{{ $item->item_name }}</option>
                        @endforeach
                    </select>
                </th>
                <th><input type="text" name="code[]" class="form-control code" disabled></th>
                <th><input type="text" name="tax_id[]" class="form-control tax_id" disabled></th>
                <th><input type="text" name="price[]" class="form-control price" disabled></th>
                <th><input type="number" step="any" min="0" max="15" name="qty[]" class="form-control qty" disabled></th>
                <th><input type="number" step="any" min="0" max="5" value="0" name="discount[]" class="form-control discount" disabled></th>
                <th><input type="text" name="subtotal[]" class="form-control subtotal" disabled></th>
                <th><input type="text" name="subtotalvat[]" class="form-control subtotalvat" disabled></th>
                <th><input type="text" name="subtotalbrut[]" class="form-control subtotalbrut" disabled></th>
            </tr>
        `);  
    });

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
        $.get('{{ url('itemid-dropdown') }}?item_id=' + item_id1, function(data) {
            if (data.error) {
                alert(data.error); // Show error if item is not found
                return;
            }

            // Reset fields before updating
            row.find('[name="code[]"]').val('');
            row.find('[name="tax_id[]"]').val('');
            row.find('[name="price[]"]').val('');

            // Update fields with received data
            row.find('[name="code[]"]').val(data.code);
            row.find('[name="tax_id[]"]').val(data.tax_id);
            row.find('[name="price[]"]').val(data.price).trigger('change');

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
        let totalNetInvoice = 0;
        $('.subtotal').each(function() {
            const value = parseFloat($(this).val()) || 0;            
            totalnetupdated += value;            
        });

        totalNetInvoice = totalnetupdated + totalnetDB;

        $('#totalnetupdated').val(totalnetupdated.toFixed(2)); // Update the totalnetupdated field
        $('#totalNetInvoice').val(totalNetInvoice.toFixed(2)); // Update the totalNetInvoice field
    }

    // Function to calculate the totalvatupdated for all rows
    function calculateTotalVATUpdated() {
        let totalvatupdated = 0;
        let totalVATInvoice = 0;
        $('.subtotalvat').each(function() {
            const value = parseFloat($(this).val()) || 0;
            totalvatupdated += value;
        });

        totalVATInvoice = totalvatupdated + totalvatDB;

        $('#totalvatupdated').val(totalvatupdated.toFixed(2)); // Update the totalvatupdated field
        $('#totalVATInvoice').val(totalVATInvoice.toFixed(2)); // Update the totalVATInvoice field
    }

    // Function to calculate the totalbrutupdated for all rows
    function calculateTotalBrutUpdated() {
        let totalbrutupdated = 0;
        let totalBrutInvoice = 0;
        $('.subtotalbrut').each(function() {
            const value = parseFloat($(this).val()) || 0;
            totalbrutupdated += value;
        });

        totalBrutInvoice = totalbrutupdated + totalbrutDB;

        $('#totalbrutupdated').val(totalbrutupdated.toFixed(2)); // Update the totalbrutupdated field
        $('#totalBrutInvoice').val(totalBrutInvoice.toFixed(2)); // Update the totalBrutInvoice field
    }
    
});
</script>

@stop
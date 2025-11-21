@extends('layouts.app')

@section('content')

<title>{{ __('general.Invoice') }}</title>

<div class="shadow p-2 text-start px-4"> 

    <div class="text-left fs-4" style="margin-left: 90px;">
        <b><i class="bi bi-file-spreadsheet-fill"></i> {{ __('general.Invoice') }} | {{ __('general.Edit') }}</b>
        <div class="float-end">
        <a href="{{url()->previous()}}" class="bi bi-arrow-left-square-fill" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Back')}}"></a>
        <a href="{{ route('invoice.generatePDF',[$invoice->id]) }}" target="_blank"><i class="bi bi-filetype-pdf fs-2" data-bs-toggle="tooltip" data-bs-placement="bottom" data-bs-title="{{__('general.Export')}}"></i></a></div>
    </div><hr>

    <form enctype="multipart/form-data" method="POST" action="{{ route('invoice.update', $invoice->id) }}">
    @csrf
    @method('PUT')

    <div class="row">
        <div class="col-12 text-center mb-2">{{ __('general.Invoice') }} {{ __('general.Details') }}<hr>
            <div class="border p-2 align-items-start">
                <div class="row">
                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="companyId">{{ __('Company') }}</label>
                        <select class="form-select" name="company_id" id="companyId" aria-label="companyId" required>
                            @foreach($companies as $company)
                                <option value="{{ $company->id }}"
                                    @if($company->id == $invoice->invoiceService->appointmentID->companyName['id']) selected @endif>
                                    ({{ $company->id }}) - {{ $company->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="clientId">{{ __('general.Client') }}</label>
                        <select class="form-select" name="client_id" id="clientId" aria-label="clientId" required="true">
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}"
                                    @if($client->id == $invoice->invoiceService->appointmentID->clientName['id']) selected @endif>
                                    ({{ $client->id }}) - {{ $client->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- This is used for <select> dropdown instead input -->
                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="serviceId">{{ __('general.Service') }}</label>
                        <select class="form-select" name="service_id" id="serviceId" aria-label="serviceId" required="true">
                            @php
                            $currentClientId = $invoice->invoiceService->appointmentID->client_id;
                            @endphp
                            @foreach($services as $service)
                                @if($service->appointmentID->client_id == $currentClientId)
                                    <option value="{{ $service->id }}"
                                        @if($service->id == $invoice->invoiceService['id']) selected @endif>
                                        ({{ $service->id }}) - {{ $service->appointmentID->vehicleName->brand }} {{ $service->appointmentID->vehicleName->model }} - {{ $service->appointmentID->vehicleName->plate }} - {{ $service->appointmentID->appointment_date }}
                                    </option>
                                @endif
                            @endforeach
                        </select>                        
                    </div>

                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="invoiceNumber">{{ __('general.Invoice_Number') }}</label>
                        <input type="text" name="invoice_number" value="{{ $invoice->invoice_number }}" id="invoiceNumber" class="form-control" aria-label="invoiceNumber" readonly>
                    </div>

                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="invoiceDate">{{ __('general.Date') }}</label>
                        <input type="date" name="invoicedate" value="{{ $invoice->invoicedate }}" id="invoiceDate" class="form-control" aria-label="invoiceDate" required>
                    </div>

                    <div class="col-sm-12 col-md-4 mb-4">
                        <label class="input-group mb-1" for="dueDate">{{ __('general.Due_Date') }}</label>
                        <input type="date" name="duedate" value="{{ $invoice->duedate }}" id="dueDate" class="form-control" aria-label="dueDate" required>
                    </div>

                    <div class="col-sm-12 col-md-3 mb-4">
                        <label class="input-group mb-1" for="InvoiceTypeCode">{{ __('general.Invoice_Type_Code') }}</label>
                        <select class="form-select" name="typecode" id="InvoiceTypeCode" aria-label="InvoiceTypeCode">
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
                        <select class="form-select" name="descriptioncode" id="DescriptionCode" aria-label="DescriptionCode">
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

                    <div class="col-sm-12 col-md-3 mb-4">
                        <label class="input-group mb-1" for="statusInvoice">{{ __('general.Status') }}</label>
                        <select class="form-select" name="status" id="statusInvoice" aria-label="statusInvoice" required>
                            <option value="Draft" {{ $invoice->status == 'Draft' ? 'selected' : '' }}>
                                {{ __('general.Draft') }}
                            </option>
                            <option value="Overdue" {{ $invoice->status == 'Overdue' ? 'selected' : '' }}>
                                {{ __('general.Overdue') }}
                            </option>
                            <option value="Unpaid" {{ $invoice->status == 'Unpaid' ? 'selected' : '' }}>
                                {{ __('general.Unpaid') }}
                            </option>
                            <option value="Paid" {{ $invoice->status == 'Paid' ? 'selected' : '' }}>
                                {{ __('general.Paid') }}
                            </option>
                            <option value="Cancelled" {{ $invoice->status == 'Cancelled' ? 'selected' : '' }}>
                                {{ __('general.Cancelled') }}
                            </option>
                        </select>
                    </div>

                    <div class="col-sm-12 col-md-3 mb-4">
                        <label class="input-group mb-1" for="paidInvoice">{{ __('general.Paid_Amount') }}</label>
                        <input type="number" step="0.01" name="paid" value="{{ $invoice->paid }}" id="paidInvoice" class="form-control" aria-label="paidInvoice" required>
                    </div>

                    <div class="col-sm-12 mb-4">
                        <label class="input-group mb-1" for="noteInvoice">{{ __('general.Note') }}</label>
                        <textarea type="textarea" name="note" id="noteInvoice" class="form-control" aria-label="noteInvoice" placeholder="This will be visible in the Invoice footer page." required rows="5">{{ $invoice->note }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 text-center">{{ __('general.Add_New_Item') }}<hr>
            <div class="border p-2 align-items-start mb-2 bg-secondary bg-opacity-10">
                <div class="row">
                    <div class="col-sm-12 p-4 mb-2">
                        <button type="button" name="add" id="add" class="btn btn-success"><i class="bi bi-plus-square"></i></button>
                        <table id="exampleInvoiceItemAddRow" class="display" style="width:100%">
                            <thead>
                                <tr>
                                    <th></th>
                                    <th>{{ __('general.Item') }}</th>
                                    <th>{{ __('general.Code') }}</th>
                                    <th>{{ __('general.Tax') }} %</th>
                                    <th>{{ __('general.Price') }}</th>
                                    <th>{{ __('general.QTY') }}</th>
                                    <th>{{ __('general.Discount') }}</th>
                                    <th>{{ __('general.Subtotal') }}</th>
                                    <th>{{ __('general.VAT') }}</th>
                                    <th>{{ __('general.Total') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>               
                    </div>
                </div>

                <div class="row p-4">
                    <div class="col-sm-6">{{ __('general.Before_Update') }}<hr>
                        @if($invoice->invoiceService->appointmentID->companyName->currency_position == 'Before')
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                {{ __('general.Subtotal') }}:
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                {{ $currency }} {{ $totalnet }}
                                <input type="text" id="totalnetDB" value="{{ $totalnet }}" class="text-end totalnetDB" hidden>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                {{ __('general.VAT') }}:
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                {{ $currency }} {{ $totalvat }}
                                <input type="text" id="totalvatDB" value="{{ $totalvat }}" class="text-end totalvatDB" hidden>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <b>{{ __('general.Total') }}:</b>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                {{ $currency }} {{ $totalbrut }}
                                <input type="text" id="totalbrutDB" value="{{ $totalbrut }}" class="text-end totalbrutDB" hidden>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                {{ __('general.Paid') }}:
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                {{ $currency }} {{ $paid }}
                                <input type="text" id="paidDB" value="{{ $paid }}" class="text-end paidDB" hidden>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <b>{{ __('general.Amout_Due') }}</b>
                            </div>
                            @if($amount_due > 0)
                            <div class="col-sm-6 p-4 mb-2 text-start text-warning border-bottom">                        
                                <b>You own money ={{ $currency }} {{ $amount_due }}</b>
                            @elseif($amount_due == 0)
                            <div class="col-sm-6 p-4 mb-2 text-start text-success border-bottom"> 
                                <b style="text-bg-primary">{{ $currency }} {{ $amount_due }}</b>
                            </div>
                            @else
                            <div class="col-sm-6 p-4 mb-2 text-start text-danger border-bottom"> 
                                <b style="text-bg-primary">{{ $currency }} {{ $amount_due }}</b>
                            </div>
                            @endif
                        </div>
                        @else
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                {{ __('general.Subtotal') }}:
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                {{ $totalnet }} {{ $currency }}
                                <input type="text" id="totalnetDB" value="{{ $totalnet }}" class="text-end totalnetDB" hidden>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                {{ __('general.VAT') }}:
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                {{ $totalvat }} {{ $currency }}
                                <input type="text" id="totalvatDB" value="{{ $totalvat }}" class="text-end totalvatDB" hidden>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <b>{{ __('general.Total') }}:</b>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                {{ $totalbrut }} {{ $currency }}
                                <input type="text" id="totalbrutDB" value="{{ $totalbrut }}" class="text-end totalbrutDB" hidden>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                {{ __('general.Paid') }}:
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start border-bottom">
                                {{ $paid }} {{ $currency }}
                                <input type="text" id="paidDB" value="{{ $paid }}" class="text-end paidDB" hidden>
                            </div>
                        </div>
                        <div class="row">                            
                            @if($amount_due > 0)
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <b>{{ __('general.You_Own_Money') }}</b>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start text-warning border-bottom">                        
                                <b style="text-bg-primary">{{ $amount_due }} {{ $currency }}</b>
                            </div>
                            @elseif($amount_due == 0)
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <b>{{ __('general.Amout_Due') }}</b>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start text-success border-bottom"> 
                                <b style="text-bg-primary">{{ $amount_due }} {{ $currency }}</b>
                            </div>
                            @else
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <b>{{ __('general.Amout_Due') }}</b>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start text-danger border-bottom"> 
                                <b style="text-bg-primary"> {{ $amount_due }} {{ $currency }}</b>
                            </div>
                            @endif
                        </div>
                        @endif
                    </div>

                    <div class="col-sm-6">{{ __('general.After_Update') }}<hr>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <label>{{ __('general.Subtotal') }}:</label>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start">
                                <input type="text" id="totalnetupdated" class="text-end totalnetupdated" readonly>+ {{ $totalnet }} 
                                <input type="text" id="totalNetInvoice" class="text-end totalNetInvoice" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <label>{{ __('general.VAT') }}:</label>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start">
                                <input type="text" id="totalvatupdated" class="text-end totalvatupdated" readonly>+ {{ $totalvat }} 
                                <input type="text" id="totalVATInvoice" class="text-end totalVATInvoice" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6 p-4 mb-2 text-end">
                                <label><b>{{ __('general.Total') }}:</b></label>
                            </div>
                            <div class="col-sm-6 p-4 mb-2 text-start">
                                <input type="text" id="totalbrutupdated" class="text-end totalbrutupdated" readonly>+ {{ $totalbrut }} 
                                <input type="text" id="totalBrutInvoice" class="text-end text-white bg-success totalBrutInvoice" readonly>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
                    <div class="row">
                <input type="submit" class="btn btn-sm btn-success col-md-6" name="submit" value="{{ __('general.Submit') }}">
                <a href="{{ route('invoice.index') }}" class="btn btn-sm btn-danger col-md-6">{{ __('general.Cancel') }}</a>
            </div>
        </div>
        </div>
    </div>    

    </form><br>

    <div class="col-sm-12 col-md-12 col-lg-12 col-xlg-12 text-center">{{ __('general.Item') }} {{ __('general.Details') }}<hr>
        <div class="border p-2 align-items-start mb-2">
            <div class="row">
                <div class="col-sm-12 p-4 mb-2">
                    
                    @include('invoice.invoiceitem')

                    <!-- <button type="button" name="add" id="add" class="btn btn-success"><i class="bi bi-plus-square"></i></button> -->
                    
                </div>
            </div>
        </div>
    </div>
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

                <td data-label="Remove">
                    <button type="button" name="remove" id="${i}" class="btn btn-danger btn_remove">
                        <i class="bi bi-x-square"></i>
                    </button>
                </td>

                <td data-label="{{ __('general.Item') }}">
                    <select class="form-select item-select" name="item_id[]" aria-label="itemId" required>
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

<!-- This is used for <select> dropdown form under Service -->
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

<!-- This is used for input form under Service -->
<!-- <script>
    document.getElementById('clientId').addEventListener('change', function () {
        const clientId = this.value;
        const serviceDisplay = document.getElementById('serviceIdDisplay');
        const serviceHiddenInput = document.getElementById('serviceId'); // the hidden input
        const BASE_URL = "{{ url('/') }}";

        // Indicate loading
        serviceDisplay.value = 'Loading services...';
        serviceHiddenInput.value = '';

        fetch(`${BASE_URL}/get-services-by-client/${clientId}`)
            .then(response => response.json())
            .then(data => {
                if (!data.length) {
                    serviceDisplay.value = 'No services found';
                    serviceHiddenInput.value = '';
                    return;
                }

                // Select the first service by default
                const service = data[0];
                const vehicle = service.vehicle;
                const displayText = `(${service.id}) - ${vehicle.brand} ${vehicle.model} - ${vehicle.plate} - ${service.appointment_date}`;

                serviceDisplay.value = displayText;
                serviceHiddenInput.value = service.id;
            })
            .catch(error => {
                serviceDisplay.value = 'Error loading services';
                console.error('Error:', error);
            });
    });
</script> -->

@stop
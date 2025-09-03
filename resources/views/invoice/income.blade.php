@extends('layouts.app')

@section('content')

<title>{{ __('general.Invoice') }}  {{ __('general.Income') }}</title>

<div class="shadow p-2 mt-2 bg-body-tertiary rounded">

    <div class="text-left fs-4" style="margin-left: 90px;"><b><i class="bi bi-tools"></i> {{ __('general.Incomes')}} | {{ __('general.This_Month')}}</b>
        <i class="bi bi-arrow-right-circle"></i>
    </div><hr>

    <div class="p-3">
        <table id="exampleIncome" class="table table-striped table-bordered table-hover table-condensed table-responsive text-start {{ count($incomes) > 0 ? 'datatable' : '' }} dt-select" style="width: 100%; font-size: 14px;">
            <thead>
                <tr class="text-bg-secondary">
                    <th>{{ __('general.Company') }}</th>
                    <th>{{ __('general.Invoice') }}</th>
                    <th>{{ __('general.Month') }}</th>
                    <th>{{ __('general.Incomes') }}</th>
                    <th>{{ __('general.Expenses') }}</th>
                    <th>{{ __('general.Currency') }}</th>
                </tr>
            </thead>
            
            <tbody>
                @if (count($incomes) > 0)
                    @foreach ($incomes as $income)
                    
                        <tr data-entry-id="{{ $income->id }}">
                            <td>{{ $income->company }}</td>
                            <td>{{ $income->invoice_number }}</td>
                            <td>{{ $income->month }}</td>
                            <td>{{ $income->income }}</td>
                            <td>{{ $income->expense }}</td>
                            <td>{{ $income->currency }}</td>
                        </tr>                                            
                    @endforeach
                @else
                @endif
            </tbody>
        </table>
    </div>
</div>

@endsection

@section('javascripts')
<script type="text/javascript" >

    $('#exampleIncome').DataTable({
    layout: {
        topStart: {
            buttons: ['copy', 'csv', 'excel', 'print', 'pageLength']
        }
    },
    pageLength: 100, // Set default number of records per page
    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]], // Dropdown options
    scrollX: true,
    responsive: true,
    order: [[0, 'desc']] // Ensure this matches the intended column (0 is the first column, 'desc' for descending)
    //columnDefs: [{ width: '20%', targets: 0 }] //the width of an column (e.g. 0 is first one)

});
</script>
@endsection
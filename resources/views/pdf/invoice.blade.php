<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', '') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @include('partials.stylesheets_pdf')   

        <?php
        use Carbon\Carbon as Carbon;
        use App\Models\Setting as Setting;
        ?>

        

        <?php    
            if(Schema::hasTable('settings')){
                $sitename = Setting::orderBy('id', 'asc')->value('sitename');
                $showsitelogo = Setting::orderBy('id', 'asc')->value('show_site_logo');
                $showinvoicenote = Setting::orderBy('id', 'asc')->value('show_invoice_note');
                $showcompanyterm = Setting::orderBy('id', 'asc')->value('show_company_term');
                $showcompanynote = Setting::orderBy('id', 'asc')->value('show_company_note');
            }
        ?>
        <?php 
            $logoPath = public_path('myfiles/uploads/logo/logo.png');
            $logoData = base64_encode(file_get_contents($logoPath));
        ?> 

    </head>

    <body>

        @if (Auth::user()->isAdmin() OR Auth::user()->isOffice() OR $clients->id == auth()->id())

        <title>{{ __('general.Invoice') }} | {{ __('general.Item') }}</title>

            <div class="invoice-container">
                @if ($showsitelogo == 'YES')
                <img class="logo-absolute" src="data:image/png;base64,{{ $logoData }}" alt="ServiceAuto">
                @else
                @endif
                @if ($showinvoicenote == 'YES')
                <div class="toptext"><!-- {{ __('general.Invoice') }} {{ __('general.Note') }}: --><p>{{ $invoice->note }}</p></div><hr>
                @else
                @endif
                <!-- <div class="top"><h2>INVOICE</h2></div> <div class="toptext">{{ $invoice->note }}</div><br><hr> -->
                <table class="details-table">
                    <thead>
                        <tr>
                            <th class="table_th_col1"><!-- Supplier Section -->
                                <!-- <div class="logo">Your Company Logo</div> -->
                                <h3 style="text-align: left;">{{ __('general.Bill_From') }}:</h3>
                                <div class="section">                            
                                    <p>{{ __('general.Name') }}: {{ $companies->name }}</p>
                                    <p>{{ __('general.Address') }}: {{ $companies->address }}</p>
                                    <p>{{ __('general.CUI_CIF') }}: {{ $companies->cuinr }}</p>
                                    <p>{{ __('general.NORC') }}: {{ $companies->norcnr }}</p>
                                    <p>{{ __('general.Bank') }} {{ __('general.Name') }}: {{ $companies->bank_name }}</p>
                                    <p>{{ __('general.IBAN') }}: {{ $companies->bank_account }}</p>
                                    <p>{{ __('general.Phone') }}: {{ $companies->phonenumber }}</p>
                                    <p>{{ __('general.Email') }}: {{ $companies->email }}</p>
                                </div>
                            </th>
                            <th class="table_th_col2"><!-- Header -->
                                <div class="header">
                                    <div class="invoice-details">
                                        <h2 class="top">{{ __('general.Invoice') }}</h2>
                                        <p><strong>{{ __('general.Number') }}: </strong> {{ $invoice->invoice_number }}</p>
                                        <p><strong>{{ __('general.Date') }}: </strong> {{ $invoice->invoicedate }}</p>
                                    </div>
                                </div>
                            </th>
                            <th class="table_th_col3"><!-- Customer Section -->
                                <!-- <div class="logo">Your Company Logo</div> -->
                                <h3 style="text-align: left;">{{ __('general.Bill_To') }}:</h3>
                                <div class="section">                            
                                    <p>{{ __('general.Name') }}: {{ $clients->name }}</p>
                                    <p>{{ __('general.Address') }}: {{ $clients->address }}</p>
                                    <p>{{ __('general.CUI_CIF') }}: {{ $clients->cuinr }}</p>
                                    <p>{{ __('general.NORC') }}: {{ $clients->norcnr }}</p>
                                    <p>{{ __('general.Bank') }} {{ __('general.Name') }}: {{ $clients->bank_name }}</p>
                                    <p>{{ __('general.IBAN') }}: {{ $clients->bank_account }}</p>
                                    <p>{{ __('general.Phone') }}: {{ $clients->phonenumber }}</p>
                                    <p>{{ __('general.Email') }}: {{ $clients->email }}</p>
                                </div>
                            </th>
                        </tr>
                    </thead>
                </table>
                
                <hr>

                <!-- Items Section -->
                <div class="section">
                    <h2>{{ __('general.Items') }} {{ __('general.Details') }}</h2>
                    <table class="details-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>{{ __('general.Name') }}</th>
                                <th>{{ __('general.Code') }}</th>
                                <th>{{ __('general.Tax') }}</th>
                                <th>{{ __('general.QTY') }}</th>
                                <th>{{ __('general.Price') }}</th>
                                <th>{{ __('general.Value') }}</th>
                                <th>{{ __('general.VAT') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>0</td>
                                <td>1</td>
                                <td>2</td>
                                <td>3</td>
                                <td>4</td>
                                <td>5</td>
                                <td>6 (4*5)</td>
                                <td>7</td>
                            </tr>
                            @if (count($items) > 0)
                            <?php $i = 0; ?>
                                @foreach ($items as $item)
                                    <?php $ii = ++$i; ?>
                                    <tr>
                                        <td>{{ $ii }}</td>
                                        <td>{!! $item->invoiceItemID['name'] ?? ''!!}</td>
                                        <td>{!! $item->invoiceItemID['code'] ?? ''!!}</td>
                                        <td>{{ $item->tax_id }}</td>
                                        <td>{{ $item->qty }}</td>
                                        <td>{{ $item->price }}</td>
                                        <td>{{ $item->totalnet }}</td>
                                        <td>{{ $item->totalvat }}</td>
                                    </tr>
                                @endforeach
                            @else
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- Summary Section -->
                <div class="summary">
                    @if($companies->currency_position == 'Before')
                        <p><strong>{{ __('general.Subtotal') }}: </strong> {{ $companies->default_currency }} {{ number_format($totalnet, 2) }}</p>
                        <p><strong>{{ __('general.VAT') }}: </strong> {{ $companies->default_currency }} {{ $totalvat }}</p>
                        <p class="total">{{ __('general.Total') }}: {{ $companies->default_currency }} {{ number_format($totalbrut, 2) }}</p>
                    @else
                        <p><strong>{{ __('general.Subtotal') }}: </strong>{{ number_format($totalnet, 2) }} {{ $companies->default_currency }} </p>
                        <p><strong>{{ __('general.VAT') }}: </strong>{{ $totalvat }} {{ $companies->default_currency }} </p>
                        <p class="total">Total: {{ number_format($totalbrut, 2) }} {{ $companies->default_currency }} </p>
                    @endif
                </div>
                <hr>
            </div>
            
            <div class="footer">
                <hr>
                @if ($showcompanyterm == 'YES')
                {{ __('general.Company') }} {{ __('general.Term') }}:<p>{{ $companies->term }}</p><hr>
                @else
                @endif
                @if ($showcompanynote == 'YES')
                {{ __('general.Company') }} {{ __('general.Note') }}:<p>{{ $companies->note }}</p><hr>
                @else
                @endif
            </div>

        @else
            <div class="shadow p-2 mt-2 bg-body-secondary text-center rounded">
            {{ __('general.Forbiden_access') }}
            </div>
        @endif

    </body>
    
</html>
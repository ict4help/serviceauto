<div id="invoice-setting" class="settings-panel">
    <div class="card">
        <div class="card-header">{{ __('general.Invoice') }} | {{ __('general.Setting') }}</div>
        <div class="card-body">
            <form method="POST" action="{{ route('setting.update', $setting->id) }}">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-sm-12 col-md-3 mb-4">
                        <label for="showSiteLogo" class="form-label">{{ __('general.Show_Site_Logo') }}</label>
                        <select class="form-select" name="show_site_logo" id="showSiteLogo" aria-label="showSiteLogo" required>
                            <option value="" selected>{{ __('general.Select') }}</option>
                            @php
                                $showsitelogo2 = ['YES', 'NO'];
                            @endphp
                            @foreach ($showsitelogo2 as $showsitelogo1)
                                <option value="{{ $showsitelogo1 }}" {{ $setting->show_site_logo === $showsitelogo1 ? 'selected' : '' }}>
                                    {{ __('general.' .$showsitelogo1) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-4">
                        <label class="form-label" for="showInvoiceNote">{{ __('general.Show_Invoice_Note') }}</label>
                        <select class="form-select" name="show_invoice_note" id="showInvoiceNote" aria-label="showInvoiceNote" required>
                            <option value="" selected>{{ __('general.Select') }}</option>
                            @php
                                $showinvoicenote2 = ['YES', 'NO'];
                            @endphp
                            @foreach ($showinvoicenote2 as $showinvoicenote1)
                                <option value="{{ $showinvoicenote1 }}" {{ $setting->show_invoice_note === $showinvoicenote1 ? 'selected' : '' }}>
                                    {{ __('general.' .$showinvoicenote1) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-4">
                        <label class="form-label" for="showCompanyTerm">{{ __('general.Show_Company_Term') }}</label>
                        <select class="form-select" name="show_company_term" id="showCompanyTerm" aria-label="showCompanyTerm" required>
                            <option value="" selected>{{ __('general.Select') }}</option>
                            @php
                                $showcompanyterm2 = ['YES', 'NO'];
                            @endphp
                            @foreach ($showcompanyterm2 as $showcompanyterm1)
                                <option value="{{ $showcompanyterm1 }}" {{ $setting->show_company_term === $showcompanyterm1 ? 'selected' : '' }}>
                                    {{ __('general.' .$showcompanyterm1) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>
                    <div class="col-sm-12 col-md-3 mb-4">
                        <label class="form-label" for="showCompanyNote">{{ __('general.Show_Company_Note') }}</label>
                        <select class="form-select" name="show_company_note" id="showCompanyNote" aria-label="showCompanyNote" required>
                            <option value="" selected>{{ __('general.Select') }}</option>
                            @php
                                $showcompanynote2 = ['YES', 'NO'];
                            @endphp
                            @foreach ($showcompanynote2 as $showcompanynote1)
                                <option value="{{ $showcompanynote1 }}" {{ $setting->show_company_note === $showcompanynote1 ? 'selected' : '' }}>
                                    {{ __('general.' .$showcompanynote1) }}
                                </option>
                            @endforeach            
                        </select>
                    </div>                                
                </div>
                <button type="submit" class="btn btn-outline-success">{{ __('general.Save') }}</button>
            </form>
        </div>
    </div>
</div>
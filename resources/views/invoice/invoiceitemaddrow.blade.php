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
        <tr id="row0">
            <td data-label="Remove">
                <button type="button" name="remove" id="0" class="btn btn-danger btn_remove">
                    <i class="bi bi-x-square"></i>
                </button>
            </td>

            <td data-label="{{ __('general.Item') }}">
                <select class="form-select item-select" name="item_id[]" required>
                    <option value="" disabled selected>{{ __('general.Select') }}</option>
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
                <input type="text" class="form-control subtotal" name="subtotal[]" readonly>
            </td>

            <td data-label="{{ __('general.VAT') }}">
                <input type="text" class="form-control subtotalvat" name="subtotalvat[]" readonly>
            </td>

            <td data-label="{{ __('general.Total') }}">
                <input type="text" class="form-control subtotalbrut" name="subtotalbrut[]" readonly>
            </td>
        </tr>
    </tbody>
</table>
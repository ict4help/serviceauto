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
            <th>
                <button type="button" name="remove" id="0" class="btn btn-danger btn_remove"><i class="bi bi-x-square"></i>
            </th>
            <th>
                <!-- <input type="text" name="item_id" id="itemId" class="form-control" aria-label="itemId"> -->
                <select class="form-select" name="item_id[]" id="itemId" aria-label="itemId" required>
                    <option value="" disabled selected>{{ __('general.Select') }}</option>
                    @foreach($items as $item) <option value="{{ $item->id }}">{{ $item->name }}</option>@endforeach
                </select>
            </th>
            <th>
                <input type="text" name="code[]" id="itemCode" class="form-control code" aria-label="itemCode" readonly>
            </th>
            <th>
                <input type="text" name="tax_id[]" id="taxId" class="form-control tax_id" aria-label="taxId" readonly>
            </th>
            <th>
                <input type="text" name="price[]" id="priceItem" class="form-control price" aria-label="priceItem" readonly>
            </th>
            <th>
                <input type="number" step="any" min="0" max="15" name="qty[]" id="qtyItem" class="form-control qty" aria-label="qtyItem" required>
            </th>
            <th>
                <input type="number" step="any" min="0" max="5" value="0" name="discount[]" id="discountItem" class="form-control discount" aria-label="discountItem" required>
            </th>
            <th>
                <input type="text" class="form-control subtotal" name="subtotal[]" disabled>
            </th>
            <th>
                <input type="text" class="form-control subtotalvat" name="subtotalvat[]" disabled>
            </th>
            <th>
                <input type="text" class="form-control subtotalbrut" name="subtotalbrut[]" disabled>
            </th>
        </tr>
    </tbody>
</table>
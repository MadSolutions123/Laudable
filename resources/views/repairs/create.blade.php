<x-app-navigation title="Send Items for Repair">

    <div class="container-fluid py-4">

        <div class="mb-4">
            <h3 class="fw-bold">Send Items for مرمت</h3>
            <p class="text-muted">
                Dispatch faulty goods to their original supplier for repair or replacement.
            </p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if($faultyItems->isEmpty())

            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">

                    <i class="bi bi-check-circle fs-1 text-success"></i>

                    <h5 class="mt-3">No Faulty Items Available</h5>

                    <p class="text-muted">
                        There are currently no outstanding faulty quantities available for repair dispatch.
                    </p>

                    <a href="{{ route('repairs.index') }}"
                       class="btn btn-outline-success">
                        Back to Repair Register
                    </a>

                </div>
            </div>

        @else

            <form method="POST" action="{{ route('repairs.store') }}">

                @csrf

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">Dispatch Information</h6>
                    </div>

                    <div class="card-body">

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Original Supplier <span class="text-danger">*</span>
                                </label>

                                <select name="vendor_id"
                                        id="vendor_id"
                                        class="form-select"
                                        required>

                                    <option value="">Select Original Supplier</option>

                                    @foreach($faultyItems->unique('vendor_id') as $vendor)
                                        <option value="{{ $vendor->vendor_id }}"
                                            {{ old('vendor_id') == $vendor->vendor_id ? 'selected' : '' }}>
                                            {{ $vendor->vendor_name }}
                                        </option>
                                    @endforeach

                                </select>

                                <small class="text-muted">
                                    Only suppliers associated with outstanding faulty items are shown.
                                </small>

                            </div>

                            <div class="col-md-6">

                                <label class="form-label fw-semibold">
                                    Dispatch Date <span class="text-danger">*</span>
                                </label>

                                <input type="date"
                                       name="dispatch_date"
                                       class="form-control"
                                       value="{{ old('dispatch_date', date('Y-m-d')) }}"
                                       required>

                            </div>

                            <div class="col-12">

                                <label class="form-label fw-semibold">
                                    General Remarks
                                </label>

                                <textarea name="remarks"
                                          class="form-control"
                                          rows="2"
                                          placeholder="Enter dispatch notes, if any">{{ old('remarks') }}</textarea>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">

                        <h6 class="fw-bold mb-0">Faulty Items</h6>

                        <button type="button"
                                class="btn btn-outline-success btn-sm"
                                id="addItem">
                            <i class="bi bi-plus-circle me-1"></i>
                            Add Item
                        </button>

                    </div>

                    <div class="card-body">

                        <div class="alert alert-info small">
                            Select the original supplier first. Only faulty items belonging to that supplier can be dispatched.
                        </div>

                        <div class="table-responsive">

                            <table class="table table-bordered align-middle">

                                <thead class="table-light">
                                    <tr>
                                        <th style="min-width:260px;">Faulty Item / GRN</th>
                                        <th>Available Qty</th>
                                        <th style="min-width:150px;">Quantity to Send</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>

                                <tbody id="itemRows">

                                    <tr class="item-row">

                                        <td>
                                            <select name="items[0][goods_receipt_item_id]"
                                                    class="form-select item-select"
                                                    required>

                                                <option value="">Select Faulty Item</option>

                                                @foreach($faultyItems as $item)
                                                    <option
                                                        value="{{ $item->goods_receipt_item_id }}"
                                                        data-vendor="{{ $item->vendor_id }}"
                                                        data-available="{{ $item->available_qty }}"
                                                        data-grn="{{ $item->grn_no }}"
                                                        data-code="{{ $item->item_code }}"
                                                        data-unit="{{ $item->unit }}">

                                                        {{ $item->item_code }} -
                                                        {{ $item->item_description }}
                                                        ({{ $item->grn_no }})

                                                    </option>
                                                @endforeach

                                            </select>
                                        </td>

                                        <td class="available-qty text-center fw-bold">
                                            -
                                        </td>

                                        <td>
                                            <input type="number"
                                                   name="items[0][sent_qty]"
                                                   class="form-control sent-qty"
                                                   min="1"
                                                   value="1"
                                                   required
                                                   disabled>
                                        </td>

                                        <td class="text-center">
                                            <button type="button"
                                                    class="btn btn-outline-danger btn-sm remove-row"
                                                    disabled>
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <a href="{{ route('repairs.index') }}"
                               class="btn btn-light border">
                                Cancel
                            </a>

                            <button type="submit"
                                    class="btn btn-success">
                                <i class="bi bi-send me-2"></i>
                                Create Repair Dispatch
                            </button>

                        </div>

                    </div>

                </div>

            </form>

        @endif

    </div>


    @if(!$faultyItems->isEmpty())

        <script>
        document.addEventListener('DOMContentLoaded', function () {

            const vendorSelect = document.getElementById('vendor_id');
            const itemRows = document.getElementById('itemRows');
            const addButton = document.getElementById('addItem');

            let rowIndex = 1;

            function updateRow(row) {

                const select = row.querySelector('.item-select');
                const quantity = row.querySelector('.sent-qty');
                const availableCell = row.querySelector('.available-qty');

                const vendorId = vendorSelect.value;

                Array.from(select.options).forEach(option => {

                    if (!option.value) {
                        option.hidden = false;
                        return;
                    }

                    option.hidden =
                        !vendorId ||
                        option.dataset.vendor !== vendorId;

                });

                const selected = select.options[select.selectedIndex];

                if (!selected || !selected.value || selected.hidden) {

                    select.value = '';
                    quantity.value = 1;
                    quantity.disabled = true;
                    quantity.removeAttribute('max');
                    availableCell.textContent = '-';

                    return;
                }

                const available = Number(selected.dataset.available);

                availableCell.textContent =
                    available + ' ' + selected.dataset.unit;

                quantity.disabled = false;
                quantity.max = available;

                if (Number(quantity.value) > available) {
                    quantity.value = available;
                }

                if (Number(quantity.value) < 1) {
                    quantity.value = 1;
                }

            }

            function refreshRows() {

                document.querySelectorAll('.item-row').forEach(updateRow);

            }

            vendorSelect.addEventListener('change', refreshRows);

            itemRows.addEventListener('change', function(event) {

                if (event.target.classList.contains('item-select')) {

                    updateRow(event.target.closest('.item-row'));

                }

            });

            itemRows.addEventListener('input', function(event) {

                if (event.target.classList.contains('sent-qty')) {

                    const max = Number(event.target.max);

                    if (Number(event.target.value) > max) {
                        event.target.value = max;
                    }

                }

            });

            addButton.addEventListener('click', function() {

                const firstRow = itemRows.querySelector('.item-row');
                const newRow = firstRow.cloneNode(true);

                newRow.querySelector('.item-select').name =
                    `items[${rowIndex}][goods_receipt_item_id]`;

                newRow.querySelector('.item-select').value = '';

                newRow.querySelector('.sent-qty').name =
                    `items[${rowIndex}][sent_qty]`;

                newRow.querySelector('.sent-qty').value = 1;
                newRow.querySelector('.sent-qty').disabled = true;
                newRow.querySelector('.sent-qty').removeAttribute('max');

                newRow.querySelector('.available-qty').textContent = '-';

                newRow.querySelector('.remove-row').disabled = false;

                itemRows.appendChild(newRow);

                updateRow(newRow);

                rowIndex++;

            });

            itemRows.addEventListener('click', function(event) {

                const button = event.target.closest('.remove-row');

                if (!button || button.disabled) return;

                button.closest('.item-row').remove();

            });

            refreshRows();

        });
        </script>

    @endif

</x-app-navigation>

<x-app-navigation title="Receive from Supplier">

    <div class="container-fluid py-4">

        <div class="mb-4">
            <h3 class="fw-bold">
                <i class="bi bi-box-arrow-in-down me-2"></i>
                Receive from Supplier
            </h3>

            <p class="text-muted">
                Record repaired, replacement and rejected items returned by the supplier.
            </p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Repair Information --}}

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-white py-3">
                <h6 class="fw-bold mb-0">Repair Information</h6>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-3">
                        <small class="text-muted">Repair Number</small>
                        <h6 class="fw-bold text-success">
                            {{ $repairItem->repair_no }}
                        </h6>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">Item Code</small>
                        <h6 class="fw-bold">
                            {{ $repairItem->item_code }}
                        </h6>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">Item Description</small>
                        <h6>
                            {{ $repairItem->item_description }}
                        </h6>
                    </div>

                    <div class="col-md-3">
                        <small class="text-muted">Unit</small>
                        <h6>{{ $repairItem->unit }}</h6>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Quantity Originally Sent</small>
                        <h5 class="fw-bold">
                            {{ $repairItem->sent_qty }}
                        </h5>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Outstanding Quantity</small>
                        <h5 class="fw-bold text-warning">
                            {{ $remainingQty }}
                        </h5>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Repair Status</small>
                        <h6>
                            <span class="badge bg-warning text-dark">
                                Awaiting Supplier Return
                            </span>
                        </h6>
                    </div>

                </div>

            </div>

        </div>


        {{-- Return Form --}}

        <form method="POST"
              action="{{ route('repairs.return.store', $repairItem->id) }}"
              id="returnForm">

            @csrf

            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">
                        Supplier Return Details
                    </h6>
                </div>

                <div class="card-body">

                    <div class="row g-3 mb-4">

                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Return Date <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="return_date"
                                   class="form-control"
                                   value="{{ old('return_date', date('Y-m-d')) }}"
                                   required>

                        </div>

                    </div>


                    <div class="alert alert-info">

                        <i class="bi bi-info-circle me-2"></i>

                        Enter the quantities returned by the supplier.
                        You can record partial returns multiple times.

                    </div>


                    <div class="row g-3">

                        {{-- Repaired Quantity --}}

                        <div class="col-md-4">

                            <div class="card h-100 border-success">

                                <div class="card-body">

                                    <label class="form-label fw-semibold text-success">
                                        <i class="bi bi-wrench-adjustable-circle me-1"></i>
                                        Repaired Quantity
                                    </label>

                                    <input type="number"
                                           name="repaired_qty"
                                           id="repaired_qty"
                                           class="form-control form-control-lg"
                                           min="0"
                                           max="{{ $remainingQty }}"
                                           value="{{ old('repaired_qty', 0) }}"
                                           required>

                                    <small class="text-muted">
                                        Original items repaired by supplier.
                                    </small>

                                </div>

                            </div>

                        </div>


                        {{-- Replacement Quantity --}}

                        <div class="col-md-4">

                            <div class="card h-100 border-primary">

                                <div class="card-body">

                                    <label class="form-label fw-semibold text-primary">
                                        <i class="bi bi-arrow-repeat me-1"></i>
                                        Replacement Quantity
                                    </label>

                                    <input type="number"
                                           name="replaced_qty"
                                           id="replaced_qty"
                                           class="form-control form-control-lg"
                                           min="0"
                                           max="{{ $remainingQty }}"
                                           value="{{ old('replaced_qty', 0) }}"
                                           required>

                                    <small class="text-muted">
                                        New items supplied as replacements.
                                    </small>

                                </div>

                            </div>

                        </div>


                        {{-- Rejected Quantity --}}

                        <div class="col-md-4">

                            <div class="card h-100 border-danger">

                                <div class="card-body">

                                    <label class="form-label fw-semibold text-danger">
                                        <i class="bi bi-x-circle me-1"></i>
                                        Rejected Quantity
                                    </label>

                                    <input type="number"
                                           name="rejected_qty"
                                           id="rejected_qty"
                                           class="form-control form-control-lg"
                                           min="0"
                                           max="{{ $remainingQty }}"
                                           value="{{ old('rejected_qty', 0) }}"
                                           required>

                                    <small class="text-muted">
                                        Items returned but not accepted.
                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Quantity Summary --}}

                    <div class="card bg-light border-0 mt-4">

                        <div class="card-body">

                            <div class="row text-center g-3">

                                <div class="col-md-4">
                                    <small class="text-muted">
                                        Total Being Processed
                                    </small>

                                    <h4 class="fw-bold" id="totalReturned">
                                        0
                                    </h4>
                                </div>

                                <div class="col-md-4">
                                    <small class="text-muted">
                                        Accepted into Inventory
                                    </small>

                                    <h4 class="fw-bold text-success"
                                        id="acceptedQty">
                                        0
                                    </h4>
                                </div>

                                <div class="col-md-4">
                                    <small class="text-muted">
                                        Remaining After This Return
                                    </small>

                                    <h4 class="fw-bold text-warning"
                                        id="pendingQty">
                                        {{ $remainingQty }}
                                    </h4>
                                </div>

                            </div>

                            <div class="alert alert-warning mt-3 mb-0"
                                 id="quantityWarning"
                                 style="display:none;">

                                Total returned quantity cannot exceed
                                the outstanding quantity of
                                {{ $remainingQty }}.

                            </div>

                        </div>

                    </div>


                    {{-- Remarks --}}

                    <div class="mt-4">

                        <label class="form-label fw-semibold">
                            Return Remarks
                        </label>

                        <textarea name="remarks"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Enter supplier return notes, quality observations or remarks...">{{ old('remarks') }}</textarea>

                    </div>


                    {{-- Buttons --}}

                    <div class="d-flex justify-content-end gap-2 mt-4">

                        <a href="{{ route('repairs.show', $repairItem->repair_id) }}"
                           class="btn btn-light border">
                            Cancel
                        </a>

                        <button type="submit"
                                class="btn btn-success"
                                id="submitReturn">

                            <i class="bi bi-check-circle me-2"></i>
                            Save Supplier Return

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>


    <script>
    document.addEventListener('DOMContentLoaded', function () {

        const repaired = document.getElementById('repaired_qty');
        const replaced = document.getElementById('replaced_qty');
        const rejected = document.getElementById('rejected_qty');

        const totalDisplay = document.getElementById('totalReturned');
        const acceptedDisplay = document.getElementById('acceptedQty');
        const pendingDisplay = document.getElementById('pendingQty');

        const warning = document.getElementById('quantityWarning');
        const submitButton = document.getElementById('submitReturn');

        const maximum = {{ (int) $remainingQty }};

        function updateSummary() {

            const repairedQty = Math.max(0, Number(repaired.value) || 0);
            const replacedQty = Math.max(0, Number(replaced.value) || 0);
            const rejectedQty = Math.max(0, Number(rejected.value) || 0);

            const total = repairedQty + replacedQty + rejectedQty;
            const accepted = repairedQty + replacedQty;

            const pending = maximum - total;

            totalDisplay.textContent = total;
            acceptedDisplay.textContent = accepted;
            pendingDisplay.textContent = pending;

            const invalid = total > maximum;

            warning.style.display = invalid ? 'block' : 'none';

            submitButton.disabled = invalid || total < 1;

            pendingDisplay.classList.toggle('text-danger', pending < 0);
            pendingDisplay.classList.toggle('text-warning', pending >= 0);

        }

        [repaired, replaced, rejected].forEach(function(input) {
            input.addEventListener('input', updateSummary);
        });

        updateSummary();

    });
    </script>

</x-app-navigation>

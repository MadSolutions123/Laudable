<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Item | Laudable International</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<x-app-navigation>
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">Add Item</h2>
                    <p class="text-muted mb-0">
                        Add a product to the Item Master.
                    </p>
                </div>

                <a href="{{ route('items.index') }}"
                   class="btn btn-outline-secondary">
                    Back to Items
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>Please correct the following:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <form action="{{ route('items.store') }}" method="POST">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">
                                Category *
                            </label>

                            <input
                                type="text"
                                name="category"
                                value="{{ old('category') }}"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Item Code *
                            </label>

                            <input
                                type="text"
                                name="item_code"
                                value="{{ old('item_code') }}"
                                class="form-control"
                                required
                            >

                            <div class="form-text">
                                Item codes must be unique.
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Description *
                            </label>

                            <input
                                type="text"
                                name="description"
                                value="{{ old('description') }}"
                                class="form-control"
                                required
                            >
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                Unit *
                            </label>

                            <select
                                name="unit"
                                class="form-select"
                                required
                            >
                                <option value="PCS"
                                    {{ old('unit', 'PCS') === 'PCS' ? 'selected' : '' }}>
                                    PCS
                                </option>

                                <option value="SET"
                                    {{ old('unit') === 'SET' ? 'selected' : '' }}>
                                    SET
                                </option>

                                <option value="BOX"
                                    {{ old('unit') === 'BOX' ? 'selected' : '' }}>
                                    BOX
                                </option>
                            </select>
                        </div>

                        <button
                            type="submit"
                            class="btn btn-dark px-4"
                        >
                            Save Item
                        </button>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

</x-app-navigation>
</body>
</html>

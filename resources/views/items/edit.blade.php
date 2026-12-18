<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Item | Laudable International</title>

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
                    <h2 class="mb-1">Edit Item</h2>
                    <p class="text-muted mb-0">
                        Update Item Master information.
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

                    <form
                        action="{{ route('items.update', $item) }}"
                        method="POST"
                    >

                        @csrf
                        @method('PUT')


                        <div class="mb-3">

                            <label class="form-label">
                                Category *
                            </label>

                            <input
                                type="text"
                                name="category"
                                value="{{ old('category', $item->category) }}"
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
                                value="{{ old('item_code', $item->item_code) }}"
                                class="form-control"
                                required
                            >

                        </div>


                        <div class="mb-3">

                            <label class="form-label">
                                Description *
                            </label>

                            <input
                                type="text"
                                name="description"
                                value="{{ old('description', $item->description) }}"
                                class="form-control"
                                required
                            >

                        </div>


                        <div class="mb-3">

                            <label class="form-label">
                                Unit *
                            </label>

                            <select
                                name="unit"
                                class="form-select"
                                required
                            >

                                @foreach(['PCS', 'SET', 'BOX'] as $unit)

                                    <option
                                        value="{{ $unit }}"
                                        {{ old('unit', $item->unit) === $unit ? 'selected' : '' }}
                                    >
                                        {{ $unit }}
                                    </option>

                                @endforeach

                            </select>

                        </div>


                        <div class="form-check mb-4">

                            <input
                                type="checkbox"
                                name="active"
                                value="1"
                                class="form-check-input"
                                id="active"
                                {{ old('active', $item->active) ? 'checked' : '' }}
                            >

                            <label
                                class="form-check-label"
                                for="active"
                            >
                                Active Item
                            </label>

                        </div>


                        <button
                            type="submit"
                            class="btn btn-dark px-4"
                        >
                            Update Item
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

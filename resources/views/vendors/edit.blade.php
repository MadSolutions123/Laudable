<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Vendor | Laudable International</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">

<x-app-navigation>
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <div>
                    <h2 class="mb-1">Edit Vendor</h2>
                    <p class="text-muted mb-0">
                        Update supplier information.
                    </p>
                </div>

                <a href="{{ route('vendors.index') }}"
                   class="btn btn-outline-secondary">
                    Back to Vendors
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
                        action="{{ route('vendors.update', $vendor) }}"
                        method="POST"
                    >

                        @csrf
                        @method('PUT')

                        <div class="mb-3">

                            <label class="form-label">
                                Vendor Name *
                            </label>

                            <input
                                type="text"
                                name="name"
                                class="form-control"
                                value="{{ old('name', $vendor->name) }}"
                                required
                            >

                        </div>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Phone
                                </label>

                                <input
                                    type="text"
                                    name="phone"
                                    class="form-control"
                                    value="{{ old('phone', $vendor->phone) }}"
                                >

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Factory Name
                                </label>

                                <input
                                    type="text"
                                    name="factory_name"
                                    class="form-control"
                                    value="{{ old('factory_name', $vendor->factory_name) }}"
                                >

                            </div>

                        </div>

                        <div class="mb-4">

                            <label class="form-label">
                                Address
                            </label>

                            <textarea
                                name="address"
                                class="form-control"
                                rows="3"
                            >{{ old('address', $vendor->address) }}</textarea>

                        </div>

                        <button
                            type="submit"
                            class="btn btn-dark px-4">
                            Update Vendor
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

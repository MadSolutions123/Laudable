<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Vendors | Laudable International</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">
<x-app-navigation title="Vendors Management">
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="mb-1">Vendors</h2>
            <p class="text-muted mb-0">
                Manage Laudable International suppliers.
            </p>
        </div>

        <a href="{{ route('vendors.create') }}"
           class="btn btn-dark">
            + Add Vendor
        </a>

    </div>


    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Vendor Name</th>
                            <th>Phone</th>
                            <th>Factory Name</th>
                            <th>Address</th>
                            <th width="160">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    @forelse($vendors as $vendor)

                        <tr>

                            <td>{{ $vendor->id }}</td>

                            <td>
                                <strong>{{ $vendor->name }}</strong>
                            </td>

                            <td>{{ $vendor->phone ?: '-' }}</td>

                            <td>{{ $vendor->factory_name ?: '-' }}</td>

                            <td>{{ $vendor->address ?: '-' }}</td>

                            <td>

                                <a href="{{ route('vendors.edit', $vendor) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('vendors.destroy', $vendor) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Delete this vendor?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6"
                                class="text-center text-muted py-4">

                                No vendors added yet.

                            </td>
                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>
</x-app-navigation>
</body>
</html>

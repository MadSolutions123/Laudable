<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Items | Laudable International</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
</head>

<body class="bg-light">
<x-app-navigation>
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="mb-1">Items Master</h2>
            <p class="text-muted mb-0">
                Manage Laudable International products and item codes.
            </p>
        </div>

        <a href="{{ route('items.create') }}"
           class="btn btn-dark">
            + Add Item
        </a>

    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('items.index') }}">

                <div class="row g-2">

                    <div class="col-md-10">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Search category, item code or description..."
                        >

                    </div>

                    <div class="col-md-2 d-grid">

                        <button class="btn btn-outline-dark">
                            Search
                        </button>

                    </div>

                </div>

            </form>

        </div>
    </div>


    <div class="card border-0 shadow-sm">

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>
                            <th>Category</th>
                            <th>Item Code</th>
                            <th>Description</th>
                            <th>Unit</th>
                            <th>Status</th>
                            <th width="160">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                    @forelse($items as $item)

                        <tr>

                            <td>{{ $item->category }}</td>

                            <td>
                                <strong>
                                    {{ $item->item_code }}
                                </strong>
                            </td>

                            <td>
                                {{ $item->description }}
                            </td>

                            <td>
                                {{ $item->unit }}
                            </td>

                            <td>

                                @if($item->active)

                                    <span class="badge text-bg-success">
                                        Active
                                    </span>

                                @else

                                    <span class="badge text-bg-secondary">
                                        Inactive
                                    </span>

                                @endif

                            </td>

                            <td>

                                <a
                                    href="{{ route('items.edit', $item) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('items.destroy', $item) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Delete this item?')"
                                >

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                    >
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="6"
                                class="text-center text-muted py-4"
                            >
                                No items found.
                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $items->links('pagination::bootstrap-5') }}
            </div>

        </div>

    </div>

</div>

</x-app-navigation>
</body>
</html>

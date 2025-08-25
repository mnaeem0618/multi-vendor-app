<x-app-layout>
    <div class="container mt-4">
        <h1 class="mb-4">All Vendor Products</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Vendor</th>
                            <th>Code</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Price</th>
                            <th width="220">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($products as $p)
                        <tr>
                            <td>{{ $p->vendor->name }}</td>
                            <td>{{ $p->product_code }}</td>
                            <td>{{ $p->title }}</td>
                            <td>
                                <span class="badge 
                                    @if($p->status === 'approved') bg-success 
                                    @elseif($p->status === 'pending') bg-warning text-dark 
                                    @else bg-danger @endif">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>
                            <td>${{ number_format($p->price, 2) }}</td>
                            <td>
                                @if($p->status === 'pending')
                                    <form action="{{ route('admin.products.approve', $p) }}" method="POST" class="d-inline">
                                        @csrf @method('PUT')
                                        <button class="btn btn-sm btn-success">Approve</button>
                                    </form>
                                    <form action="{{ route('admin.products.reject', $p) }}" method="POST" class="d-inline">
                                        @csrf @method('PUT')
                                        <button class="btn btn-sm btn-danger">Reject</button>
                                    </form>
                                @endif

                                <form action="{{ route('admin.products.destroy', $p) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">No products found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-3">
            {{ $products->links() }}
        </div>
    </div>
</x-app-layout>

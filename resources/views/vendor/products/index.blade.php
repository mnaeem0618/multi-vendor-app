<x-app-layout>
    
    <div class="container mt-4">
        <h1 class="mb-4">My Products</h1>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Add Product -->
        <form method="POST" action="{{ route('vendor.products.store') }}" class="mb-4" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Detail</label>
                <textarea name="detail" class="form-control"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Price</label>
                <input name="price" type="number" step="0.01" class="form-control" required>
            </div>
            <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                            <div class="mt-2">
                                <img id="imagePreview" src="" alt="Preview" class="img-thumbnail d-none" width="150">
                            </div>
                        </div>
            <button class="btn btn-primary">Add Product</button>
        </form>

        <!-- Products Table -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Code</th>
                    <th>Title</th>
                    <th>Status</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($products as $p)
                <tr>
                    <td width="10"><img src="{{ asset('storage/'.$p->image) }}" alt=""></td>
                    <td>{{ $p->product_code }}</td>
                    <td>{{ $p->title }}</td>
                    <td>{{ ucfirst($p->status) }}</td>
                    <td>${{ $p->price }}</td>
                    <td>
                        <a href="{{ route('vendor.products.edit', $p) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('vendor.products.destroy', $p) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $products->links() }}

        <div class="mb-5">
            <br><br>
        </div>
    </div>
     <script>
        function previewImage(event) {
            const [file] = event.target.files;
            if (file) {
                const preview = document.getElementById('imagePreview');
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('d-none');
            }
        }
    </script>
</x-app-layout>

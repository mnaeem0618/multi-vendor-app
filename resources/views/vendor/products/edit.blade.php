<x-app-layout>
    <div class="container mt-4">
        <h1>Edit Product</h1>

        <form method="POST" action="{{ route('vendor.products.update', $product) }}" enctype="multipart/form-data">
            @csrf @method('PUT')

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input name="title" value="{{ $product->title }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Detail</label>
                <textarea name="detail" class="form-control">{{ $product->detail }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Price</label>
                <input name="price" type="number" step="0.01" value="{{ $product->price }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Current Image</label><br>
                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" 
                         alt="Product Image" width="120" class="rounded mb-2">
                @else
                    <p class="text-muted">No image uploaded</p>
                @endif
            </div>

            <div class="mb-3">
                <label class="form-label">Upload New Image</label>
                <input type="file" name="image" class="form-control" accept="image/*" onchange="previewImage(event)">
                <div class="mt-2">
                    <img id="imagePreview" src="" class="img-thumbnail d-none" width="150">
                </div>
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('vendor.products.index') }}" class="btn btn-secondary">Back</a>
        </form>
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

<table class="table table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Stock</th>
            <th>Min</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $product)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $product->product_name }}</td>

            <td>{{ $product->category }}</td>

            <td>{{ $product->stock }} units</td>

            <td>{{ $product->minimum_stock }}</td>

            <td>₱{{ number_format($product->price,2) }}</td>

            <td>
                @if($product->stock <= $product->minimum_stock)
                    <span class="badge bg-danger">
                        Critical Low Stock
                    </span>
                @else
                    <span class="badge bg-success">
                        Optimal Stock
                    </span>
                @endif
            </td>

            <td>
                <a href="{{ route('products.edit',$product->id) }}" 
                   class="btn btn-warning btn-sm">
                    ✏ Edit
                </a>

                <a href="#" class="btn btn-secondary btn-sm">
                    📦 Adjust Stock
                </a>

                <a href="{{ route('products.logs',$product->id) }}" 
                   class="btn btn-info btn-sm">
                    📋 Logs
                </a>

                <form action="{{ route('products.destroy',$product->id) }}" 
                      method="POST" 
                      style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                        🗑 Delete
                    </button>

                </form>
            </td>

        </tr>
        @endforeach
    </tbody>
</table>
        
<div class="mt-3">
    {{ $products->links() }}
</div>

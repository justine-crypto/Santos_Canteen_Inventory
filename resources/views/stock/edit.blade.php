<!DOCTYPE html>
<html>
<head>
    <title>Edit Stock</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="card p-4 mx-auto" style="max-width: 500px;">
        <h3>Edit Stock Entry</h3>
        <form action="{{ url('/stock/'.$entry->id) }}" method="POST">
            @csrf
            @method('PUT') <div class="mb-3">
                <label>Product Name</label>
                <input type="text" name="product_name" value="{{ $entry->product_name }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Supplier</label>
                <input type="text" name="supplier" value="{{ $entry->supplier }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Quantity</label>
                <input type="number" name="quantity" value="{{ $entry->quantity }}" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success">Update Changes</button>
            <a href="{{ url('/stock') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
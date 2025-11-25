<!doctype html>
<html lang="en">
<head>
    <title>Products Details</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>
<main>
<div class="container">
    <h1 class="text-success">Products Details</h1>
    <a href="{{ route('products.index') }}" class="btn btn-primary">Regresar</a>
    <br>
    <div class="card mt-3">
        <div class="card-header">
            Product ID: {{ $product->id }}
        </div>
        <div class="card-body">
            <h5 class="card-title">Name: {{ $product->name }}</h5>
            <p class="card-text">Price: ${{ $product->price }}</p>
            <p class="card-text">Description: {{ $product->description }}</p>
            
            <!-- AGREGAR ESTA LÍNEA PARA MOSTRAR LA CATEGORÍA -->
            <p class="card-text">Category: {{ $product->category->name ?? 'No category' }}</p>
            
            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
            </form>
        </div>
    </div>
</div>
</main>
</body>
</html>
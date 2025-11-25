<!DOCTYPE html>
<html lang="es">
<head>
    <title>Detalles de Categoría</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container">
        <h1 class="text-info">Detalles de Categoría</h1>
        <a href="{{ route('categories.index') }}" class="btn btn-primary mb-3">Volver a Categorías</a>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Categoría ID: {{ $category->id }}</h5>
            </div>
            <div class="card-body">
                <p><strong>Nombre:</strong> {{ $category->name }}</p>
                <p><strong>Descripción:</strong> {{ $category->description ?? 'Sin descripción' }}</p>
                <p><strong>Creado:</strong> {{ $category->created_at->format('d/m/Y H:i') }}</p>
                <p><strong>Actualizado:</strong> {{ $category->updated_at->format('d/m/Y H:i') }}</p>
                
                <!-- Mostrar productos de esta categoría -->
                <h6 class="mt-4">Productos en esta categoría:</h6>
                @if($category->products->count() > 0)
                    <ul>
                        @foreach($category->products as $product)
                            <li>{{ $product->name }} - ${{ $product->price }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-muted">No hay productos en esta categoría.</p>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning">Editar</a>
                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
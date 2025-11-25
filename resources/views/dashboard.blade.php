<!DOCTYPE html>
<html lang="es">
<head>
    <title>Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container-fluid">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <div class="navbar-nav ms-auto">
                    <a class="nav-link" href="{{ route('products.index') }}">Productos</a>
                    <a class="nav-link" href="{{ route('categories.index') }}">Categorías</a>
                </div>
            </div>
        </nav>

        <div class="container mt-4">
            <h1 class="text-center mb-4">Dashboard del Sistema</h1>
            
            <!-- Tarjetas de Estadísticas -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card text-white bg-primary">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $productsCount }}</h4>
                                    <p>Total Productos</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-box fa-2x"></i>
                                </div>
                            </div>
                            <a href="{{ route('products.index') }}" class="text-white">Ver todos →</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card text-white bg-success">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $categoriesCount }}</h4>
                                    <p>Total Categorías</p>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-tags fa-2x"></i>
                                </div>
                            </div>
                            <a href="{{ route('categories.index') }}" class="text-white">Ver todas →</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Acciones Rápidas - BOTONES MÁS PEQUEÑOS -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header bg-dark text-white">
                            <h5 class="mb-0">Acciones Rápidas</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 mb-2">
                                    <a href="{{ route('products.create') }}" class="btn btn-primary w-100 btn-sm py-2">
                                        <i class="fas fa-plus"></i> Nuevo Producto
                                    </a>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <a href="{{ route('categories.create') }}" class="btn btn-success w-100 btn-sm py-2">
                                        <i class="fas fa-tag"></i> Nueva Categoría
                                    </a>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <a href="{{ route('products.index') }}" class="btn btn-warning w-100 btn-sm py-2">
                                        <i class="fas fa-list"></i> Ver Productos
                                    </a>
                                </div>
                                <div class="col-md-3 mb-2">
                                    <a href="{{ route('categories.index') }}" class="btn btn-info w-100 btn-sm py-2">
                                        <i class="fas fa-tags"></i> Ver Categorías
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
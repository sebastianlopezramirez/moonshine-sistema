<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpleadosController; # siempre debo declarar el controlador que voy a usar
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;


Route::get('/', function () {
    return view('welcome');
});

Route::resource('products', ProductController::class); # ruta para productos
Route::resource('categories', CategoryController::class); # ruta para las categories

// Ruta para el dashboard
Route::get('/dashboard', function () {
    $productsCount = \App\Models\Product::count();
    $categoriesCount = \App\Models\Category::count();
    $recentProducts = \App\Models\Product::latest()->take(5)->get();
    $recentCategories = \App\Models\Category::latest()->take(5)->get();
    
    return view('dashboard', compact('productsCount', 'categoriesCount', 'recentProducts', 'recentCategories'));
})->name('dashboard');

// Ruta principal redirige al dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
});


//#Route::get('/empleados', function () {
#    return view('empleados.index');
#});
# para ver el index (vista) empleados php individual mente aceder a dichos METODOS individualmente
#http://127.0.0.1:8000/empleados - aqui mostrara individualmente lo que hay en eempleados.php
#a traves de routes/web.php.

#Route::get('/empleados/create', function () {
#    return view('empleados.create');
#});
#http://127.0.0.1:8000/empleados/create - aqui mostrara individualmente lo que hay en empleados.create.php
#a traves de routes/web.php.

#----------------------------------------------
# // crar uno a uno

#Route::get('/empleados', [EmpleadosController::class, 'index']);
#Route::get('/empleados/create', [EmpleadosController::class, 'create']);//

# para ver todos las vistas que yo vaya a crear puedo usar una funcion para
# no realizarlo uno a uno sino que me cree todo de una//


Route::resource('empleados', EmpleadosController::class);

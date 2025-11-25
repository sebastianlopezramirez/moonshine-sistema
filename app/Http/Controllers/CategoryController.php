<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Mostrar una lista de todas las categorías.
     */
    public function index()
    {
        $categories = Category::all(); // Obtener TODAS las categorías
        return view('categories.index', compact('categories')); // Pasar a la vista
    }

    /**
     * Mostrar el formulario para CREAR una nueva categoría.
     */
    public function create()
    {
        return view('categories.create'); // Mostrar formulario de creación
    }

    /**
     * GUARDAR una nueva categoría en la base de datos.
     */
    public function store(Request $request)
    {
        // Validar que el campo 'name' esté presente
        $request->validate([
            'name' => 'required', // El nombre es obligatorio
        ]);

        // Crear la categoría con todos los datos del formulario
        Category::create($request->all());

        // Redirigir a la lista de categorías con mensaje de éxito
        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Mostrar los DETALLES de una categoría específica.
     */
    public function show(string $id)
    {
        $category = Category::find($id); // Buscar categoría por ID
        return view('categories.show', compact('category')); // Pasar a la vista
    }

    /**
     * Mostrar el formulario para EDITAR una categoría.
     */
    public function edit(string $id)
    {
        $category = Category::find($id); // Buscar categoría por ID
        return view('categories.edit', compact('category')); // Pasar a la vista
    }

    /**
     * ACTUALIZAR una categoría en la base de datos.
     */
    public function update(Request $request, string $id)
    {
        // Validar que el campo 'name' esté presente
        $request->validate([
            'name' => 'required', // El nombre es obligatorio
        ]);

        // Buscar y actualizar la categoría
        Category::find($id)->update($request->all());

        // Redirigir a la lista con mensaje de éxito
        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * ELIMINAR una categoría de la base de datos.
     */
    public function destroy(string $id)
    {
        Category::find($id)->delete(); // Buscar y eliminar categoría
        return redirect()->route('categories.index')
            ->with('success', 'Category deleted successfully.');
    }
}
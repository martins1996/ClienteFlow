<?php

namespace App\Services;

use App\Models\Categoria;

class CategoriaServices
{
    public function getAllCategorias()
    {
        return Categoria::all();
    }

    public function getCategoriaById($id)
    {
        return Categoria::findOrFail($id);
    }

    public function storeCategoria($data)
    {
        return Categoria::create($data);
    }

    public function updateCategoria($id, $data)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->update($data);
        return $categoria;
    }

    public function deleteCategoria($id)
    {
        $categoria = Categoria::findOrFail($id);
        $categoria->delete();
        return true;
    }
}

<?php

namespace App\Services;

use App\Models\Produto;

class ProdutoService
{
    public function getAllProdutos()
    {
        return Produto::all();
    }

    public function storeProduto($data)
    {
        return Produto::create($data);
    }

    public function getProdutoById($id)
    {
        return Produto::findOrFail($id);
    }

    public function updateProduto($id, $data)
    {
        $produto = Produto::findOrFail($id);
        $produto->update($data);
        return $produto;
    }

    public function deleteProduto($id)
    {
        $produto = Produto::findOrFail($id);
        $produto->delete();
        return true;
    }
}

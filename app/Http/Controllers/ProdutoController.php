<?php

namespace App\Services;

use App\Models\ProdutoLiviero;

class ProdutoService
{
    public function getAllProdutos()
    {
        return ProdutoLiviero::all();
    }

    public function storeProduto($data)
    {
        return ProdutoLiviero::create($data);
    }

    public function getProdutoById($id)
    {
        return ProdutoLiviero::findOrFail($id);
    }

    public function updateProduto($id, $data)
    {
        $produto = ProdutoLiviero::findOrFail($id);
        $produto->update($data);
        return $produto;
    }

    public function deleteProduto($id)
    {
        $produto = ProdutoLiviero::findOrFail($id);
        $produto->delete();
        return true;
    }
}

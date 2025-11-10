<?php

namespace App\Services;

use App\Models\Produto;

class ProdutoService
{
    public function storeProduto($data)
    {
        return Produto::create($data);
    }
}
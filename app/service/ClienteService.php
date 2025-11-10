<?php
namespace App\Services;

use App\Models\Cliente;

class ClienteService
{
    public function storeCliente($data)
    {
        return Cliente::create($data);
    }
}
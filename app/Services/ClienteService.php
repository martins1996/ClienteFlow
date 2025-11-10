<?php

namespace App\Services;

use App\Models\Cliente;

class ClienteService
{
    public function getAllClientes()
    {
        return Cliente::all();
    }

    public function storeCliente($data)
    {
        return Cliente::create($data);
    }

    public function getClienteById($id)
    {
        return Cliente::findOrFail($id);
    }

    public function updateCliente($id, $data)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->update($data);
        return $cliente;
    }

    public function deleteCliente($id)
    {
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();
        return true;
    }
}

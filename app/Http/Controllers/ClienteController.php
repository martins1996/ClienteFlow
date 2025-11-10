<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ClienteService;

class ClienteController extends Controller
{
    protected $clienteService;

    public function __construct(ClienteService $clienteService)
    {
        $this->clienteService = $clienteService;
    }

    public function index()
    {
        $clientes = $this->clienteService->getAllClientes();
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:100',
            'email' => 'required|email|max:150',
            'telefone' => 'nullable|max:20',
        ]);

        $this->clienteService->storeCliente($request->all());

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente criado com sucesso!');
    }

    public function show($id)
    {
        $cliente = $this->clienteService->getClienteById($id);
        return view('clientes.show', compact('cliente'));
    }

    public function edit($id)
    {
        $cliente = $this->clienteService->getClienteById($id);
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required|max:100',
            'email' => 'required|email|max:150',
            'telefone' => 'nullable|max:20',
        ]);

        $this->clienteService->updateCliente($id, $request->all());

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $this->clienteService->deleteCliente($id);

        return redirect()->route('clientes.index')
                         ->with('success', 'Cliente excluído com sucesso!');
    }
}

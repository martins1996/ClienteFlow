<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CategoriaService;

class CategoriaController extends Controller
{
    protected $categoriaService;

    public function __construct(CategoriaService $categoriaService)
    {
        $this->categoriaService = $categoriaService;
    }

    public function index()
    {
        $categorias = $this->categoriaService->getAllCategorias();
        return view('categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:150',
        ]);

        $this->categoriaService->storeCategoria($request->all());

        return redirect()->route('categorias.index')
                         ->with('success', 'Categoria criada com sucesso!');
    }

    public function show($id)
    {
        $categoria = $this->categoriaService->getCategoriaById($id);
        return view('categorias.show', compact('categoria'));
    }

    public function edit($id)
    {
        $categoria = $this->categoriaService->getCategoriaById($id);
        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required|max:150',
        ]);

        $this->categoriaService->updateCategoria($id, $request->all());

        return redirect()->route('categorias.index')
                         ->with('success', 'Categoria atualizada com sucesso!');
    }

    public function destroy($id)
    {
        $this->categoriaService->deleteCategoria($id);

        return redirect()->route('categorias.index')
                         ->with('success', 'Categoria excluída com sucesso!');
    }
}

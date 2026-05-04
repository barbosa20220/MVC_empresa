<?php

namespace App\Http\Controllers;

use App\Models\Departamento;
use Illuminate\Http\Request;

class DepartamentoController extends Controller
{
    public function listar()
    {
        $departamentos = Departamento::with('funcionarios')->get();
        return view('departamentos.listar', compact('departamentos'));
    }

    public function create()
    {
        return view('departamentos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'sigla' => 'nullable|string|max:10',
            'orcamento' => 'nullable|numeric',
            'data_criacao' => 'nullable|date',
        ]);

        Departamento::create([
            'nome' => $request->nome,
            'sigla' => $request->sigla,
            'orcamento' => $request->orcamento,
            'data_criacao' => $request->data_criacao,
        ]);

        return redirect()->route('departamentos.listar')->with('success', 'Departamento cadastrado com sucesso!');
    }

    public function edit($id)
    {
        $departamento = Departamento::findOrFail($id);
        return view('departamentos.edit', compact('departamento'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'sigla' => 'nullable|string|max:10',
            'orcamento' => 'nullable|numeric',
            'data_criacao' => 'nullable|date',
        ]);

        $departamento = Departamento::findOrFail($id);

        $departamento->update([
            'nome' => $request->nome,
            'sigla' => $request->sigla,
            'orcamento' => $request->orcamento,
            'data_criacao' => $request->data_criacao,
        ]);

        return redirect()->route('departamentos.listar')->with('success', 'Departamento atualizado com sucesso!');}

    public function deletar($id)
    {
        $departamento = Departamento::findOrFail($id);
        $departamento->delete();

        return redirect()->route('departamentos.listar')->with('success', 'Departamento excluído com sucesso!');
    }
}
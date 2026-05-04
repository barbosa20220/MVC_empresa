<?php

namespace App\Http\Controllers;

use App\Models\Funcionario;
use App\Models\DadosPessoas;
use App\Models\Departamento;
use Illuminate\Http\Request;

class FuncionarioController extends Controller
{
    public function listar()
    {
        $funcionarios = Funcionario::with(['departamento', 'dadosPessoais'])->get();
        return view('funcionarios.listar', compact('funcionarios'));
    }

    public function create()
    {
        $departamentos = Departamento::all();
        return view('funcionarios.create', compact('departamentos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'sobrenome' => 'nullable|string|max:100',
            'cargo' => 'required|string|max:100',
            'email' => 'required|email|unique:funcionarios,email',
            'salario' => 'nullable|numeric',
            'data_admissao' => 'required|date',
            'departamento_id' => 'required|exists:departamentos,id',

            'cpf' => 'required|string|max:14',
            'rg' => 'required|string|max:20',
            'data_nascimento' => 'nullable|date',
            'cep' => 'nullable|string|max:10',
        ]);

        $funcionario = Funcionario::create($request->only([
            'nome',
            'sobrenome',
            'cargo',
            'email',
            'salario',
            'data_admissao',
            'departamento_id'
        ]));

        $funcionario->dadosPessoais()->create([
            'cpf' => $request->cpf,
            'rg' => $request->rg,
            'data_nascimento' => $request->data_nascimento,
            'cep' => $request->cep
        ]);

        return redirect()->route('funcionarios.listar')>with('success', 'Funcionário cadastrado com sucesso!');
    }

    public function edit($id)
    {
        $funcionario = Funcionario::with('dadosPessoais')->findOrFail($id);
        $departamentos = Departamento::all();

        return view('funcionarios.edit', compact('funcionario', 'departamentos'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required|string|max:100',
            'cargo' => 'required|string|max:100',
            'email' => "required|email|unique:funcionarios,email,$id",
            'departamento_id' => 'required|exists:departamentos,id',

            'cpf' => 'required|string|max:14',
            'rg' => 'required|string|max:20',
        ]);

        $funcionario = Funcionario::findOrFail($id);

        $funcionario->update($request->only([
            'nome',
            'sobrenome',
            'cargo',
            'email',
            'salario',
            'data_admissao',
            'departamento_id'
        ]));

        if ($funcionario->dadosPessoais) {
            $funcionario->dadosPessoais->update([
                'cpf' => $request->cpf,
                'rg' => $request->rg,
                'data_nascimento' => $request->data_nascimento,
                'cep' => $request->cep
            ]);
        }

        return redirect()->route('funcionarios.listar')->with('success', 'Funcionário atualizado com sucesso!');
    }

    public function deletar($id)
    {
        $funcionario = Funcionario::findOrFail($id);
        $funcionario->delete();

        return redirect()->route('funcionarios.listar')
            ->with('success', 'Funcionário excluído com sucesso!');
    }
}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Relatorio de Alunos</h1>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
                <th>EMAIL</th>
                <th>Atualizar</th>
                <th>ID TURMA</th>
                <th>SERIE</th>
                <th>NUM SALA</th>
                <th>Deletar</th>
            </tr>
        </thead>
        <tdody>
            @forelse ($alunos as $aluno)
                <tr>
                    <td>{{ $aluno->id }}</td>
                    <td>{{ $aluno->nome }}</td>
                    <td>{{ $aluno->email }}</td>
                    <td>{{ $aluno->turma?->id}}</td>
                    <td>{{ $aluno->turma?->serie}}</td>
                    <td>{{ $aluno->turma?->numsala}}</td>
                    <td>
                        <a href="{{route('aluno.atualizar', $aluno->id)}}">Atualizar</a>

                    </td>
                    <td>
                        <form action=" {{ route('aluno.deletar', $aluno->id)}}" method="POST" onsubmit="return confirmi ('Deseja realmente excluir');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Excluir</button>

                        </form>
                    </td>
                </tr>
            @empty 
                <tr>
                    <td colspan="3"> Nenhum Alunos encontrado</tr>
                </tr>
            @endforelse 
        </tdody>
    </table>
</body>
</html>
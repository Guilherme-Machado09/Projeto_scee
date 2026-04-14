<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel de Controle - SCEE</title>
    <style>
        body { background-color: #0d1117; color: #00ff00; font-family: 'Courier New', Courier, monospace; padding: 20px; }
        h1 { border-bottom: 2px solid #00ff00; padding-bottom: 10px; }
        .box-cadastro { background-color: #161b22; border: 1px solid #30363d; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        input { background-color: #0d1117; color: #00ff00; border: 1px solid #00ff00; padding: 8px; margin-right: 10px; }
        button { background-color: #2ea043; color: white; border: none; padding: 8px 15px; cursor: pointer; border-radius: 3px; font-weight: bold; }
        button:hover { background-color: #238636; }
        .btn-danger { background-color: #da3633; }
        .btn-danger:hover { background-color: #b32d2a; }
        .btn-warning { background-color: #d29922; color: #000; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background-color: #161b22; }
        th, td { border: 1px solid #30363d; padding: 12px; text-align: left; }
        th { background-color: #21262d; }
        .status-disponivel { color: #2ea043; font-weight: bold; }
        .status-emprestado { color: #d29922; font-weight: bold; }
    </style>
</head>
<body>

    <h1>> SISTEMA DE CONTROLE DE EQUIPAMENTOS (SCEE)</h1>

    <div class="box-cadastro">
        <h3>[+] CADASTRAR NOVO EQUIPAMENTO</h3>
        <form action="/equipamentos" method="POST">
            @csrf
            <input type="text" name="nome" placeholder="Nome do Equipamento" required>
            <input type="text" name="descricao" placeholder="Descrição detalhada" required>
            <button type="submit">SALVAR</button>
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>NOME</th>
                <th>DESCRIÇÃO</th>
                <th>STATUS</th>
                <th>AÇÕES DO SISTEMA</th>
            </tr>
        </thead>
        <tbody>
            @foreach($equipamentos as $eq)
            <tr>
                <td>{{ $eq->id }}</td>
                <td>{{ $eq->nome }}</td>
                <td>{{ $eq->descricao }}</td>
                <td class="{{ $eq->status == 'Disponível' ? 'status-disponivel' : 'status-emprestado' }}">
                    [{{ $eq->status }}]
                </td>
                <td>
                    @if($eq->status == 'Disponível')
                        <form action="/equipamentos/emprestar/{{ $eq->id }}" method="POST" style="display:inline;">
                            @csrf
                            <input type="hidden" name="nome_requerente" value="Aluno(a) de Teste">
                            <button type="submit" class="btn-warning">EMPRESTAR</button>
                        </form>
                        <form action="/equipamentos/{{ $eq->id }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">EXCLUIR</button>
                        </form>
                    @else
                        <form action="/equipamentos/devolver/{{ $eq->id }}" method="POST" style="display:inline;">
                            @csrf
                            <button type="submit">DEVOLVER</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
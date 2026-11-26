<?php

require_once "config.php";

function formatarCPF($cpf)
{
    $cpf = preg_replace('/\D/', '', $cpf);

    return preg_replace(
        "/(\d{3})(\d{3})(\d{3})(\d{2})/",
        "$1.$2.$3-$4",
        $cpf
    );
}

$sql = "SELECT * FROM colaboradores ORDER BY id DESC";

$dados = $pdo->query($sql);

$total = $dados->rowCount();

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Colaboradores</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:linear-gradient(
        135deg,
        #0f172a,
        #111827
    );
    min-height:100vh;
    padding:30px;
}

.container{
    max-width:1200px;
    margin:auto;
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
    flex-wrap:wrap;
    gap:15px;
}

.header h1{
    color:#f8fafc;
    font-size:30px;
}

.btn{
    text-decoration:none;
    background:#22c55e;
    color:#fff;
    padding:12px 18px;
    border-radius:10px;
    font-weight:600;
    transition:.3s;
}

.btn:hover{
    background:#16a34a;
    transform:translateY(-2px);
}

.card{
    background:#1e293b;
    border:1px solid #334155;
    border-radius:18px;
    padding:25px;
    box-shadow:
        0 10px 40px rgba(0,0,0,.35);
}

.info{
    color:#94a3b8;
    margin-bottom:20px;
    font-weight:600;
}

.table-responsive{
    overflow-x:auto;
}

table{
    width:100%;
    border-collapse:collapse;
}

thead{
    background:#0f172a;
}

thead th{
    color:#f8fafc;
    padding:16px;
    text-align:left;
    font-weight:600;
}

tbody tr{
    transition:.2s;
}

tbody tr:nth-child(even){
    background:#273449;
}

tbody tr:hover{
    background:#334155;
}

td{
    color:#e2e8f0;
    padding:15px;
    border-bottom:1px solid #334155;
}

.sem-registros{
    text-align:center;
    color:#94a3b8;
    padding:30px;
}

.badge{
    background:#22c55e20;
    color:#4ade80;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

@media(max-width:768px){

    body{
        padding:15px;
    }

    .header{
        flex-direction:column;
        align-items:flex-start;
    }

    .header h1{
        font-size:24px;
    }

}

</style>

</head>

<body>

<div class="container">

    <div class="header">

        <h1>👨‍💼 Colaboradores</h1>

        <a href="formulario.php" class="btn">
            + Novo Colaborador
        </a>

    </div>

    <div class="card">

        <div class="info">
            Total de colaboradores cadastrados:
            <span class="badge">
                <?= $total ?>
            </span>
        </div>

        <?php if($total > 0): ?>

        <div class="table-responsive">

            <table>

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Matrícula</th>
                        <th>CPF</th>
                        <th>Nascimento</th>
                        <th>Cargo</th>
                        <th>Admissão</th>
                    </tr>

                </thead>

                <tbody>

                <?php foreach($dados as $linha): ?>

                    <tr>

                        <td>
                            <?= $linha['id'] ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($linha['nome']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($linha['matricula']) ?>
                        </td>

                        <td>
                            <?= formatarCPF($linha['cpf']) ?>
                        </td>

                        <td>
                            <?= date('d/m/Y', strtotime($linha['nascimento'])) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($linha['cargo']) ?>
                        </td>

                        <td>
                            <?= date('d/m/Y', strtotime($linha['data_admissao'])) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

        <?php else: ?>

        <div class="sem-registros">
            Nenhum colaborador cadastrado.
        </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>
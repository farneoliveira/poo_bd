<?php

require_once "config.php";
require_once "Colaborador.php";

$colaborador = new Colaborador();

$colaborador->setNome($_POST['nome']);
$colaborador->setMatricula($_POST['matricula']);
$colaborador->setCpf($_POST['cpf']);
$colaborador->setNascimento($_POST['nascimento']);
$colaborador->setCargo($_POST['cargo']);
$colaborador->setDataAdmissao($_POST['data_admissao']);

$sql = "INSERT INTO colaboradores
(
    nome,
    matricula,
    cpf,
    nascimento,
    cargo,
    data_admissao
)
VALUES
(
    :nome,
    :matricula,
    :cpf,
    :nascimento,
    :cargo,
    :data_admissao
)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':nome'          => $colaborador->getNome(),
    ':matricula'     => $colaborador->getMatricula(),
    ':cpf'           => $colaborador->getCpf(),
    ':nascimento'    => $colaborador->getNascimento(),
    ':cargo'         => $colaborador->getCargo(),
    ':data_admissao' => $colaborador->getDataAdmissao()
]);

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cadastro Realizado</title>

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
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.card{
    width:100%;
    max-width:500px;
    background:#1e293b;
    border:1px solid #334155;
    border-radius:20px;
    padding:40px;
    text-align:center;
    box-shadow:0 10px 40px rgba(0,0,0,.35);
}

.icone{
    font-size:70px;
    margin-bottom:15px;
}

h1{
    color:#22c55e;
    margin-bottom:10px;
}

p{
    color:#cbd5e1;
    margin-bottom:30px;
    line-height:1.5;
}

.botoes{
    display:flex;
    flex-direction:column;
    gap:15px;
}

.btn{
    text-decoration:none;
    padding:14px;
    border-radius:10px;
    font-weight:600;
    transition:.3s;
}

.btn-primary{
    background:#22c55e;
    color:#ffffff;
}

.btn-primary:hover{
    background:#16a34a;
}

.btn-secondary{
    background:#334155;
    color:#ffffff;
}

.btn-secondary:hover{
    background:#475569;
}

</style>

</head>

<body>

<div class="card">

    <div class="icone">✅</div>

    <h1>Cadastro Realizado</h1>

    <p>
        O colaborador foi cadastrado com sucesso no sistema.
    </p>

    <div class="botoes">

        <a href="formulario.php" class="btn btn-primary">
            ➕ Cadastrar Novo Colaborador
        </a>

        <a href="listar.php" class="btn btn-secondary">
            📋 Ver Lista de Colaboradores
        </a>

    </div>

</div>

</body>
</html>
<!DOCTYPE html>
<html lang="pt-BR">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cadastro de Colaborador</title>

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
    padding:30px;
}

.container{
    width:100%;
    max-width:900px;
}

.card{
    background:#1e293b;
    border:1px solid #334155;
    border-radius:18px;
    padding:35px;
    box-shadow:
        0 10px 40px rgba(0,0,0,.35);
}

.header{
    text-align:center;
    margin-bottom:30px;
}

.header h1{
    color:#f8fafc;
    margin-bottom:10px;
    font-size:32px;
}

.header p{
    color:#94a3b8;
}

.form-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:20px;
}

.form-group{
    display:flex;
    flex-direction:column;
}

.full{
    grid-column:span 2;
}

label{
    color:#cbd5e1;
    margin-bottom:8px;
    font-weight:600;
}

input{
    padding:14px;
    border:1px solid #475569;
    border-radius:10px;
    background:#0f172a;
    color:#f8fafc;
    font-size:15px;
    transition:.3s;
}

input::placeholder{
    color:#64748b;
}

input:focus{
    outline:none;
    border-color:#22c55e;
    box-shadow:0 0 0 4px rgba(34,197,94,.15);
}

.btn{
    width:100%;
    margin-top:30px;
    padding:15px;
    border:none;
    border-radius:10px;
    background:#22c55e;
    color:#ffffff;
    cursor:pointer;
    font-size:16px;
    font-weight:bold;
    transition:.3s;
}

.btn:hover{
    background:#16a34a;
    transform:translateY(-2px);
}

.footer{
    text-align:center;
    margin-top:25px;
}

.footer a{
    color:#22c55e;
    text-decoration:none;
    font-weight:600;
}

.footer a:hover{
    text-decoration:underline;
}

.badge{
    display:inline-block;
    background:#22c55e20;
    color:#4ade80;
    padding:6px 12px;
    border-radius:20px;
    margin-bottom:15px;
    font-size:13px;
    font-weight:bold;
}

@media(max-width:768px){

    .form-grid{
        grid-template-columns:1fr;
    }

    .full{
        grid-column:span 1;
    }

    .card{
        padding:25px;
    }

    .header h1{
        font-size:26px;
    }

}

</style>

</head>

<body>

<div class="container">

    <div class="card">

        <div class="header">

            <div class="badge">
                RH • Cadastro
            </div>

            <h1>👨‍💼 Cadastro de Colaborador</h1>

            <p>
                Preencha os dados abaixo para cadastrar um novo colaborador.
            </p>

        </div>

        <form action="salvar.php" method="POST">

            <div class="form-grid">

                <div class="form-group full">
                    <label>Nome Completo</label>
                    <input
                        type="text"
                        name="nome"
                        placeholder="Informe o nome completo"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Matrícula</label>
                    <input
                        type="text"
                        name="matricula"
                        placeholder="Ex: 1001"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>CPF</label>
                    <input
                        type="text"
                        name="cpf"
                        placeholder="00000000000"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Data de Nascimento</label>
                    <input
                        type="date"
                        name="nascimento"
                        required
                    >
                </div>

                <div class="form-group">
                    <label>Data de Admissão</label>
                    <input
                        type="date"
                        name="data_admissao"
                        required
                    >
                </div>

                <div class="form-group full">
                    <label>Cargo</label>
                    <input
                        type="text"
                        name="cargo"
                        placeholder="Ex: Analista de Sistemas"
                        required
                    >
                </div>

            </div>

            <button class="btn" type="submit">
                Salvar Colaborador
            </button>

        </form>

        <div class="footer">
            <a href="listar.php">
                📋 Visualizar Colaboradores Cadastrados
            </a>
        </div>

    </div>

</div>

</body>
</html>
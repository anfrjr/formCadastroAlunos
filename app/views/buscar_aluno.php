
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <title>Pesquisar Aluno - IBCN KIDS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../geral.css">
  <style>
    body {
      background-color: #f9f9f9;
    }
    .container {
      max-width: 800px;
      margin: 30px auto;
    }
    .form-container {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
      padding: 20px;
    }
    h2 {
      margin-bottom: 20px;
      text-align: center;
    }
    .lista-alunos {
      margin-top: 20px;
    }
    .linha-aluno {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #f8f9fa;
      padding: 8px 12px;
      border-radius: 6px;
      margin-bottom: 8px;
    }
    .linha-aluno strong {
      flex: 1;
    }
    .linha-aluno form {
      margin: 0 2px;
    }
    .btn-acoes {
      display: flex;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="form-container">
      <h2>Alunos - IBCN KIDS</h2>

      <form method="post" action="">
        <input type="hidden" name="acao" value="buscar" />
        <div class="mb-3">
          <input
            type="text"
            class="form-control"
            id="nome"
            name="nome"
            value="<?php echo htmlspecialchars($nomeBusca); ?>"
            placeholder="Digite o nome para buscar"
            required
            autofocus
          />
        </div>
        <button type="submit" class="btn btn-primary">Pesquisar</button>
        <a href="../aluno/cadastro" class="btn btn-primary">Cadastrar</a>
      </form>

      <?php if (count($alunosEncontrados) > 0): ?>
        <div class="lista-alunos">
          <h5 class="mt-4">Alunos encontrados:</h5>
          <?php foreach ($alunosEncontrados as $aluno): ?>
            <div class="linha-aluno">
              <strong><?php echo htmlspecialchars($aluno['nome']); ?></strong>
              <div class="btn-acoes">
                <form method="post" action="../aluno/print">
                  <input type="hidden" name="id" value="<?php echo $aluno['id']; ?>" />
                  <button type="submit" class="btn btn-success">Selecionar</button>                  
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['acao'] === 'buscar'): ?>
        <p class="mt-4 text-muted">Nenhum aluno encontrado com esse nome.</p>
      <?php endif; ?>
    </div>
  </div>

</body>
</html>

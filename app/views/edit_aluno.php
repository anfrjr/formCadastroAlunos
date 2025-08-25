
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Participante - IBCN KIDS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1"> <!-- Responsividade -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../geral.css">
  <style>
    body {
      background-color: #f9f9f9;
    }
    .form-container {
      max-width: 800px;
      margin: 30px auto;
      padding: 20px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    h2 {
      margin-bottom: 20px;
      text-align: center;
    }
    .section-title {
      border-bottom: 1px solid #ccc;
      margin-top: 30px;
      margin-bottom: 20px;
      font-weight: bold;
      font-size: 1.2rem;
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="form-container">
      <h2>Cadastro de Participante - IBCN KIDS</h2>

      <form action="../aluno/editarok" method="post">
        <!-- Campo hidden para ID -->
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($dados['id'] ?? ''); ?>">

        <!-- Informações do Participante -->
        <div class="section-title">Informações do Participante</div>

        <div class="mb-3">
          <label for="nome" class="form-label">Nome:</label>
          <input type="text" class="form-control" id="nome" name="nome" required value="<?php echo htmlspecialchars($dados['nome'] ?? ''); ?>">
        </div>

        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label for="data_nascimento" class="form-label">Data de Nascimento:</label>
            <input type="date" class="form-control" id="data_nascimento" name="nascimento" value="<?php echo htmlspecialchars($dados['nascimento'] ?? ''); ?>">
          </div>
          <div class="col-12 col-md-6">
            <label for="idade" class="form-label">Idade:</label>
            <input type="number" class="form-control" id="idade" name="idade" value="<?php 
            $nascimento = new DateTime($dados['nascimento'] ?? '');
            $hoje = new DateTime();
            $idade = $hoje->diff($nascimento)->y;
            echo $idade;
            ?>">
          </div>
        </div>

        <div class="mb-3 mt-3">
          <label for="endereco" class="form-label">Endereço:</label>
          <input type="text" class="form-control" id="endereco" name="endereco" value="<?php echo htmlspecialchars($dados['endereco'] ?? ''); ?>">
        </div>

        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label for="cor_pele" class="form-label">Cor da Pele:</label>
            <input type="text" class="form-control" id="cor_pele" name="cor" value="<?php echo htmlspecialchars($dados['cor'] ?? ''); ?>">
          </div>
          <div class="col-12 col-md-6">
            <label for="bairro" class="form-label">Bairro:</label>
            <input type="text" class="form-control" id="bairro" name="bairro" value="<?php echo htmlspecialchars($dados['bairro'] ?? ''); ?>">
          </div>
        </div>

        <div class="mb-3 mt-3">
          <label class="form-label">Sexo:</label><br>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="sexo" id="masculino" value="Masculino" <?php if (($dados['sexo'] ?? '') === 'Masculino') echo 'checked'; ?>>
            <label class="form-check-label" for="masculino">Masculino</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="sexo" id="feminino" value="Feminino" <?php if (($dados['sexo'] ?? '') === 'Feminino') echo 'checked'; ?>>
            <label class="form-check-label" for="feminino">Feminino</label>
          </div>
        </div>

        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label for="escola" class="form-label">Escola:</label>
            <input type="text" class="form-control" id="escola" name="escola" value="<?php echo htmlspecialchars($dados['escola'] ?? ''); ?>">
          </div>
          <div class="col-12 col-md-6">
            <label for="serie" class="form-label">Série:</label>
            <input type="text" class="form-control" id="serie" name="serie" value="<?php echo htmlspecialchars($dados['serie'] ?? ''); ?>">
          </div>
        </div>

        <div class="mb-3 mt-3">
          <div class="mt-2">
            <label for="irmaos" class="form-label">irmãos</label>
            <input type="number" class="form-control" id="qtd_irmaos" name="irmaos" value="<?php echo htmlspecialchars($dados['irmaos'] ?? '0'); ?>">
          </div>
        </div>

        <!-- Dados da Mãe -->
        <div class="section-title">Dados da Mãe</div>

        <div class="mb-3">
          <label for="mae_nome" class="form-label">Nome:</label>
          <input type="text" class="form-control" id="mae_nome" name="mae_nome" value="<?php echo htmlspecialchars($dados['mae_nome'] ?? ''); ?>">
        </div>

        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label for="mae_telefone" class="form-label">Telefone:</label>
            <input type="text" class="form-control" id="mae_telefone" name="mae_telefone" value="<?php echo htmlspecialchars($dados['mae_telefone'] ?? ''); ?>">
          </div>
          <div class="col-12 col-md-6">
            <label for="mae_trabalho" class="form-label">Trabalho:</label>
            <input type="text" class="form-control" id="mae_trabalho" name="mae_trabalho" value="<?php echo htmlspecialchars($dados['mae_trabalho'] ?? ''); ?>">
          </div>
        </div>

        <div class="row g-3 mt-2">
          <div class="col-12 col-md-6">
            <label for="mae_escolaridade" class="form-label">Escolaridade:</label>
            <input type="text" class="form-control" id="mae_escolaridade" name="mae_escolaridade" value="<?php echo htmlspecialchars($dados['mae_escolaridade'] ?? ''); ?>">
          </div>
          <div class="col-12 col-md-6">
            <label for="mae_religiao" class="form-label">Religião:</label>
            <input type="text" class="form-control" id="mae_religiao" name="mae_religiao" value="<?php echo htmlspecialchars($dados['mae_religiao'] ?? ''); ?>">
          </div>
        </div>

        <!-- Dados do Pai -->
        <div class="section-title">Dados do Pai</div>

        <div class="mb-3">
          <label for="pai_nome" class="form-label">Nome:</label>
          <input type="text" class="form-control" id="pai_nome" name="pai_nome" value="<?php echo htmlspecialchars($dados['pai_nome'] ?? ''); ?>">
        </div>

        <div class="row g-3">
          <div class="col-12 col-md-6">
            <label for="pai_telefone" class="form-label">Telefone:</label>
            <input type="text" class="form-control" id="pai_telefone" name="pai_telefone" value="<?php echo htmlspecialchars($dados['pai_telefone'] ?? ''); ?>">
          </div>
          <div class="col-12 col-md-6">
            <label for="pai_trabalho" class="form-label">Trabalho:</label>
            <input type="text" class="form-control" id="pai_trabalho" name="pai_trabalho" value="<?php echo htmlspecialchars($dados['pai_trabalho'] ?? ''); ?>">
          </div>
        </div>

        <div class="row g-3 mt-2">
          <div class="col-12 col-md-6">
            <label for="pai_escolaridade" class="form-label">Escolaridade:</label>
            <input type="text" class="form-control" id="pai_escolaridade" name="pai_escolaridade" value="<?php echo htmlspecialchars($dados['pai_escolaridade'] ?? ''); ?>">
          </div>
          <div class="col-12 col-md-6">
            <label for="pai_religiao" class="form-label">Religião:</label>
            <input type="text" class="form-control" id="pai_religiao" name="pai_religiao" value="<?php echo htmlspecialchars($dados['pai_religiao'] ?? ''); ?>">
          </div>
        </div>
        <br>
        <div class="d-grid gap-4 d-sm-block text-center">
          <button type="submit" class="btn btn-success btn-bg">Salvar</button>
          <a href="../aluno/buscar" class="btn btn-danger btn-bg">Cancelar</a>
        </div>

      </form>
    </div>
  </div>

</body>
</html>

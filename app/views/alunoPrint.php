
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Ficha de Participante - IBCN KIDS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    @media print {
      .no-print {
        display: none;
      }
    }
    body {
      background: #fff;
      padding: 20px;
      font-size: 16px;
    }
    .conteiner{
      max-width: 800px;
      margin: 30px auto;
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
    }
    .section-title {
      margin-top: 30px;
      font-weight: bold;
      font-size: 1.2rem;
      border-bottom: 1px solid #ccc;
      padding-bottom: 5px;
    }
    .info-label {
      font-weight: bold;
    }
    .info-value {
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
    <div class="conteiner" id="conteiner">

      <h2>Ficha de Participante - IBCN KIDS</h2>
    
      <div class="section-title">Informações do Participante</div>
    
      <div><span class="info-label">Nome:</span> <?= $dados['nome'] ?></div>
      <div><span class="info-label">Data de Nascimento:</span> <?= date('d/m/Y', strtotime($dados['nascimento'])) ?></div>
      <div><span class="info-label">Idade:</span> <?php
      $nascimento = new DateTime($dados['nascimento']);
      $hoje = new DateTime();
      $idade = $hoje->diff($nascimento)->y;
      echo $idade;
      ?></div>
      <div><span class="info-label">Endereço:</span> <?= $dados['endereco'] ?></div>
      <div><span class="info-label">Cor da Pele:</span> <?= $dados['cor'] ?></div>
      <div><span class="info-label">Bairro:</span> <?= $dados['bairro'] ?></div>
      <div><span class="info-label">Sexo:</span> <?= $dados['sexo'] ?></div>
      <div><span class="info-label">Escola:</span> <?= $dados['escola'] ?></div>
      <div><span class="info-label">Série:</span> <?= $dados['serie'] ?></div>
      <div><span class="info-label">Irmãos:</span> <?= $dados['irmaos'] ?></div>
          
      <div class="section-title">Dados da Mãe</div>
    
      <div><span class="info-label">Nome:</span> <?= $dados['mae_nome'] ?></div>
      <div><span class="info-label">Telefone:</span> <?= $dados['mae_telefone'] ?></div>
      <div><span class="info-label">Trabalho:</span> <?= $dados['mae_trabalho'] ?></div>
      <div><span class="info-label">Escolaridade:</span> <?= $dados['mae_escolaridade'] ?></div>
      <div><span class="info-label">Religião:</span> <?= $dados['mae_religiao'] ?></div>
    
      <div class="section-title">Dados do Pai</div>
    
      <div><span class="info-label">Nome:</span> <?= $dados['pai_nome'] ?></div>
      <div><span class="info-label">Telefone:</span> <?= $dados['pai_telefone'] ?></div>
      <div><span class="info-label">Trabalho:</span> <?= $dados['pai_trabalho'] ?></div>
      <div><span class="info-label">Escolaridade:</span> <?= $dados['pai_escolaridade'] ?></div>
      <div><span class="info-label">Religião:</span> <?= $dados['pai_religiao'] ?></div>

      <br>

      <div class="row justify-content-md-center">
        <div class="col-md-auto">
          <button class="btn btn-primary col" onclick="window.print()">Imprimir</button>
        </div>
        <form class="col-md-auto"  action="../aluno/editar" method="post">
          <input type="hidden" name="id" value="<?= $dados['id']?>">
          <button class="btn btn-primary" >Editar</button>
        </form>
        <div class="col-md-auto">
          <button class="btn btn-primary" id="btnExcluir">Excluir</button>
        </div>
        <div class="col-md-auto">
          <a href="../aluno/buscar" class="btn btn-danger"> Voltar </a>
        </div>
      </div>

    </div>
    <div id="formExcluir" class="conteiner">
      <div class="row justify-content-md-center">
        <form id="formExcluir2" class="col-md-auto" action="../aluno/excluir" method="post">
              <input type="hidden" name="id" value="<?= $dados['id']?>">
              <label for="">tem certeza que deseja excluir?</label>
              <br>
              <br>
              <button id="cancelar" type="button" class="btn btn-primary" >Cancelar</button>
              <button type="submit" class="btn btn-danger" >Excluir</button>
        </form>
      </div>
    </div>
<script>
  document.getElementById('formExcluir').style.display = 'none';
  document.getElementById('btnExcluir').addEventListener('click', function() {
    if(confirm("Tem certeza que deseja excluir?")){
      document.getElementById('formExcluir2').submit();
    }
  });/*
  document.getElementById('btnExcluir').addEventListener('click', function() {
    document.getElementById('conteiner').style.display = 'none';
    document.getElementById('formExcluir').style.display = 'block';
  });
  document.getElementById('cancelar').addEventListener('click', function() {
    document.getElementById('conteiner').style.display = 'block';
    document.getElementById('formExcluir').style.display = 'none';
  });*/
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>SIGAA - Sistema Educacional</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="shortcut icon" href="img/favicon.png" type="image/x-icon">
</head>
<body class="index-page">

  <div class="container text-center mt-5">

<h1 class="mb-4 fw-bold text-white text-shadow">SIGAA</h1>
    <p class="text-secondary mb-5">Selecione seu tipo de acesso</p>

    <div class="row justify-content-center g-4">

      <?php
      $usuarios = [
        ['tipo' => 'aluno', 'nome' => 'Aluno'],
        ['tipo' => 'professor', 'nome' => 'Professor'],
        ['tipo' => 'coordenador', 'nome' => 'Coordenador'],
        ['tipo' => 'responsavel', 'nome' => 'Responsável'],
        ['tipo' => 'admin', 'nome' => 'Administrador']
      ];

      foreach ($usuarios as $u) {
        echo "
        <div class='col-md-2'>
          <a href='login.php?tipo={$u['tipo']}' class='text-decoration-none'>
            <div class='card card-usuario-gradiente p-4 d-flex justify-content-center align-items-center'>
              <h5 class='fw-semibold text-white'>{$u['nome']}</h5>
            </div>
          </a>
        </div>";
      }
      ?>

    </div>

  </div>

</body>
</html>

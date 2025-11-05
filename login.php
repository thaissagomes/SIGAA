<?php 
$tipo = isset($_GET['tipo']) ? ucfirst($_GET['tipo']) : "Usuário";
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - <?php echo $tipo; ?></title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="shortcut icon" href="../SIGAA/img/favicon.png" type="image/x-icon">
</head>
<body>

  <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="p-4 rounded" style="background: rgba(255,255,255,0.85); width: 350px; backdrop-filter: blur(6px); box-shadow: 0 8px 20px rgba(0,0,0,0.25);">

      <h3 class="text-center mb-4 text-shadow">Login - <?php echo $tipo; ?></h3>

      <form action="dashboard.php" method="post">
        <input type="hidden" name="perfil" value="<?php echo $tipo; ?>">

        <div class="mb-3">
          <label class="form-label">Usuário</label>
          <input type="text" class="form-control" name="usuario" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Senha</label>
          <input type="password" class="form-control" name="senha" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Entrar</button>
      </form>

    </div>
  </div>

</body>
</html>

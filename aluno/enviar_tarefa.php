<?php include('../includes/header.php'); ?>

<div class="d-flex">
  <?php include('../includes/sidebar.php'); ?>

  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>

    <div class="content">

      <?php
      $atividade = $_GET['atividade'] ?? 'Tarefa';
      ?>

      <h4 class="fw-bold mb-3">Enviar Tarefa</h4>
      <p class="text-secondary mb-4">Atividade: <strong><?php echo $atividade; ?></strong></p>

      <form action="" method="POST" enctype="multipart/form-data" class="p-4 shadow-sm bg-white rounded-3" style="max-width:500px;">
        <label class="form-label fw-semibold">Selecione o arquivo:</label>
        <input type="file" name="arquivo" class="form-control mb-3" required>

        <button type="submit" class="btn btn-primary w-100">Enviar</button>
      </form>

      <?php
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        echo "<div class='alert alert-success mt-4'>✅ Arquivo enviado com sucesso! (Simulação)</div>";
      }
      ?>

    </div>
  </div>
</div>

</body>
</html>

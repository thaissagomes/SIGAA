<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar_coordenador.php'); ?>
  <div class="flex-grow-1">

    <?php include('../includes/topbar_coordenador.php'); ?>

    <div class="content" style="max-width: 900px;">

      <h4 class="fw-bold mb-4">Publicar Comunicado</h4>

      <?php
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        echo "<div class='alert alert-success'>Comunicado publicado com sucesso! (simulação)</div>";
      }

      // futuramente virá do banco
      $cursos = ['Engenharia', 'ADS', 'Administração'];
      ?>

      <form method="POST" class="shadow-sm bg-white p-4 rounded-3">

        <div class="row g-3">

          <div class="col-md-8">
            <label class="form-label fw-semibold">Título</label>
            <input type="text" name="titulo" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold">Enviar para</label>
            <select name="destino" class="form-select" required>
              <option>Todos os Alunos</option>
              <?php foreach ($cursos as $c): ?>
                <option><?php echo $c; ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-12">
            <label class="form-label fw-semibold">Mensagem</label>
            <textarea name="mensagem" class="form-control" rows="6" required></textarea>
          </div>

        </div>

        <div class="mt-4 d-flex justify-content-end">
          <a href="comunicados.php" class="btn btn-secondary me-2">Cancelar</a>
          <button type="submit" class="btn btn-primary">Publicar</button>
        </div>

      </form>

    </div>
  </div>
</div>

</body>
</html>

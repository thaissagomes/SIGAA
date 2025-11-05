<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar_coordenador.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar_coordenador.php'); ?>

    <div class="content" style="max-width: 700px;">

      <h4 class="fw-bold mb-4">Cadastrar Nova Sala</h4>

      <?php
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        echo "<div class='alert alert-success'>Sala cadastrada com sucesso! (simulação)</div>";
      }
      ?>

      <form method="POST" class="shadow-sm bg-white p-4 rounded-3">

        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label fw-semibold">Número da Sala</label>
            <input type="text" name="sala" class="form-control" required placeholder="Ex: 205">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold">Bloco</label>
            <select name="bloco" class="form-select" required>
              <option selected disabled>Selecione</option>
              <option>A</option>
              <option>B</option>
              <option>C</option>
              <option>D</option>
            </select>
          </div>

        </div>

        <div class="mt-4 d-flex justify-content-end">
          <a href="salas.php" class="btn btn-secondary me-2">Cancelar</a>
          <button type="submit" class="btn btn-primary">Cadastrar</button>
        </div>

      </form>

    </div>
  </div>
</div>

</body>
</html>

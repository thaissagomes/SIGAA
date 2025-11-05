<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar_coordenador.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar_coordenador.php'); ?>

    <div class="content" style="max-width: 900px;">

      <h4 class="fw-bold mb-4">Cadastrar Nova Disciplina</h4>

      <?php
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        echo "<div class='alert alert-success'>Disciplina cadastrada com sucesso! (simulação)</div>";
      }

      // futuramente do banco
      $professores = ['Marcos Oliveira', 'Ana Paula Mendes', 'Carlos Roberto', 'Juliana Santos'];
      $turmas = [
        '1º Período - Engenharia',
        '2º Período - Engenharia',
        '1º Período - ADS',
        '2º Período - ADS',
      ];
      ?>

      <form method="POST" class="shadow-sm bg-white p-4 rounded-3">

        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label fw-semibold">Nome da Disciplina</label>
            <input type="text" name="nome" class="form-control" required>
          </div>

          <div class="col-md-3">
            <label class="form-label fw-semibold">Carga Horária</label>
            <input type="text" name="carga" class="form-control" required placeholder="Ex: 60h">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold">Professor Responsável</label>
            <select name="professor" class="form-select" required>
              <option selected disabled>Selecione</option>
              <?php foreach ($professores as $p): ?>
                <option><?php echo $p; ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold">Turmas que cursam</label>
            <select name="turmas[]" class="form-select" multiple required>
              <?php foreach ($turmas as $t): ?>
                <option><?php echo $t; ?></option>
              <?php endforeach; ?>
            </select>
            <small class="text-secondary">Segure CTRL/Command para selecionar várias</small>
          </div>

        </div>

        <div class="mt-4 d-flex justify-content-end">
          <a href="disciplinas.php" class="btn btn-secondary me-2">Cancelar</a>
          <button type="submit" class="btn btn-primary">Cadastrar</button>
        </div>

      </form>

    </div>
  </div>
</div>

</body>
</html>

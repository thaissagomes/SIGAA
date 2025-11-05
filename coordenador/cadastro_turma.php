<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar_coordenador.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar_coordenador.php'); ?>

    <div class="content" style="max-width: 900px;">

      <h4 class="fw-bold mb-4">Cadastrar Nova Turma</h4>

      <?php
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        echo "<div class='alert alert-success'>Turma cadastrada com sucesso! (simulação)</div>";
      }

      // futuramente virá do banco
      $cursos = ['Engenharia', 'ADS', 'Administração', 'Sistemas de Informação'];
      $periodos = ['1º Período', '2º Período', '3º Período', '4º Período'];
      $professores = ['Marcos Oliveira', 'Ana Paula Mendes', 'Carlos Roberto', 'Juliana Santos'];
      ?>

      <form method="POST" class="shadow-sm bg-white p-4 rounded-3">

        <div class="row g-3">

          <div class="col-md-3">
            <label class="form-label fw-semibold">Turma</label>
            <select name="turma" class="form-select" required>
              <option selected disabled>Selecione</option>
              <option>A</option>
              <option>B</option>
              <option>C</option>
              <option>D</option>
            </select>
          </div>

          <div class="col-md-5">
            <label class="form-label fw-semibold">Curso</label>
            <select name="curso" class="form-select" required>
              <option selected disabled>Selecione</option>
              <?php foreach ($cursos as $c): ?>
                <option><?php echo $c; ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold">Período</label>
            <select name="periodo" class="form-select" required>
              <option selected disabled>Selecione</option>
              <?php foreach ($periodos as $p): ?>
                <option><?php echo $p; ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="col-md-12">
            <label class="form-label fw-semibold">Professores da Turma</label>
            <select name="professores[]" class="form-select" multiple required>
              <?php foreach ($professores as $p): ?>
                <option><?php echo $p; ?></option>
              <?php endforeach; ?>
            </select>
            <small class="text-secondary">Segure CTRL (Windows) ou ⌘ (Mac) para selecionar vários</small>
          </div>

        </div>

        <div class="mt-4 d-flex justify-content-end">
          <a href="turmas.php" class="btn btn-secondary me-2">Cancelar</a>
          <button type="submit" class="btn btn-primary">Cadastrar</button>
        </div>

      </form>

    </div>
  </div>
</div>

</body>
</html>

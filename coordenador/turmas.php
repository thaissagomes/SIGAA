<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar_coordenador.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar_coordenador.php'); ?>

    <div class="content">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0">Turmas</h4>
        <a href="cadastro_turma.php" class="btn btn-primary">+ Nova Turma</a>
      </div>

      <?php
      // futuramente virá do banco
      $turmas = [
        ['turma' => 'A', 'curso' => 'Engenharia', 'periodo' => '1º Período', 'professores' => 'Marcos, Ana'],
        ['turma' => 'B', 'curso' => 'Engenharia', 'periodo' => '2º Período', 'professores' => 'Carlos, Juliana'],
        ['turma' => 'A', 'curso' => 'ADS', 'periodo' => '1º Período', 'professores' => 'Juliana'],
      ];
      ?>

      <!-- Campo Pesquisa -->
      <div class="mb-3" style="max-width: 350px;">
        <input type="text" id="buscarTurma" class="form-control" placeholder="Pesquisar por curso ou turma...">
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr>
              <th>Turma</th>
              <th>Curso</th>
              <th>Período</th>
              <th>Professores</th>
            </tr>
          </thead>
          <tbody id="tabelaTurmas">
            <?php foreach ($turmas as $t): ?>
            <tr>
              <td><?php echo $t['turma']; ?></td>
              <td><?php echo $t['curso']; ?></td>
              <td><?php echo $t['periodo']; ?></td>
              <td><?php echo $t['professores']; ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<script>
document.getElementById("buscarTurma").addEventListener("input", function() {
  const filtro = this.value.toLowerCase();
  const linhas = document.querySelectorAll("#tabelaTurmas tr");

  linhas.forEach(linha => {
    const texto = linha.textContent.toLowerCase();
    linha.style.display = texto.includes(filtro) ? "" : "none";
  });
});
</script>

</body>
</html>

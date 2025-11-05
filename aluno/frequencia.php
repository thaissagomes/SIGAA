<?php include('../includes/header.php'); ?>
<div class="d-flex">
  <?php include('../includes/sidebar.php'); ?>

  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>

    <div class="content">

      <h4 class="fw-bold mb-4">Frequência</h4>

      <?php
      // futuramente virá do banco de dados
      $frequencias = [
        ['disciplina' => 'Algoritmos e Lógica de Programação', 'aulas' => 40, 'presencas' => 34],
        ['disciplina' => 'Engenharia de Software I', 'aulas' => 36, 'presencas' => 27],
        ['disciplina' => 'Banco de Dados I', 'aulas' => 42, 'presencas' => 33],
        ['disciplina' => 'Programação Web I', 'aulas' => 38, 'presencas' => 31],
      ];

      function calcularStatus($percent) {
  if ($percent >= 75) {
    return "<span class='text-success fw-bold'>Aprovado </span>";
  } else {
    return "<span class='text-danger fw-bold'>Reprovado por Falta</span>";
  }
}

      ?>

      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr>
              <th>Disciplina</th>
              <th>Total de Aulas</th>
              <th>Presenças</th>
              <th>Faltas</th>
              <th>Frequência</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($frequencias as $f): 
              $faltas = $f['aulas'] - $f['presencas'];
              $percent = round(($f['presencas'] / $f['aulas']) * 100);
              ?>
              <tr>
                <td><?php echo $f['disciplina']; ?></td>
                <td><?php echo $f['aulas']; ?></td>
                <td><?php echo $f['presencas']; ?></td>
                <td><?php echo $faltas; ?></td>
                <td><?php echo $percent . '%'; ?></td>
                <td><?php echo calcularStatus($percent); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>
</body>
</html>

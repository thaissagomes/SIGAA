<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar.php'); ?>

    <div class="content">

      <h4 class="fw-bold mb-4">Notas</h4>

      <?php
      // futuramente virá do banco
      $notas = [
        ['disciplina' => 'Algoritmos e Lógica de Programação', 'nota' => 7.8],
        ['disciplina' => 'Engenharia de Software I', 'nota' => 6.2],
        ['disciplina' => 'Banco de Dados I', 'nota' => 5.1],
        ['disciplina' => 'Programação Web I', 'nota' => 8.4],
      ];

      function situacao($nota) {
        if ($nota >= 7.0) {
          return "<span class='text-success fw-bold'>Aprovado</span>";
        } else {
          return "<span class='text-danger fw-bold'>Reprovado</span>";
        }
      }
      ?>

      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr>
              <th>Disciplina</th>
              <th>Nota Final</th>
              <th>Situação</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($notas as $n): ?>
            <tr>
              <td><?php echo $n['disciplina']; ?></td>
              <td><?php echo number_format($n['nota'], 1, ',', '.'); ?></td>
              <td><?php echo situacao($n['nota']); ?></td>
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

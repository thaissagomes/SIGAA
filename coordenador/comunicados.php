<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar_coordenador.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar_coordenador.php'); ?>

    <div class="content">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0">Comunicados</h4>
        <a href="cadastro_comunicado.php" class="btn btn-primary">+ Novo Comunicado</a>
      </div>

      <?php
      // futuramente virá do banco
      $comunicados = [
        ['titulo' => 'Semana Acadêmica', 'data' => '03/11/2025', 'destino' => 'Todos os Alunos'],
        ['titulo' => 'Mudança de Sala - Eng. 1º Período', 'data' => '05/11/2025', 'destino' => 'Engenharia'],
      ];
      ?>

      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr>
              <th>Título</th>
              <th>Data</th>
              <th>Enviado para</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($comunicados as $c): ?>
            <tr>
              <td><?php echo $c['titulo']; ?></td>
              <td><?php echo $c['data']; ?></td>
              <td><?php echo $c['destino']; ?></td>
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

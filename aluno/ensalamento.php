<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar.php'); ?>

    <div class="content">

      <h4 class="fw-bold mb-4">Ensalamento</h4>

      <?php
      $horarios = [
        ['dia' => 'Segunda-feira', 'horario' => '14:20 - 16:00', 'disciplina' => 'Algoritmos', 'sala' => '12'],
        ['dia' => 'Terça-feira',   'horario' => '16:20 - 18:00', 'disciplina' => 'Banco de Dados I', 'sala' => '08'],
        ['dia' => 'Quarta-feira',  'horario' => '14:20 - 16:00', 'disciplina' => 'Algoritmos', 'sala' => '12'],
        ['dia' => 'Quinta-feira',  'horario' => '15:00 - 16:40', 'disciplina' => 'Engenharia de Software I', 'sala' => '21'],
        ['dia' => 'Sexta-feira',   'horario' => '13:30 - 15:10', 'disciplina' => 'Programação Web I', 'sala' => '05'],
      ];
      ?>

      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr>
              <th>Dia</th>
              <th>Horário</th>
              <th>Disciplina</th>
              <th>Sala</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($horarios as $h): ?>
            <tr>
              <td><?php echo $h['dia']; ?></td>
              <td><?php echo $h['horario']; ?></td>
              <td><?php echo $h['disciplina']; ?></td>
              <td><?php echo $h['sala']; ?></td>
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

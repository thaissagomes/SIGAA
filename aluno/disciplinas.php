<?php include('../includes/header.php'); ?>
<div class="d-flex">
  <?php include('../includes/sidebar.php'); ?>

  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>

    <div class="content">

      <h4 class="fw-bold mb-4">Disciplinas</h4>

      <!-- Lista de Disciplinas (aqui futuramente vai vir do banco) -->
      <?php
      $disciplinas = [
        ['id' => 1, 'nome' => 'Algoritmos e Lógica de Programação', 'prof' => 'Marcos Oliveira'],
        ['id' => 2, 'nome' => 'Engenharia de Software I', 'prof' => 'Ana Paula Mendes'],
        ['id' => 3, 'nome' => 'Banco de Dados I', 'prof' => 'Carlos Roberto'],
        ['id' => 4, 'nome' => 'Programação Web I', 'prof' => 'Juliana Santos'],
      ];
      ?>

    <div class="row g-4">
        <?php foreach ($disciplinas as $d): ?>
          <div class="col-md-4">
            <div class="card card-disciplina p-4 shadow-sm" style="cursor: default;">
            <h5 class="fw-bold text-primary"><?php echo $d['nome']; ?></h5>
             <p class="text-secondary mb-0">Professor(a): <?php echo $d['prof']; ?></p>
    </div>

            </a>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </div>
</div>
</body>
</html>

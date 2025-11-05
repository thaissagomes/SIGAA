<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar.php'); ?>

    <div class="content">

      <h4 class="fw-bold mb-4">Materiais de Estudo</h4>

      <?php
      // futuramente isso virá do banco
      $disciplinas = [
        ['id' => 1, 'nome' => 'Algoritmos e Lógica de Programação'],
        ['id' => 2, 'nome' => 'Engenharia de Software I'],
        ['id' => 3, 'nome' => 'Banco de Dados I'],
        ['id' => 4, 'nome' => 'Programação Web I'],
      ];
      ?>

      <div class="row g-4">
        <?php foreach ($disciplinas as $d): ?>
          <div class="col-md-4">
            <a href="materiais_disciplina.php?id=<?php echo $d['id']; ?>" class="text-decoration-none">
              <div class="card card-disciplina p-4 shadow-sm">
                <h5 class="fw-bold text-primary"><?php echo $d['nome']; ?></h5>
                <p class="text-secondary mb-0">Ver materiais</p>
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

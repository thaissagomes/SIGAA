<?php include('../includes/header.php'); ?>

<div class="d-flex">
  <?php include('../includes/sidebar.php'); ?>

  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>

    <div class="content">

      <h5 class="fw-bold mb-3">Resumo</h5>

      <div class="row g-4">

        <div class="col-md-4">
          <div class="card p-4 shadow-sm">
            <h6 class="fw-bold">Entregas Pendentes</h6>
            <p class="text-secondary">Você possui <strong>3 tarefas</strong> para entregar.</p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card p-4 shadow-sm">
            <h6 class="fw-bold">Próxima Aula</h6>
            <p class="text-secondary">Algoritmos - 14:20 sala 12</p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card p-4 shadow-sm">
            <h6 class="fw-bold">Avisos</h6>
            <p class="text-secondary">Nenhum novo comunicado.</p>
          </div>
        </div>

      </div>

    </div>
  </div>
</div>

</body>
</html>

<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar.php'); ?>

    <div class="content">

      <h4 class="fw-bold mb-4">Comunicados da Instituição</h4>

      <?php
      // futuramente vai vir do banco
      $comunicados = [
        [
          'titulo' => 'Recesso Escolar',
          'mensagem' => 'Informamos que não haverá aula nos dias 14 e 15 devido ao recesso escolar.',
          'data' => '05/11/2025'
        ],
        [
          'titulo' => 'Entrega de Atividades da Semana',
          'mensagem' => 'Lembramos aos alunos que o prazo final para entrega das atividades da semana é sexta-feira às 23h59.',
          'data' => '03/11/2025'
        ],
        [
          'titulo' => 'Manutenção no Portal',
          'mensagem' => 'O portal SIGAA passará por manutenção no domingo, podendo ficar instável entre 01h e 06h.',
          'data' => '01/11/2025'
        ],
      ];
      ?>

        <div class="row g-4">
            <?php foreach ($comunicados as $c): ?>

            <div class="col-md-6">
            <div class="card card-comunicado shadow-sm p-4 fade-in">

            <!-- Título + Data alinhados -->
            <div class="d-flex justify-content-between">
              <h5 class="fw-bold m-0 text-primary"><?php echo $c['titulo']; ?></h5>
              <span class="text-secondary" style="font-size: 14px;">
                 <?php echo $c['data']; ?>
              </span>
        </div>

            <!-- Mensagem -->
            <p class="mt-3 text-dark">
              <?php echo $c['mensagem']; ?>
            </p>

          </div>
        </div>

        <?php endforeach; ?>
      </div>


    </div>
  </div>
</div>
</body>
</html>



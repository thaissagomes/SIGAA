<?php include('../includes/header.php'); ?>

<?php
$id = $_GET['id'] ?? 0;

$disciplinas = [
  1 => 'Algoritmos e Lógica de Programação',
  2 => 'Engenharia de Software I',
  3 => 'Banco de Dados I',
  4 => 'Programação Web I',
];

$nomeDisciplina = $disciplinas[$id] ?? 'Disciplina';

// futuramente isso virá do banco
$materiais = [
  ['arquivo' => 'Apostila Introducao.pdf', 'data' => '02/11/2025'],
  ['arquivo' => 'Exercicios Lista 1.pdf', 'data' => '05/11/2025'],
  ['arquivo' => 'Slides Aulas.pptx', 'data' => '07/11/2025'],
];
?>

<div class="d-flex">
  <?php include('../includes/sidebar.php'); ?>

  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>

    <div class="content">

      <h4 class="fw-bold mb-3">Materiais - <?php echo $nomeDisciplina; ?></h4>
      <p class="text-secondary mb-4">Arquivos enviados pelo professor para esta disciplina.</p>

      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr>
              <th>Arquivo</th>
              <th>Data de Envio</th>
              <th>Download</th>
            </tr>
          </thead>

          <tbody>
            <?php foreach ($materiais as $m): ?>
            <tr>
              <td><?php echo $m['arquivo']; ?></td>
              <td><?php echo $m['data']; ?></td>
              <td>
                <a href="../materiais/<?php echo $m['arquivo']; ?>" download class="btn btn-primary btn-sm">
                  Baixar
                </a>
              </td>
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

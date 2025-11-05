<?php include('../includes/header.php'); ?>

<?php
$id = $_GET['id'] ?? 0;

// Dados temporários da disciplina (depois virá do banco)
$disciplinas = [
  1 => ['nome' => 'Algoritmos e Lógica de Programação', 'prof' => 'Marcos Oliveira'],
  2 => ['nome' => 'Engenharia de Software I', 'prof' => 'Ana Paula Mendes'],
  3 => ['nome' => 'Banco de Dados I', 'prof' => 'Carlos Roberto'],
  4 => ['nome' => 'Programação Web I', 'prof' => 'Juliana Santos'],
];

$disc = $disciplinas[$id];

// Atividades da disciplina (exemplo estático por enquanto)
$atividades = [
  ['titulo' => 'Lista 1 - Algoritmos Básicos', 'descricao' => 'Resolver os exercícios 1 a 10.', 'prazo' => '10/11/2025 23:59', 'arquivo' => 'Lista1.pdf', 'status' => 'pendente'],
  ['titulo' => 'Relatório de Pesquisa', 'descricao' => 'Pesquisar sobre o conceito de lógica booleana.', 'prazo' => '14/11/2025 23:59', 'arquivo' => '', 'status' => 'pendente'],
  ['titulo' => 'Mini-prova Prática', 'descricao' => 'Será aplicada em aula presencial.', 'prazo' => '18/11/2025 (em sala)', 'arquivo' => '', 'status' => 'pendente'],
];
?>

<div class="d-flex">
  <?php include('../includes/sidebar.php'); ?>
  <div class="flex-grow-1">
    <?php include('../includes/topbar.php'); ?>

    <div class="content">

      <h4 class="fw-bold mb-1"><?php echo $disc['nome']; ?></h4>
      <p class="text-secondary mb-4">Professor(a): <?php echo $disc['prof']; ?></p>

      <h5 class="fw-bold mb-3">Atividades</h5>

      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr>
              <th>Atividade</th>
              <th>Descrição</th>
              <th>Prazo</th>
              <th>Material</th>
              <th>Enviar</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($atividades as $a): ?>
            <tr>
              <td><?php echo $a['titulo']; ?></td>
              <td><?php echo $a['descricao']; ?></td>
              <td><?php echo $a['prazo']; ?></td>

              <td>
                <?php if ($a['arquivo'] != ''): ?>
                  <a href="../materiais/<?php echo $a['arquivo']; ?>" download class="btn btn-outline-primary btn-sm">Baixar</a>
                <?php else: ?>
                  <span class="text-muted">—</span>
                <?php endif; ?>
              </td>

              <td>
                <a href="enviar_tarefa.php?atividade=<?php echo urlencode($a['titulo']); ?>" class="btn btn-primary btn-sm">
                  Enviar Arquivo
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

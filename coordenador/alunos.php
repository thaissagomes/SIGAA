<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar_coordenador.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar_coordenador.php'); ?>

    <div class="content">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0">Alunos</h4>
        <a href="cadastro_aluno.php" class="btn btn-primary">+ Novo Aluno</a>
      </div>

      <?php
      // futuramente vem do banco
      $alunos = [
        ['nome' => 'Thaissa Gomes', 'turma' => '1º Período - Engenharia', 'email' => 'thaissa@example.com'],
        ['nome' => 'Luana Pereira', 'turma' => '1º Período - Engenharia', 'email' => 'luana@example.com'],
        ['nome' => 'Gabriel Martins', 'turma' => '1º Período - Engenharia', 'email' => 'gabriel@example.com'],
        ['nome' => 'Eduardo Andrade', 'turma' => '2º Período - ADS', 'email' => 'eduardo@example.com'],
      ];
      ?>

      <!-- Campo de Pesquisa -->
      <div class="mb-3" style="max-width: 350px;">
        <input type="text" id="buscarAluno" class="form-control" placeholder="Pesquisar aluno...">
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr>
              <th>Nome</th>
              <th>Turma</th>
              <th>Email</th>
            </tr>
          </thead>
          <tbody id="tabelaAlunos">
            <?php foreach ($alunos as $a): ?>
            <tr>
              <td><?php echo $a['nome']; ?></td>
              <td><?php echo $a['turma']; ?></td>
              <td><?php echo $a['email']; ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<!-- Script de filtro -->
<script>
document.getElementById("buscarAluno").addEventListener("input", function() {
  const filtro = this.value.toLowerCase();
  const linhas = document.querySelectorAll("#tabelaAlunos tr");

  linhas.forEach(linha => {
    const nome = linha.children[0].textContent.toLowerCase();
    linha.style.display = nome.includes(filtro) ? "" : "none";
  });
});
</script>

</body>
</html>

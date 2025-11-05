<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar_coordenador.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar_coordenador.php'); ?>

    <div class="content">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0">Professores</h4>
        <a href="cadastro_professor.php" class="btn btn-primary">+ Novo Professor</a>
      </div>

      <?php
      // futuramente virá do banco
      $professores = [
        ['nome' => 'Marcos Oliveira', 'email' => 'marcos@escola.com', 'turmas' => 'Engenharia - 1º e 2º período'],
        ['nome' => 'Ana Paula Mendes', 'email' => 'ana@escola.com', 'turmas' => 'Engenharia - 1º período'],
        ['nome' => 'Carlos Roberto', 'email' => 'carlos@escola.com', 'turmas' => 'ADS - 1º período'],
        ['nome' => 'Juliana Santos', 'email' => 'juliana@escola.com', 'turmas' => 'ADS - 2º período'],
      ];
      ?>

      <!-- Campo de Pesquisa -->
      <div class="mb-3" style="max-width: 350px;">
        <input type="text" id="buscarProfessor" class="form-control" placeholder="Pesquisar professor...">
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr>
              <th>Nome</th>
              <th>Email</th>
              <th>Turmas Responsáveis</th>
            </tr>
          </thead>
          <tbody id="tabelaProfessores">
            <?php foreach ($professores as $p): ?>
            <tr>
              <td><?php echo $p['nome']; ?></td>
              <td><?php echo $p['email']; ?></td>
              <td><?php echo $p['turmas']; ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<!-- Script de Pesquisa -->
<script>
document.getElementById("buscarProfessor").addEventListener("input", function() {
  const filtro = this.value.toLowerCase();
  const linhas = document.querySelectorAll("#tabelaProfessores tr");

  linhas.forEach(linha => {
    const nome = linha.children[0].textContent.toLowerCase();
    linha.style.display = nome.includes(filtro) ? "" : "none";
  });
});
</script>

</body>
</html>

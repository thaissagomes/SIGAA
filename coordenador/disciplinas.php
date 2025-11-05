<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar_coordenador.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar_coordenador.php'); ?>

    <div class="content">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0">Disciplinas</h4>
        <a href="cadastro_disciplina.php" class="btn btn-primary">+ Nova Disciplina</a>
      </div>

      <?php
      // futuramente do banco
      $disciplinas = [
        ['nome' => 'Algoritmos e Lógica de Programação', 'prof' => 'Marcos Oliveira', 'carga' => '40h'],
        ['nome' => 'Engenharia de Software I', 'prof' => 'Ana Paula Mendes', 'carga' => '60h'],
        ['nome' => 'Banco de Dados I', 'prof' => 'Carlos Roberto', 'carga' => '40h'],
        ['nome' => 'Programação Web I', 'prof' => 'Juliana Santos', 'carga' => '60h'],
      ];
      ?>

      <!-- Campo Pesquisa -->
      <div class="mb-3" style="max-width: 350px;">
        <input type="text" id="buscarDisciplina" class="form-control" placeholder="Pesquisar disciplina...">
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr>
              <th>Disciplina</th>
              <th>Carga Horária</th>
              <th>Professor Responsável</th>
            </tr>
          </thead>
          <tbody id="tabelaDisciplinas">
            <?php foreach ($disciplinas as $d): ?>
            <tr>
              <td><?php echo $d['nome']; ?></td>
              <td><?php echo $d['carga']; ?></td>
              <td><?php echo $d['prof']; ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<script>
document.getElementById("buscarDisciplina").addEventListener("input", function() {
  const filtro = this.value.toLowerCase();
  const linhas = document.querySelectorAll("#tabelaDisciplinas tr");

  linhas.forEach(linha => {
    const nome = linha.children[0].textContent.toLowerCase();
    linha.style.display = nome.includes(filtro) ? "" : "none";
  });
});
</script>

</body>
</html>

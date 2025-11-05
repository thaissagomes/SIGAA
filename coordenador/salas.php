<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar_coordenador.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar_coordenador.php'); ?>

    <div class="content">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold m-0">Salas de Aula</h4>
        <a href="cadastro_sala.php" class="btn btn-primary">+ Nova Sala</a>
      </div>

      <?php
      // temporário - futuramente puxa do banco
      $salas = [
        ['sala' => '101', 'bloco' => 'A'],
        ['sala' => '205', 'bloco' => 'B'],
        ['sala' => '310', 'bloco' => 'C'],
      ];
      ?>

      <div class="mb-3" style="max-width: 350px;">
        <input type="text" id="buscarSala" class="form-control" placeholder="Pesquisar sala ou bloco...">
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr>
              <th>Sala</th>
              <th>Bloco</th>
            </tr>
          </thead>
          <tbody id="tabelaSalas">
            <?php foreach ($salas as $s): ?>
            <tr>
              <td><?php echo $s['sala']; ?></td>
              <td><?php echo $s['bloco']; ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </div>
</div>

<script>
document.getElementById("buscarSala").addEventListener("input", function() {
  const filtro = this.value.toLowerCase();
  const linhas = document.querySelectorAll("#tabelaSalas tr");
  
  linhas.forEach(linha => {
    const texto = linha.textContent.toLowerCase();
    linha.style.display = texto.includes(filtro) ? "" : "none";
  });
});
</script>

</body>
</html>

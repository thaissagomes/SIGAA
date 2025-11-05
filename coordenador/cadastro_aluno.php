<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar_coordenador.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar_coordenador.php'); ?>

    <div class="content" style="max-width: 900px;">

      <h4 class="fw-bold mb-4">Cadastrar Novo Aluno</h4>

      <?php
      // futuramente vamos salvar no banco, por enquanto só simulando
      // se o formulário for enviado:
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        echo "<div class='alert alert-success'>Aluno cadastrado com sucesso! (simulação)</div>";
      }

      // turmas temporárias para seleção
      $turmas = [
        '1º Período - Engenharia',
        '2º Período - Engenharia',
        '1º Período - ADS',
        '2º Período - ADS',
      ];
      ?>

      <form method="POST" class="shadow-sm bg-white p-4 rounded-3">

        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label fw-semibold">Nome Completo</label>
            <input type="text" name="nome" class="form-control" required>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold">CPF</label>
            <input type="text" name="cpf" class="form-control" required placeholder="000.000.000-00">
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold">Data de Nascimento</label>
            <input type="date" name="nascimento" class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold">Número para Contato</label>
            <input type="text" name="telefone" class="form-control" required placeholder="(00) 00000-0000">
          </div>

          <div class="col-md-8">
            <label class="form-label fw-semibold">Endereço</label>
            <input type="text" name="endereco" class="form-control" required placeholder="Rua / Av, número - bairro">
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold">Turma</label>
            <select name="turma" class="form-select" required>
              <option selected disabled>Selecione</option>
              <?php foreach ($turmas as $t): ?>
                <option><?php echo $t; ?></option>
              <?php endforeach; ?>
            </select>
          </div>

        </div>

        <div class="mt-4 d-flex justify-content-end">
          <a href="alunos.php" class="btn btn-secondary me-2">Cancelar</a>
          <button type="submit" class="btn btn-primary">Cadastrar</button>
        </div>

      </form>

    </div>
  </div>
</div>

</body>
</html>

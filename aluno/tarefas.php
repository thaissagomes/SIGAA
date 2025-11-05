<?php include('../includes/header.php'); ?>
<div class="d-flex">

  <?php include('../includes/sidebar.php'); ?>

  <div class="flex-grow-1">

    <?php include('../includes/topbar.php'); ?>

    <div class="content">

      <h4 class="fw-bold mb-4">Tarefas</h4>

      <?php
      // futuramente vem do banco
      $tarefas = [
        ['disciplina' => 'Algoritmos', 'atividade' => 'Lista 1 - Estruturas Sequenciais', 'prazo' => '10/11/2025', 'status' => 'pendente'],
        ['disciplina' => 'Banco de Dados I', 'atividade' => 'Modelo Conceitual MER', 'prazo' => '08/11/2025', 'status' => 'entregue'],
        ['disciplina' => 'Programação Web I', 'atividade' => 'Página HTML + CSS', 'prazo' => '05/11/2025', 'status' => 'atrasada'],
      ];

      function formatStatus($status) {
        switch($status) {
          case 'entregue': return "<span class='text-success fw-bold'>Entregue</span>";
          case 'pendente': return "<span class='text-warning fw-bold'>Pendente</span>";
          case 'atrasada': return "<span class='text-danger fw-bold'>Atrasada</span>";
        }
      }
      ?>

      <!-- 🔎 FILTROS -->
      <div class="d-flex justify-content-between mb-4">
        <input type="text" id="searchInput" class="form-control" style="max-width: 260px;" placeholder="Pesquisar...">

        <select id="statusFilter" class="form-select" style="max-width: 200px;">
          <option value="todos">Todas</option>
          <option value="entregue">Entregues</option>
          <option value="pendente">Pendentes</option>
          <option value="atrasada">Atrasadas</option>
        </select>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle shadow-sm bg-white rounded-3">
          <thead class="table-primary">
            <tr>
              <th>Disciplina</th>
              <th>Atividade</th>
              <th>Prazo</th>
              <th>Status</th>
              <th>Enviar</th>
            </tr>
          </thead>

          <tbody id="tarefasTable">
            <?php foreach ($tarefas as $t): ?>
            <tr 
              data-disciplina="<?php echo strtolower($t['disciplina']); ?>"
              data-atividade="<?php echo strtolower($t['atividade']); ?>"
              data-status="<?php echo $t['status']; ?>"
            >
              <td><?php echo $t['disciplina']; ?></td>
              <td><?php echo $t['atividade']; ?></td>
              <td><?php echo $t['prazo']; ?></td>
              <td><?php echo formatStatus($t['status']); ?></td>
              <td>
                <a href="enviar_tarefa.php?atividade=<?php echo urlencode($t['atividade']); ?>" class="btn btn-primary btn-sm">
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

<!-- 🧠 FILTRO com JAVASCRIPT pra ficar em tempo real -->
<script>
const searchInput = document.getElementById("searchInput");
const statusFilter = document.getElementById("statusFilter");
const rows = document.querySelectorAll("#tarefasTable tr");

function filtrar() {
  const busca = searchInput.value.toLowerCase();
  const filtroStatus = statusFilter.value;

  rows.forEach(row => {
    const disciplina = row.getAttribute("data-disciplina");

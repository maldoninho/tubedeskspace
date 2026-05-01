<?php
$pageTitle = 'Painel — ' . config('app.name');
ob_start();
?>
<h1 class="page-title">Painel</h1>
<p class="page-subtitle">Bem-vindo, <?= e($user['name']) ?></p>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem;margin:2rem 0">
  <div class="card">
    <div class="stat-label">Créditos</div>
    <div class="stat-value stat-accent"><?= (int)($wallet['balance'] ?? 0) ?></div>
    <div class="stat-delta">Saldo disponível</div>
  </div>
  <div class="card">
    <div class="stat-label">Plano</div>
    <div class="stat-value"><?= e($wallet['plan'] ?? 'Free') ?></div>
  </div>
</div>

<?php
$activeModules = array_filter($modules, fn($m) => ($m['status'] ?? 'inactive') === 'active');
if (empty($activeModules)): ?>
  <div class="alert alert-warning">
    Nenhum módulo ativo no momento.
    <?php if (!empty($isAdmin)): ?>
      <a href="<?= url('/admin/modulos') ?>">Ativar módulos</a>
    <?php endif; ?>
  </div>
<?php else: ?>
  <h2 class="section-title">Módulos ativos</h2>
  <div class="tool-grid">
    <?php foreach ($activeModules as $mod): ?>
      <a href="<?= url('/' . strtolower($mod['id'])) ?>" class="tool-card">
        <div class="tool-icon"><?= e(strtoupper(substr($mod['id'], 0, 1))) ?></div>
        <div class="tool-name"><?= e($mod['name']) ?></div>
        <div class="tool-cost">v<?= e($mod['version'] ?? '1.0') ?></div>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/app.php');
?>

<?php
$pageTitle = 'Módulos — Admin';
ob_start();
?>
<h1 class="page-title">Gerenciar Módulos</h1>
<p class="page-subtitle">Ative, desative ou coloque em manutenção</p>

<div style="margin-top:2rem">
<?php if (empty($modules)): ?>
  <div class="alert alert-warning">Nenhum módulo em <code>modules/</code></div>
<?php else: ?>
  <table>
    <thead>
      <tr><th>ID</th><th>Nome</th><th>Versão</th><th>Status</th><th>Ações</th></tr>
    </thead>
    <tbody>
    <?php foreach ($modules as $mod): ?>
      <tr>
        <td><code><?= e($mod['id']) ?></code></td>
        <td><?= e($mod['name']) ?></td>
        <td><?= e($mod['version'] ?? '1.0') ?></td>
        <td><span class="badge badge-<?= e($mod['status']) ?>"><?= e($mod['status']) ?></span></td>
        <td>
          <form method="POST" action="<?= url('/admin/modulos/alternar') ?>" style="display:inline-flex;gap:.5rem">
            <?= $csrf->field() ?>
            <input type="hidden" name="module_id" value="<?= e($mod['id']) ?>">
            <?php if ($mod['status'] !== 'active'): ?>
              <button type="submit" name="status" value="active" class="btn-primary" style="padding:.35rem .8rem;font-size:.8rem">Ativar</button>
            <?php endif; ?>
            <?php if ($mod['status'] !== 'maintenance'): ?>
              <button type="submit" name="status" value="maintenance" class="btn-secondary" style="padding:.35rem .8rem;font-size:.8rem">Manutenção</button>
            <?php endif; ?>
            <?php if ($mod['status'] !== 'inactive'): ?>
              <button type="submit" name="status" value="inactive" class="btn-danger" style="padding:.35rem .8rem;font-size:.8rem">Desativar</button>
            <?php endif; ?>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
</div>
<?php
$content = ob_get_clean();
include resource_path('views/layouts/app.php');
?>

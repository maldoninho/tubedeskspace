<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?= e($csrf->token()) ?>">
<title><?= e($pageTitle ?? config('app.name')) ?></title>
<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="sidebar-brand-name"><?= e(config('app.name')) ?></div>
      <div class="sidebar-brand-sub"><?= e($user['name'] ?? '') ?></div>
    </div>
    <div class="sidebar-section">Principal</div>
    <a href="<?= url('/painel') ?>" class="nav-item <?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a>

    <?php foreach (glob(base_path('modules/*/module.json')) as $json):
      $mod = json_decode(file_get_contents($json), true);
      $row = \TubeDeskSpace\Infrastructure\Database\Connection::fetch('SELECT status FROM modules WHERE module_id = ?', [$mod['id']]);
      $status = $row['status'] ?? ($mod['status'] ?? 'inactive');
      if ($status !== 'active') continue;
      $navFile = dirname($json) . '/nav.php';
    ?>
      <div class="sidebar-section"><?= e($mod['name']) ?></div>
      <?php if (is_file($navFile)) include $navFile; ?>
    <?php endforeach; ?>

    <?php if (!empty($isAdmin)): ?>
      <div class="sidebar-section">Administração</div>
      <a href="<?= url('/admin/modulos') ?>" class="nav-item <?= ($active ?? '') === 'admin-modules' ? 'active' : '' ?>">Módulos</a>
    <?php endif; ?>

    <div class="sidebar-footer">
      <a href="<?= url('/sair') ?>" style="color:var(--text-dim);font-size:.82rem">Sair</a>
    </div>
  </aside>
  <main class="app-content">
    <?= $content ?>
  </main>
</div>
</body>
</html>

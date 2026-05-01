<?php
declare(strict_types=1);

namespace TubeDeskSpace\Http\Controllers\Admin;

use TubeDeskSpace\Core\Request;
use TubeDeskSpace\Core\Response;
use TubeDeskSpace\Infrastructure\Database\Connection;
use TubeDeskSpace\Infrastructure\Security\SessionGuard;
use TubeDeskSpace\Infrastructure\Security\CsrfToken;

final class ModuleController
{
    public function __construct(
        private SessionGuard $guard,
        private CsrfToken $csrf,
    ) {}

    public function index(Request $request): Response
    {
        $modules = [];
        foreach (glob(base_path('modules/*/module.json')) as $json) {
            $data = json_decode(file_get_contents($json), true);
            $row  = Connection::fetch('SELECT status FROM modules WHERE module_id = ?', [$data['id']]);
            $data['status'] = $row['status'] ?? ($data['status'] ?? 'inactive');
            $modules[] = $data;
        }

        return Response::html(view('admin.modules', [
            'user'    => $this->guard->user(),
            'modules' => $modules,
            'csrf'    => $this->csrf,
            'active'  => 'admin-modules',
            'isAdmin' => true,
        ]));
    }

    public function toggle(Request $request): Response
    {
        $id     = (string) $request->input('module_id', '');
        $status = (string) $request->input('status', 'inactive');
        if (!in_array($status, ['active', 'inactive', 'maintenance'], true)) {
            return Response::html('<h1>400 — Status inválido</h1>', 400);
        }
        Connection::query(
            "INSERT INTO modules (module_id, status, updated_by) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE status = VALUES(status), updated_by = VALUES(updated_by)",
            [$id, $status, $this->guard->id()]
        );
        return Response::redirect(url('/admin/modulos'));
    }
}

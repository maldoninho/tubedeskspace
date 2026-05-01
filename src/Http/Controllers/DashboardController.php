<?php
declare(strict_types=1);

namespace TubeDeskSpace\Http\Controllers;

use TubeDeskSpace\Core\Request;
use TubeDeskSpace\Core\Response;
use TubeDeskSpace\Infrastructure\Database\Connection;
use TubeDeskSpace\Infrastructure\Security\SessionGuard;
use TubeDeskSpace\Infrastructure\Security\CsrfToken;

final class DashboardController
{
    public function __construct(
        private SessionGuard $guard,
        private CsrfToken $csrf,
    ) {}

    public function index(Request $request): Response
    {
        $user   = $this->guard->user();
        $wallet = Connection::fetch(
            'SELECT w.balance, p.name AS plan FROM wallets w
             JOIN plans p ON p.id = w.plan_id WHERE w.user_id = ?',
            [$user['id']]
        );

        $modules = [];
        foreach (glob(base_path('modules/*/module.json')) as $json) {
            $data = json_decode(file_get_contents($json), true);
            $row  = Connection::fetch('SELECT status FROM modules WHERE module_id = ?', [$data['id']]);
            $data['status'] = $row['status'] ?? ($data['status'] ?? 'inactive');
            $modules[] = $data;
        }

        return Response::html(view('dashboard.index', [
            'user'    => $user,
            'wallet'  => $wallet,
            'modules' => $modules,
            'csrf'    => $this->csrf,
            'active'  => 'dashboard',
            'isAdmin' => $this->guard->isAdmin(),
        ]));
    }
}

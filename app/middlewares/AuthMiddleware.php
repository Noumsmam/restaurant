<?php
namespace app\middlewares;

use flight\Engine;

class AuthMiddleware {
    private Engine $app;
    private array $roles;

    public function __construct(Engine $app, array $roles = []) {
        $this->app = $app;
        $this->roles = $roles;
    }

    public function before() {
        session_start();
        if (!isset($_SESSION['user'])) {
            $this->app->redirect('/');
        }

        if (!empty($this->roles) && !in_array($_SESSION['user']['id_role'], $this->roles)) {
            $page = $this->app->view()->fetch('erreurs/permission');
            $this->app->halt(403, $page);
        }
    }
}
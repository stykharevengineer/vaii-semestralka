<?php

namespace App\Core;

use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;

abstract class AppController extends BaseController
{
    protected function isAdmin(): bool
    {
        return $this->user->isLoggedIn() && $this->user->getRole() === User::ROLE_ADMIN;
    }

    protected function requireLogin(Request $request): bool
    {
        if ($this->user->isLoggedIn()) {
            return true;
        }
        if (!$request->isPost()) {
            $this->app->getSession()->set('returnUrl', $request->server('REQUEST_URI'));
        }
        return false;
    }
}

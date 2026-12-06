<?php

namespace App\Controllers;

use App\Configuration;
use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AuthController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return match ($action) {
            'index', 'login', 'register' => true,
            'logout' => $this->user->isLoggedIn(),
            default => false,
        };
    }

    public function index(Request $request): Response
    {
        return $this->redirect(Configuration::LOGIN_URL);
    }

    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $message = null;
        $login = trim((string)$request->post('login'));

        if ($request->isPost()) {
            $logged = $this->app->getAuthenticator()->login($login, (string)$request->post('password'));
            if ($logged) {
                $session = $this->app->getSession();
                $returnUrl = $session->get('returnUrl');
                $session->remove('returnUrl');
                return $this->redirect($returnUrl ?? $this->url('record.index'));
            }
            $message = 'Nesprávne prihlasovacie meno alebo heslo.';
        }

        return $this->html(compact('message', 'login'));
    }

    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('home.index'));
        }

        $errors = [];
        $login = trim((string)$request->post('login'));

        if ($request->isPost()) {
            $password = (string)$request->post('password');

            if (!preg_match('/^[a-zA-Z0-9_]{3,50}$/', $login)) {
                $errors[] = 'Prihlasovacie meno musí mať 3 až 50 znakov a môže obsahovať len písmená bez diakritiky, číslice a podčiarnik.';
            } elseif (User::getCount('`login` = ?', [$login]) > 0) {
                $errors[] = 'Používateľ s týmto menom už existuje.';
            }
            if (mb_strlen($password) < 8) {
                $errors[] = 'Heslo musí mať aspoň 8 znakov.';
            } elseif ($password !== $request->post('password2')) {
                $errors[] = 'Heslá sa nezhodujú.';
            }

            if (count($errors) === 0) {
                $user = new User();
                $user->setLogin($login);
                $user->setPassword(password_hash($password, PASSWORD_DEFAULT));
                $user->setRole(User::ROLE_USER);
                $user->save();

                $this->app->getAuthenticator()->login($login, $password);
                return $this->redirect($this->url('record.index'));
            }
        }

        return $this->html(compact('errors', 'login'));
    }

    public function logout(Request $request): Response
    {
        $this->app->getAuthenticator()->logout();
        return $this->redirect($this->url('home.index'));
    }
}

<?php

namespace App\Controllers;

use App\Models\User;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AuthController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (!in_array($action, ['index', 'login', 'register', 'logout'], true)) {
            throw new HttpException(404);
        }
        if (!$request->isGet() && !$request->isPost()) {
            throw new HttpException(405);
        }
        if ($request->isPost()) {
            $token = $request->post('token');
            if (!is_string($token) || !hash_equals($this->formToken(), $token)) {
                throw new HttpException(403);
            }
        }
        return true;
    }

    public function index(Request $request): Response
    {
        return $this->redirect($this->url('auth.login'));
    }

    public function login(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('product.index'))->setStatusCode(303);
        }

        $username = '';
        $error = '';
        if ($request->isPost()) {
            $username = trim($this->postText($request, 'username'));
            $password = $this->postText($request, 'password');
            if ($username !== '' && $password !== '' && strlen($password) <= 72
                && $this->app->getAuthenticator()->login($username, $password)) {
                // Po prihlásení zmeníme ID session, aby sa nedalo použiť pôvodné ID.
                session_regenerate_id(true);
                $this->app->getSession()->remove('auth_form_token');
                return $this->redirect($this->url('product.index'))->setStatusCode(303);
            }
            $error = 'Nesprávne prihlasovacie meno alebo heslo.';
        }

        return $this->html([
            'username' => $username,
            'error' => $error,
            'registered' => $request->isGet() && $request->get('registered') === '1',
            'token' => $this->formToken(),
        ]);
    }

    public function register(Request $request): Response
    {
        if ($this->user->isLoggedIn()) {
            return $this->redirect($this->url('product.index'))->setStatusCode(303);
        }

        $username = '';
        $errors = [];
        if ($request->isPost()) {
            $username = trim($this->postText($request, 'username'));
            $password = $this->postText($request, 'password');
            $confirmation = $this->postText($request, 'passwordConfirm');
            if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/D', $username)) {
                $errors[] = 'Meno musí mať 3 až 30 znakov: písmená bez diakritiky, čísla alebo podčiarkovník.';
            } elseif (User::findByUsername($username) !== null) {
                $errors[] = 'Toto prihlasovacie meno je už obsadené.';
            }
            if (!preg_match('/^.{8,}$/us', $password) || strlen($password) > 72 || str_contains($password, "\0")) {
                $errors[] = 'Heslo musí mať aspoň 8 znakov a najviac 72 bajtov (písmená s diakritikou zaberajú viac bajtov).';
            }
            if ($password !== $confirmation) {
                $errors[] = 'Zadané heslá sa nezhodujú.';
            }

            if (!$errors) {
                $account = new User();
                $account->username = $username;
                $account->passwordHash = password_hash($password, PASSWORD_DEFAULT);
                $account->role = 'customer'; // Rolu nikdy nepreberáme z formulára.
                try {
                    $account->save();
                    return $this->redirect($this->url('auth.login', ['registered' => 1]))->setStatusCode(303);
                } catch (\Exception $error) {
                    // Unikátny index chráni meno aj pri dvoch súčasných registráciách.
                    $cause = $error->getPrevious();
                    if (!$cause instanceof \PDOException || ($cause->errorInfo[1] ?? null) !== 1062) {
                        throw $error;
                    }
                    $errors[] = 'Toto prihlasovacie meno je už obsadené.';
                }
            }
        }

        return $this->html(['username' => $username, 'errors' => $errors, 'token' => $this->formToken()]);
    }

    // GET zobrazí potvrdenie, odhlásenie vykoná až POST s platným tokenom.
    public function logout(Request $request): Response
    {
        if (!$this->user->isLoggedIn()) {
            return $this->redirect($this->url('auth.login'))->setStatusCode(303);
        }
        if ($request->isPost()) {
            $this->app->getAuthenticator()->logout();
            return $this->redirect($this->url('home.index'))->setStatusCode(303);
        }
        return $this->html(['token' => $this->formToken()]);
    }

    private function postText(Request $request, string $field): string
    {
        $value = $request->post($field);
        return is_string($value) ? $value : '';
    }

    private function formToken(): string
    {
        $session = $this->app->getSession();
        if (!$session->hasKey('auth_form_token')) {
            $session->set('auth_form_token', bin2hex(random_bytes(32)));
        }
        return $session->get('auth_form_token');
    }
}

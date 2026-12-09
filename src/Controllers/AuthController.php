<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\TicketModel;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Input;
use App\Support\Url;
use App\Support\View;

final class AuthController
{
    public function register(): void
    {
        if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
            http_response_code(405);
            header('Allow: GET, POST');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $username = trim(Input::postString('username'));
            $email = trim(Input::postString('email'));
            $password = Input::postString('password');
            $role = Input::postString('role', 'attendee');
            $errors = [];
            $model = new UserModel();
            if (strlen($username) < 3 || strlen($username) > 50) $errors['username'] = 'Username must be 3–50 characters.';
            if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) $errors['email'] = 'Enter a valid email address.';
            if (strlen($password) < 8) $errors['password'] = 'Password must be at least 8 characters.';
            if (!in_array($role, ['attendee', 'organizer'], true)) $errors['role'] = 'Invalid role.';
            $usernameExists = strlen($username) >= 3 && strlen($username) <= 50
                && $model->usernameExists($username);
            $emailExists = filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($email) <= 255
                && $model->emailExists($email);
            if ($usernameExists) $errors['username'] = 'This username is already registered. Please choose another username.';
            if ($emailExists) $errors['email'] = 'An account with this email already exists. Please use another email or log in.';
            if ($errors) {
                $old = compact('username', 'email', 'role');
                if ($usernameExists) $old['username'] = '';
                if ($emailExists) $old['email'] = '';
                View::render('auth/register', ['errors' => $errors, 'old' => $old]);
                return;
            }
            $id = $model->create(compact('username', 'email', 'password', 'role'));
            Auth::login($model->find($id));
            Auth::flash('success', 'Registration successful. Welcome!');
            $destination = $role === 'attendee' ? 'events' : 'dashboard';
            header('Location: ' . Url::route($destination));
            exit;
        }
        View::render('auth/register', ['errors' => [], 'old' => []]);
    }

    public function login(): void
    {
        if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
            http_response_code(405);
            header('Allow: GET, POST');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::verify();
            $email = trim(Input::postString('email'));
            $password = Input::postString('password');
            $errors = [];
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
                $errors['email'] = 'Enter a valid email address.';
            }
            if ($password === '') {
                $errors['password'] = 'Enter your password.';
            }
            if ($errors) {
                http_response_code(422);
                View::render('auth/login', ['errors' => $errors]);
                return;
            }
            $model = new UserModel();
            $user = $model->findByEmail($email);
            if (!$user) {
                View::render('auth/login', [
                    'errors' => ['login' => 'No account was found with this email. Please register first.'],
                ]);
                return;
            }
            if (!password_verify($password, $user['password_hash'])) {
                View::render('auth/login', ['errors' => ['login' => 'Invalid email or password.']]);
                return;
            }
            Auth::login($user);
            Auth::flash('success', 'Logged in successfully.');
            $destination = $user['role'] === 'attendee'
                && !(new TicketModel())->hasActiveTicketForAttendee((int) $user['user_id'])
                ? 'events'
                : 'dashboard';
            header('Location: ' . Url::route($destination));
            exit;
        }
        View::render('auth/login', ['errors' => []]);
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }
        Csrf::verify();
        Auth::logout();
        header('Location: ' . Url::route('home'));
        exit;
    }
}

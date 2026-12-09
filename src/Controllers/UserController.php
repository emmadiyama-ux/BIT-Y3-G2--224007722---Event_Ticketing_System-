<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\UserModel;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Input;
use App\Support\Url;
use App\Support\View;

final class UserController
{
    public function index(): void
    {
        Auth::requireRole('admin');
        View::render('users/index', ['users' => (new UserModel())->all()]);
    }

    public function create(): void
    {
        Auth::requireRole('admin');
        View::render('users/form', ['user' => null, 'errors' => [], 'action' => 'user/store']);
    }

    public function store(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . Url::route('users'));
            exit;
        }
        Csrf::verify();
        $data = $this->validatedData(true);
        if (isset($data['errors'])) {
            View::render('users/form', ['user' => $data['old'], 'errors' => $data['errors'], 'action' => 'user/store']);
            return;
        }
        (new UserModel())->create($data);
        Auth::flash('success', 'User created.');
        header('Location: ' . Url::route('users'));
        exit;
    }

    public function edit(): void
    {
        Auth::requireRole('admin');
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $user = $id ? (new UserModel())->find((int) $id) : null;
        if (!$user) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        View::render('users/form', ['user' => $user, 'errors' => [], 'action' => 'user/update']);
    }

    public function update(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }
        Csrf::verify();
        $id = Input::postInt('user_id');
        $model = new UserModel();
        if (!$model->find($id)) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        $data = $this->validatedData(false, $id);
        if (isset($data['errors'])) {
            $data['old']['user_id'] = $id;
            View::render('users/form', ['user' => $data['old'], 'errors' => $data['errors'], 'action' => 'user/update']);
            return;
        }
        $model->update($id, $data);
        Auth::flash('success', 'User updated.');
        header('Location: ' . Url::route('users'));
        exit;
    }

    public function delete(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }
        Csrf::verify();
        $id = Input::postInt('user_id');
        if ($id === Auth::id()) {
            Auth::flash('error', 'You cannot delete your own account.');
        } else {
            try {
                $deleted = (new UserModel())->delete($id);
                Auth::flash($deleted ? 'success' : 'error', $deleted ? 'User deleted.' : 'User not found.');
            } catch (\PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                error_log($e->getMessage());
                Auth::flash('error', 'User could not be deleted because of related records.');
            }
        }
        header('Location: ' . Url::route('users'));
        exit;
    }

    public function verifyAttendee(): void
    {
        Auth::requireRole('admin');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }
        Csrf::verify();
        $id = Input::postInt('user_id');
        $verified = (new UserModel())->verifyAttendee($id);
        Auth::flash(
            $verified ? 'success' : 'error',
            $verified ? 'Attendee account verified.' : 'Unverified attendee account not found.'
        );
        header('Location: ' . Url::route('users'));
        exit;
    }

    private function validatedData(bool $creating, ?int $except = null): array
    {
        $username = trim(Input::postString('username'));
        $email = trim(Input::postString('email'));
        $password = Input::postString('password');
        $role = Input::postString('role', 'attendee');
        $model = new UserModel();
        $errors = [];
        if (strlen($username) < 3 || strlen($username) > 50) $errors['username'] = 'Username must be 3–50 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) $errors['email'] = 'Enter a valid email address.';
        if ($creating && strlen($password) < 8) $errors['password'] = 'Password must be at least 8 characters.';
        if (!$creating && $password !== '' && strlen($password) < 8) $errors['password'] = 'Password must be at least 8 characters.';
        if (!in_array($role, ['admin', 'organizer', 'attendee'], true)) $errors['role'] = 'Invalid role.';
        if ($model->usernameExists($username, $except)) $errors['username'] = 'Username is already in use.';
        if ($model->emailExists($email, $except)) $errors['email'] = 'Email is already registered.';
        if ($errors) return ['errors' => $errors, 'old' => compact('username', 'email', 'role')];
        return ['username' => $username, 'email' => $email, 'password' => $password, 'role' => $role];
    }
}

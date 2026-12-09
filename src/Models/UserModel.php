<?php
declare(strict_types=1);

namespace App\Models;

use App\Support\Database;
use PDO;

final class UserModel
{
    public function findByEmail(string $email): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare('SELECT user_id, username, email, role, is_verified, created_at FROM users WHERE user_id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function all(): array
    {
        return Database::connection()->query('SELECT user_id, username, email, role, is_verified, created_at FROM users ORDER BY created_at DESC')->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :password_hash, :role)'
        );
        $stmt->execute([
            'username' => $data['username'],
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role' => $data['role'],
        ]);
        return (int) Database::connection()->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        if (!empty($data['password'])) {
            $stmt = Database::connection()->prepare(
                'UPDATE users SET username=:username, email=:email, role=:role, password_hash=:password_hash WHERE user_id=:id'
            );
            $stmt->execute([
                'username' => $data['username'], 'email' => $data['email'], 'role' => $data['role'],
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT), 'id' => $id,
            ]);
            return;
        }
        $stmt = Database::connection()->prepare(
            'UPDATE users SET username=:username, email=:email, role=:role WHERE user_id=:id'
        );
        $stmt->execute(['username' => $data['username'], 'email' => $data['email'], 'role' => $data['role'], 'id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = Database::connection()->prepare('DELETE FROM users WHERE user_id=:id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() === 1;
    }

    public function verifyAttendee(int $id): bool
    {
        $stmt = Database::connection()->prepare(
            "UPDATE users SET is_verified=1
             WHERE user_id=:id AND role='attendee' AND is_verified=0"
        );
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() === 1;
    }

    public function usernameExists(string $username, ?int $except = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE username=:username';
        $params = ['username' => $username];
        if ($except !== null) {
            $sql .= ' AND user_id<>:id';
            $params['id'] = $except;
        }
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function emailExists(string $email, ?int $except = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM users WHERE email=:email';
        $params = ['email' => $email];
        if ($except !== null) {
            $sql .= ' AND user_id<>:id';
            $params['id'] = $except;
        }
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn() > 0;
    }
}

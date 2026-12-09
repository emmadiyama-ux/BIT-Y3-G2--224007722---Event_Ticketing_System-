<?php
declare(strict_types=1);

namespace App\Models;

use App\Support\Database;

final class EventModel
{
    public function all(?string $search = null): array
    {
        if ($search) {
            $stmt = Database::connection()->prepare(
                'SELECT e.*, u.username AS organizer_name,
                LEAST(
                    COALESCE(e.ticket_price,e.vip_price,e.vvip_price),
                    COALESCE(e.vip_price,e.ticket_price,e.vvip_price),
                    COALESCE(e.vvip_price,e.ticket_price,e.vip_price)
                ) AS starting_price,
                (SELECT COUNT(*) FROM tickets t WHERE t.event_id=e.event_id AND t.status<>\'cancelled\') AS ticket_count
                FROM events e JOIN users u ON u.user_id=e.organizer_id
                WHERE e.event_date >= NOW()
                  AND (e.title LIKE :search_title OR e.venue LIKE :search_venue)
                ORDER BY e.event_date ASC'
            );
            $stmt->execute([
                'search_title' => '%' . $search . '%',
                'search_venue' => '%' . $search . '%',
            ]);
            return $stmt->fetchAll();
        }
        return Database::connection()->query(
            'SELECT e.*, u.username AS organizer_name,
             LEAST(
                 COALESCE(e.ticket_price,e.vip_price,e.vvip_price),
                 COALESCE(e.vip_price,e.ticket_price,e.vvip_price),
                 COALESCE(e.vvip_price,e.ticket_price,e.vip_price)
             ) AS starting_price,
             (SELECT COUNT(*) FROM tickets t WHERE t.event_id=e.event_id AND t.status<>\'cancelled\') AS ticket_count
             FROM events e JOIN users u ON u.user_id=e.organizer_id
             WHERE e.event_date >= NOW() ORDER BY e.event_date ASC'
        )->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT e.*, u.username AS organizer_name,
             LEAST(
                 COALESCE(e.ticket_price,e.vip_price,e.vvip_price),
                 COALESCE(e.vip_price,e.ticket_price,e.vvip_price),
                 COALESCE(e.vvip_price,e.ticket_price,e.vip_price)
             ) AS starting_price,
             (SELECT COUNT(*) FROM tickets t WHERE t.event_id=e.event_id AND t.status<>\'cancelled\') AS ticket_count
             FROM events e JOIN users u ON u.user_id=e.organizer_id WHERE e.event_id=:id'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function allForPricing(): array
    {
        return Database::connection()->query(
            'SELECT e.event_id,e.title,e.event_date,e.ticket_price,e.vip_price,e.vvip_price,
                    u.username AS organizer_name
             FROM events e JOIN users u ON u.user_id=e.organizer_id
             ORDER BY e.event_date ASC'
        )->fetchAll();
    }

    public function allForOrganizer(int $organizerId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT e.event_id,e.title,e.venue,e.event_date,e.capacity,e.ticket_price,e.vip_price,e.vvip_price,
                    LEAST(
                        COALESCE(e.ticket_price,e.vip_price,e.vvip_price),
                        COALESCE(e.vip_price,e.ticket_price,e.vvip_price),
                        COALESCE(e.vvip_price,e.ticket_price,e.vip_price)
                    ) AS starting_price,
                    (SELECT COUNT(*) FROM tickets t WHERE t.event_id=e.event_id AND t.status<>\'cancelled\') AS ticket_count
             FROM events e
             WHERE e.organizer_id=:organizer_id
             ORDER BY e.event_date DESC'
        );
        $stmt->execute(['organizer_id' => $organizerId]);
        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO events (organizer_id,title,venue,event_date,capacity,ticket_price,vip_price,vvip_price)
             VALUES (:organizer_id,:title,:venue,:event_date,:capacity,:ticket_price,:vip_price,:vvip_price)'
        );
        $stmt->execute($data);
        return (int) Database::connection()->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $lock = $pdo->prepare('SELECT event_id FROM events WHERE event_id=:id FOR UPDATE');
            $lock->execute(['id' => $id]);
            if (!$lock->fetch()) {
                throw new \DomainException('Event not found.');
            }

            $soldStmt = $pdo->prepare(
                "SELECT COUNT(*) FROM tickets WHERE event_id=:id AND status<>'cancelled'"
            );
            $soldStmt->execute(['id' => $id]);
            if ((int) $data['capacity'] < (int) $soldStmt->fetchColumn()) {
                throw new \DomainException('Capacity cannot be lower than tickets already sold.');
            }

            $stmt = $pdo->prepare(
                'UPDATE events SET title=:title,venue=:venue,event_date=:event_date,capacity=:capacity,
                 ticket_price=:ticket_price,vip_price=:vip_price,vvip_price=:vvip_price
                 WHERE event_id=:event_id'
            );
            $data['event_id'] = $id;
            $stmt->execute($data);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function updatePrices(int $id, array $prices): void
    {
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $lock = $pdo->prepare('SELECT event_id FROM events WHERE event_id=:id FOR UPDATE');
            $lock->execute(['id' => $id]);
            if (!$lock->fetch()) {
                throw new \DomainException('Event not found.');
            }

            $stmt = $pdo->prepare(
                'UPDATE events SET ticket_price=:ticket_price,vip_price=:vip_price,vvip_price=:vvip_price
                 WHERE event_id=:event_id'
            );
            $stmt->execute([
                'ticket_price' => $prices['ticket_price'],
                'vip_price' => $prices['vip_price'],
                'vvip_price' => $prices['vvip_price'],
                'event_id' => $id,
            ]);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        $stmt = Database::connection()->prepare('DELETE FROM events WHERE event_id=:id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() === 1;
    }
}

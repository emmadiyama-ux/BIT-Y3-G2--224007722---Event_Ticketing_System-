<?php
declare(strict_types=1);

namespace App\Models;

use App\Support\Database;
use App\Support\TicketTier;
final class TicketModel
{
    public function hasActiveTicketForAttendee(int $attendeeUserId): bool
    {
        $stmt = Database::connection()->prepare(
            "SELECT 1 FROM tickets
             WHERE attendee_user_id=:attendee_user_id
               AND status IN ('reserved','checked_in')
             LIMIT 1"
        );
        $stmt->execute(['attendee_user_id' => $attendeeUserId]);
        return $stmt->fetchColumn() !== false;
    }

    public function create(int $eventId, int $attendeeUserId, string $name, string $email, string $ticketType): int
    {
        $tier = TicketTier::get($ticketType);
        if (!$tier) {
            throw new \DomainException('Choose a valid ticket type.');
        }

        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $countStmt = $pdo->prepare(
                'SELECT e.capacity, e.ticket_price, e.vip_price, e.vvip_price,
                 (SELECT COUNT(*) FROM tickets t WHERE t.event_id=e.event_id AND t.status<>\'cancelled\') AS sold
                 FROM events e WHERE e.event_id=:id AND e.event_date>NOW() FOR UPDATE'
            );
            $countStmt->execute(['id' => $eventId]);
            $event = $countStmt->fetch();
            if (!$event || (int) $event['sold'] >= (int) $event['capacity']) {
                throw new \DomainException('This event is sold out or unavailable.');
            }
            if ($event[$tier['price_column']] === null) {
                throw new \DomainException('This ticket type is not available until its price is configured.');
            }
            $code = 'TKT-' . strtoupper(bin2hex(random_bytes(8)));
            $stmt = $pdo->prepare(
                'INSERT INTO tickets (event_id,attendee_user_id,ticket_type,attendee_name,attendee_email,ticket_code,status)
                 VALUES (:event_id,:attendee_user_id,:ticket_type,:name,:email,:code,\'reserved\')'
            );
            $stmt->execute([
                'event_id' => $eventId, 'attendee_user_id' => $attendeeUserId, 'ticket_type' => $ticketType,
                'name' => $name, 'email' => $email,
                'code' => $code,
            ]);
            $ticketId = (int) $pdo->lastInsertId();
            $pdo->commit();
            return $ticketId;
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function all(): array
    {
        return Database::connection()->query(
            'SELECT t.*, e.title,e.venue,e.event_date
             FROM tickets t JOIN events e ON e.event_id=t.event_id
             ORDER BY t.created_at DESC'
        )->fetchAll();
    }

    public function allForOrganizer(int $organizerId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT t.*,e.title,e.venue,e.event_date
             FROM tickets t JOIN events e ON e.event_id=t.event_id
             WHERE e.organizer_id=:organizer_id ORDER BY t.created_at DESC'
        );
        $stmt->execute(['organizer_id' => $organizerId]);
        return $stmt->fetchAll();
    }

    public function allForAttendee(int $attendeeUserId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT t.*,e.title,e.venue,e.event_date
             FROM tickets t JOIN events e ON e.event_id=t.event_id
             WHERE t.attendee_user_id=:attendee_user_id ORDER BY t.created_at DESC'
        );
        $stmt->execute(['attendee_user_id' => $attendeeUserId]);
        return $stmt->fetchAll();
    }

    public function forEvent(int $eventId): array
    {
        $stmt = Database::connection()->prepare(
            'SELECT t.* FROM tickets t
             WHERE t.event_id=:event_id ORDER BY t.ticket_id DESC'
        );
        $stmt->execute(['event_id' => $eventId]);
        return $stmt->fetchAll();
    }

    public function ticketHoldersForPurchaser(int $eventId, int $attendeeUserId): ?array
    {
        $stmt = Database::connection()->prepare(
            "SELECT t.attendee_name,t.ticket_type
             FROM tickets t
             WHERE t.event_id=:event_id AND t.status IN ('reserved','checked_in')
               AND EXISTS (
                   SELECT 1 FROM tickets own_ticket
                   WHERE own_ticket.event_id=:owned_event_id
                     AND own_ticket.attendee_user_id=:attendee_user_id
                     AND own_ticket.status IN ('reserved','checked_in')
               )
             ORDER BY t.created_at ASC,t.ticket_id ASC"
        );
        $stmt->execute([
            'event_id' => $eventId,
            'owned_event_id' => $eventId,
            'attendee_user_id' => $attendeeUserId,
        ]);
        $attendees = $stmt->fetchAll();
        return $attendees ?: null;
    }

    public function findByCode(string $code): ?array
    {
        $stmt = Database::connection()->prepare(
            'SELECT t.*,e.title,e.venue,e.event_date FROM tickets t JOIN events e ON e.event_id=t.event_id
             WHERE t.ticket_code=:code'
        );
        $stmt->execute(['code' => $code]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function checkIn(int $ticketId, int $organizerId): bool
    {
        $stmt = Database::connection()->prepare(
            "UPDATE tickets t JOIN events e ON e.event_id=t.event_id
             SET t.status='checked_in'
             WHERE t.ticket_id=:id AND t.status='reserved' AND e.organizer_id=:organizer_id"
        );
        $stmt->execute(['id' => $ticketId, 'organizer_id' => $organizerId]);
        return $stmt->rowCount() === 1;
    }

}

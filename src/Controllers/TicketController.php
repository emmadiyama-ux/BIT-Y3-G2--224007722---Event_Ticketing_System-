<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\TicketModel;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Input;
use App\Support\TicketTier;
use App\Support\Url;
use App\Support\View;

final class TicketController
{
    public function purchase(): void
    {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }
        Csrf::verify();
        $eventId = Input::postInt('event_id');
        $name = trim(Input::postString('attendee_name'));
        $ticketType = Input::postString('ticket_type');
        $email = (string) Auth::user()['email'];
        $errors = [];
        if (strlen($name) < 2 || strlen($name) > 100) $errors['attendee_name'] = 'Attendee name must be 2–100 characters.';
        $event = (new EventModel())->find($eventId);
        if (!$event) $errors['event'] = 'Event not found.';
        $tier = TicketTier::get($ticketType);
        if (!$tier) {
            $errors['ticket_type'] = 'Choose a ticket type.';
        } elseif ($event && $event[$tier['price_column']] === null) {
            $errors['ticket_type'] = 'This ticket type is not available yet. Please contact the organizer.';
        }
        if ($errors) {
            if (!$event) {
                http_response_code(404);
                View::render('errors/404');
                return;
            }
            http_response_code(422);
            View::render('events/show', ['event' => $event, 'errors' => $errors, 'old' => [
                'name' => $name,
                'email' => (string) Auth::user()['email'],
                'ticket_type' => $ticketType,
            ]]);
            return;
        }
        try {
            $ticketId = (new TicketModel())->create(
                $eventId,
                (int) Auth::id(),
                $name,
                (string) Auth::user()['email'],
                $ticketType
            );
            Auth::flash('success', 'Your ticket is reserved.');
            header('Location: ' . Url::route('tickets'));
            exit;
        } catch (\DomainException $e) {
            http_response_code(422);
            View::render('events/show', ['event' => $event, 'errors' => ['event' => $e->getMessage()], 'old' => [
                'name' => $name,
                'email' => (string) Auth::user()['email'],
                'ticket_type' => $ticketType,
            ]]);
        }
    }

    public function index(): void
    {
        Auth::requireLogin();
        $model = new TicketModel();
        $tickets = match (Auth::role()) {
            'admin' => $model->all(),
            'organizer' => $model->allForOrganizer((int) Auth::id()),
            default => $model->allForAttendee((int) Auth::id()),
        };
        View::render('tickets/index', ['tickets' => $tickets]);
    }

    public function checkin(): void
    {
        Auth::requireRole('organizer');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit;
        }
        Csrf::verify();
        $ticketId = Input::postInt('ticket_id');
        $tickets = new TicketModel();
        $ok = $tickets->checkIn($ticketId, (int) Auth::id());
        Auth::flash($ok ? 'success' : 'error', $ok ? 'Ticket checked in.' : 'Ticket could not be checked in.');
        header('Location: ' . Url::route('tickets'));
        exit;
    }
}

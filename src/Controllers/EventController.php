<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\TicketModel;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Input;
use App\Support\Url;
use App\Support\View;

final class EventController
{
    public function index(): void
    {
        $search = trim(Input::getString('q'));
        if (Input::getString('r', 'home') === 'home') {
            View::render('home/index');
            return;
        }
        View::render('events/index', ['events' => (new EventModel())->all($search ?: null), 'search' => $search]);
    }

    public function show(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $event = $id ? (new EventModel())->find((int) $id) : null;
        if (!$event) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        $ticketHolders = Auth::check()
            ? (new TicketModel())->ticketHoldersForPurchaser((int) $event['event_id'], (int) Auth::id())
            : null;
        View::render('events/show', ['event' => $event, 'ticketHolders' => $ticketHolders]);
    }

    public function create(): void
    {
        Auth::requireRole('organizer');
        View::render('events/form', ['event' => null, 'errors' => [], 'action' => 'event/store']);
    }

    public function store(): void
    {
        Auth::requireRole('organizer');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . Url::route('event/create'));
            exit;
        }
        Csrf::verify();
        $data = $this->validatedData();
        if (isset($data['errors'])) {
            View::render('events/form', ['event' => $data['old'], 'errors' => $data['errors'], 'action' => 'event/store']);
            return;
        }
        $data['organizer_id'] = Auth::id();
        $data['ticket_price'] = '5000.00';
        $data['vip_price'] = '10000.00';
        $data['vvip_price'] = '20000.00';
        $id = (new EventModel())->create($data);
        Auth::flash('success', 'Event created successfully.');
        header('Location: ' . Url::route('event', ['id' => $id]));
        exit;
    }

    public function edit(): void
    {
        Auth::requireRole('organizer');
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $event = $id ? (new EventModel())->find((int) $id) : null;
        if (!$event || (int) $event['organizer_id'] !== Auth::id()) {
            http_response_code(403);
            View::render('errors/403');
            return;
        }
        View::render('events/form', ['event' => $event, 'errors' => [], 'action' => 'event/update']);
    }

    public function update(): void
    {
        Auth::requireRole('organizer');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }
        Csrf::verify();
        $id = Input::postInt('event_id');
        $model = new EventModel();
        $event = $model->find($id);
        if (!$event || (int) $event['organizer_id'] !== Auth::id()) {
            http_response_code(403);
            View::render('errors/403');
            return;
        }
        $data = $this->validatedData((int) $event['ticket_count']);
        if (isset($data['errors'])) {
            $data['old']['event_id'] = $id;
            View::render('events/form', ['event' => $data['old'], 'errors' => $data['errors'], 'action' => 'event/update']);
            return;
        }
        $data['ticket_price'] = $event['ticket_price'];
        $data['vip_price'] = $event['vip_price'];
        $data['vvip_price'] = $event['vvip_price'];
        try {
            $model->update($id, $data);
        } catch (\DomainException $e) {
            http_response_code(422);
            $data['event_id'] = $id;
            View::render('events/form', [
                'event' => array_merge($event, $data),
                'errors' => ['capacity' => $e->getMessage()],
                'action' => 'event/update',
            ]);
            return;
        }
        Auth::flash('success', 'Event updated successfully.');
        header('Location: ' . Url::route('event', ['id' => $id]));
        exit;
    }

    public function delete(): void
    {
        Auth::requireRole('organizer');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit;
        }
        Csrf::verify();
        $id = Input::postInt('event_id');
        $model = new EventModel();
        $event = $model->find($id);
        if (!$event || (int) $event['organizer_id'] !== Auth::id()) {
            http_response_code(403);
            require __DIR__ . '/../Views/errors/403.php';
            return;
        }
        try {
            $deleted = $model->delete($id);
            Auth::flash($deleted ? 'success' : 'error', $deleted ? 'Event deleted.' : 'Event not found.');
        } catch (\PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            error_log($e->getMessage());
            Auth::flash('error', 'The event could not be deleted because it has related records.');
        }
        header('Location: ' . Url::route('events'));
        exit;
    }

    private function validatedData(int $ticketsSold = 0): array
    {
        $title = trim(Input::postString('title'));
        $venue = trim(Input::postString('venue'));
        $eventDate = trim(Input::postString('event_date'));
        $capacity = filter_var(Input::postString('capacity'), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 4294967295],
        ]);
        $errors = [];
        if (strlen($title) < 3 || strlen($title) > 150) $errors['title'] = 'Title must be 3–150 characters.';
        if (strlen($venue) < 3 || strlen($venue) > 150) $errors['venue'] = 'Venue must be 3–150 characters.';
        $parsedDate = \DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $eventDate);
        $dateErrors = \DateTimeImmutable::getLastErrors();
        if (!$parsedDate
            || $parsedDate->format('Y-m-d\TH:i') !== $eventDate
            || ($dateErrors !== false && ($dateErrors['warning_count'] > 0 || $dateErrors['error_count'] > 0))
            || $parsedDate->getTimestamp() <= time()) {
            $errors['event_date'] = 'Choose a valid future event date and time.';
        }
        if ($capacity === false) $errors['capacity'] = 'Capacity must be a positive integer.';
        if ($capacity !== false && $capacity < $ticketsSold) $errors['capacity'] = 'Capacity cannot be lower than tickets already sold.';
        if ($errors) return ['errors' => $errors, 'old' => [
            'title' => $title, 'venue' => $venue, 'event_date' => $eventDate,
            'capacity' => Input::postString('capacity'),
        ]];
        return ['title' => $title, 'venue' => $venue,
            'capacity' => (int) $capacity,
            'event_date' => $parsedDate->format('Y-m-d H:i:s')];
    }
}

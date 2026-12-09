<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\EventModel;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Input;
use App\Support\Url;
use App\Support\View;

final class TicketPriceController
{
    public function index(): void
    {
        $this->requirePriceManager();
        $isAdmin = Auth::role() === 'admin';
        $eventModel = new EventModel();
        View::render('admin/ticket-prices/index', [
            'events' => $isAdmin ? $eventModel->allForPricing() : $eventModel->allForOrganizer((int) Auth::id()),
            'isAdmin' => $isAdmin,
        ]);
    }

    public function edit(): void
    {
        $this->requirePriceManager();
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $event = $id ? (new EventModel())->find((int) $id) : null;
        if (!$event || !$this->canManageEvent($event)) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        View::render('admin/ticket-prices/edit', ['event' => $event, 'errors' => [], 'old' => []]);
    }

    public function update(): void
    {
        $this->requirePriceManager();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            return;
        }
        Csrf::verify();
        $id = Input::postInt('event_id');
        $model = new EventModel();
        $event = $model->find($id);
        if (!$event || !$this->canManageEvent($event)) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        $data = $this->validatedPrices();
        if (isset($data['errors'])) {
            http_response_code(422);
            View::render('admin/ticket-prices/edit', [
                'event' => $event,
                'errors' => $data['errors'],
                'old' => $data['old'],
            ]);
            return;
        }
        try {
            $model->updatePrices($id, $data);
        } catch (\DomainException) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        Auth::flash('success', 'Ticket prices updated.');
        header('Location: ' . Url::route('ticket-prices/edit', ['id' => $id]));
        exit;
    }

    private function requirePriceManager(): void
    {
        Auth::requireLogin();
        if (!in_array(Auth::role(), ['admin', 'organizer'], true)) {
            http_response_code(403);
            View::render('errors/403');
            exit;
        }
    }

    private function canManageEvent(array $event): bool
    {
        return Auth::role() === 'admin'
            || (Auth::role() === 'organizer' && (int) $event['organizer_id'] === (int) Auth::id());
    }

    private function validatedPrices(): array
    {
        $inputs = [
            'ticket_price' => trim(Input::postString('ticket_price')),
            'vip_price' => trim(Input::postString('vip_price')),
            'vvip_price' => trim(Input::postString('vvip_price')),
        ];
        $prices = [];
        $errors = [];
        foreach ($inputs as $field => $input) {
            $prices[$field] = preg_match('/^\d{1,8}(?:\.\d{1,2})?$/D', $input) === 1
                ? (float) $input
                : false;
            if ($prices[$field] === false) {
                $errors[$field] = 'Enter a price in RWF with up to two decimal places.';
            }
        }
        if (!$errors) {
            $formattedPrices = array_map(
                static fn(float $price): string => number_format($price, 2, '.', ''),
                array_values($prices)
            );
            if (count(array_unique($formattedPrices)) !== count($formattedPrices)) {
                $errors['tier_prices'] = 'Regular, VIP, and VVIP prices must be different.';
            }
        }
        if ($errors) {
            return ['errors' => $errors, 'old' => $inputs];
        }
        return array_map(
            static fn(float $price): string => number_format($price, 2, '.', ''),
            $prices
        );
    }
}

<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\EventModel;
use App\Support\Input;

final class ApiController
{
    public function eventSearch(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
            http_response_code(405);
            header('Allow: GET');
            echo json_encode(['success' => false, 'error' => 'Method not allowed.']);
            return;
        }
        if (isset($_GET['q']) && !is_string($_GET['q'])) {
            http_response_code(422);
            echo json_encode(['success' => false, 'error' => 'Invalid search term.']);
            return;
        }
        $q = trim(Input::getString('q'));
        if (strlen($q) > 100) {
            http_response_code(422);
            echo json_encode(['success' => false, 'error' => 'Search term is too long.']);
            return;
        }
        $events = (new EventModel())->all($q);
        $data = array_map(static fn(array $e): array => [
            'event_id' => (int) $e['event_id'],
            'title' => $e['title'],
            'venue' => $e['venue'],
            'event_date' => $e['event_date'],
            'ticket_price' => $e['ticket_price'],
            'starting_price' => $e['starting_price'],
        ], $events);
        http_response_code(200);
        echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE);
    }
}

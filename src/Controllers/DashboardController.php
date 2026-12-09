<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\EventModel;
use App\Support\Auth;
use App\Support\View;

final class DashboardController
{
    public function index(): void
    {
        Auth::requireLogin();
        $data = [];
        if (Auth::role() === 'organizer') {
            $data['events'] = (new EventModel())->allForOrganizer((int) Auth::id());
        }
        View::render('dashboard/index', $data);
    }
}

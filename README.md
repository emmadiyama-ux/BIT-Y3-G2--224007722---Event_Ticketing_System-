# Event Ticketing System

A vanilla PHP, MySQL, HTML, CSS, and JavaScript application for publishing events, confirming tickets immediately on reservation, and checking in attendees.

## Requirements

- PHP 8.0 or later with PDO and `pdo_mysql`
- MySQL 8.0 or later (or a compatible MariaDB release)
- Apache with `mod_rewrite` not required; `.htaccess` support is required for the included private-file protections

The project uses no PHP or JavaScript framework and no CSS framework.

## Setup with XAMPP

1. Copy the project folder into `D:\xammp\htdocs\Event_Ticketing_System`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. From the project folder in XAMPP Shell, import `database\schema.sql`, then `database\seed.sql`:

   ```text
   cd /d D:\xammp\htdocs\Event_Ticketing_System
   D:\xammp\mysql\bin\mysql.exe -u root < database\schema.sql
   D:\xammp\mysql\bin\mysql.exe -u root event_ticketing < database\seed.sql
   ```

   The schema creates the `event_ticketing` database. The default local configuration uses host `127.0.0.1`, port `3306`, database `event_ticketing`, user `root`, and an empty password. If your local MySQL root account has a password, add `-p` to each command and enter it when prompted.

4. Open `http://localhost/Event_Ticketing_System/public/`.

### Upgrade an existing database

These scripts are for an older installed schema, not for a fresh install. Back up the database first and run only migrations that have not already been applied, in this order, from the project folder:

```text
D:\xammp\mysql\bin\mysql.exe -u root < database\migrate_attendee_user.sql
D:\xammp\mysql\bin\mysql.exe -u root < database\migrate_momo_payments.sql
D:\xammp\mysql\bin\mysql.exe -u root < database\migrate_ticket_tiers.sql
D:\xammp\mysql\bin\mysql.exe -u root < database\migrate_admin_ticket_pricing.sql
D:\xammp\mysql\bin\mysql.exe -u root < database\migrate_attendee_verification.sql
D:\xammp\mysql\bin\mysql.exe -u root < database\migrate_default_ticket_prices.sql
D:\xammp\mysql\bin\mysql.exe -u root < database\migrate_ticket_reservation_status.sql
```

Add `-p` after `-u root` if the local MySQL account has a password. Back up the database and do not rerun these non-idempotent migrations. `migrate_momo_payments.sql` is a legacy migration; `migrate_ticket_reservation_status.sql` converts old paid/confirmed tickets to `reserved` and sets that as the default. Payment records are retained as historical data, but the application no longer provides payment routes or creates new payment records. `migrate_attendee_verification.sql` initializes existing accounts as verified and new attendees as pending; this status does not block ticket booking. `migrate_default_ticket_prices.sql` deliberately replaces every event's current prices with Regular/VIP/VVIP RWF 5,000 / 10,000 / 20,000. Organizers and admins may edit them afterward.

For a cleaner deployment, configure Apache's `DocumentRoot` to the project's `public` directory. Do not expose the project root as a production document root. The root and `src` `.htaccess` files block direct requests to configuration and application source; `database` and `tests` also have access restrictions.

### Database configuration

`config.php` reads the following optional environment variables; defaults are for local XAMPP development only:

| Variable | Default |
|---|---|
| `ETS_DB_HOST` | `127.0.0.1` |
| `ETS_DB_PORT` | `3306` |
| `ETS_DB_NAME` | `event_ticketing` |
| `ETS_DB_USER` | `root` |
| `ETS_DB_PASS` | empty |

Set these in the Apache/PHP environment and restart Apache when using credentials other than the defaults. Do not use the development root account for a deployed application.

## Demo accounts

The seed file creates these accounts. The demo password for each is `Password123!`.

| Role | Email |
|---|---|
| Admin | `admin@example.com` |
| Organizer | `organizer@example.com` |
| Attendee | `alice@example.com` |

These are public demonstration credentials, not production credentials. Remove or change them before deployment.

## Routes

Routes are query parameters on `public/index.php`. For example, `http://localhost/Event_Ticketing_System/public/index.php?r=events`.

| Method | Route | Access |
|---|---|---|
| GET | `index.php?r=home`, `index.php?r=events` | Public |
| GET | `index.php?r=event&id={id}` | Public |
| GET / POST | `index.php?r=register`, `index.php?r=login` | Public |
| POST | `index.php?r=logout` | Signed-in |
| GET | `index.php?r=dashboard`, `index.php?r=tickets` | Signed-in |
| GET | `index.php?r=event/create`, `index.php?r=event/edit&id={id}` | Organizer; edit is owner-scoped |
| POST | `index.php?r=event/store`, `index.php?r=event/update`, `index.php?r=event/delete` | Organizer; changes are owner-scoped |
| POST | `index.php?r=purchase` | Signed-in; reserves the ticket immediately |
| POST | `index.php?r=ticket/checkin` | Organizer; own event tickets only |
| GET | `index.php?r=users`, `index.php?r=user/create`, `index.php?r=user/edit&id={id}` | Admin |
| POST | `index.php?r=user/store`, `index.php?r=user/update`, `index.php?r=user/delete`, `index.php?r=user/verify` | Admin |
| GET | `index.php?r=ticket-prices`, `index.php?r=ticket-prices/edit&id={id}` | Organizer for own events; admin for all |
| POST | `index.php?r=ticket-prices/update` | Organizer for own events; admin for all |
| GET | `index.php?r=api/events/search&q={query}` | Public JSON API |

POST requests that change data require a CSRF token. Newly registered attendees and attendees who sign in without an active ticket go to event discovery; choosing an event takes them to its ticket-selection section. A signed-in attendee's ticket is created with `reserved` status; an organizer changes it to `checked_in` at the event. The application does not collect or verify payments. Admins can still verify attendee accounts from the Users page, but account verification does not block booking. Attendees with an active ticket, organizers, and admins go to the dashboard after sign-in. New events start with Regular RWF 5,000, VIP RWF 10,000, and VVIP RWF 20,000; organizers can change prices for their own events and admins can manage all event prices. Ticket-holder names are visible only to users who own a ticket for that event.

POST actions require a CSRF token. New events start with Regular RWF 5,000, VIP RWF 10,000, and VVIP RWF 20,000; organizers/admins can change these amounts. Newly registered attendees and attendees who sign in without an active ticket go directly to event discovery; choosing an event takes them to its ticket-selection section. Successful reservations create tickets with `reserved` status; only organizer check-in changes the status to `checked_in`. Organizers can manage prices for their own events from the dashboard, event page, or Ticket prices menu; admins can manage prices for every event. Users can see the names and ticket tiers of ticket holders on an event detail page only if they themselves own a ticket for that event.

## Project structure

- `public/` — front controller and static assets
- `src/Controllers/` — request handling and validation
- `src/Models/` — PDO queries using prepared statements
- `src/Support/` — authentication, CSRF, database, input, and view helpers
- `src/Views/` — PHP templates
- `database/schema.sql` — fresh-install schema
- `database/seed.sql` — demo accounts, events, and sample reserved ticket
- `database/migrate_*.sql` — incremental migrations for an existing database
- `tests/test-plan.md` — manual test cases and recorded test history

The schema retains four core tables: `users`, `events`, `tickets`, and `payments`. Users, events, and tickets are active application entities. The `payments` table remains only for compatibility with existing databases and historical records; payment screens, routes, and new payment writes have been removed. Tickets stay reserved until an organizer checks them in.

## Test evidence

The manual plan has 46 happy-path and failure-path cases covering registration/login, CRUD, authorization, CSRF, validation, XSS, SQL injection, the JSON search API, responsive behavior, ticket reservation/check-in, and ticket privacy. The dated run log is in [`tests/test-plan.md`](tests/test-plan.md).

Local checks recorded for the current project include:

| Check | Result |
|---|---|
| PHP syntax | All 35 PHP files under `src/` and `public/` passed `php -l` after removing the payment workflow |
| HTTP smoke tests | Event pages and event search API returned HTTP 200; the API returned valid JSON |
| Private-file protection | Direct requests to `config.php`, `src/`, `database/`, and `tests/` returned HTTP 403 |
| Attendee booking | Pending attendee can reserve a ticket immediately; its status is `reserved` and no payment record is created |
| Event pricing | Existing events and a temporary new event used the RWF 5,000 / 10,000 / 20,000 defaults; organizer edits and admin access were checked |
| Test cleanup | Temporary attendee and ticket used in the booking flow were removed |

TC-27 (forced server/database failure) and TC-42 (complete ticket-holder privacy flow) are still marked outstanding in the test plan. These must not be presented as passed. The test plan has textual run-log evidence; screenshots/browser recordings have not been bundled in this repository.

## 2–3 minute live demo outline

1. Sign in as the organizer, create an event, set/edit its prices, and show the organizer can edit it.
2. Register an attendee, choose an event, select a ticket type, and reserve without waiting for account verification.
3. Show the ticket appears as reserved, then sign in as the organizer to check the attendee in and show its status change to checked in.
4. Return to the event as the ticket owner to show the ticket-holder list; sign out and confirm it is hidden. Briefly show live search and mobile layout.

Record a 2–3 minute screen capture of this flow for submission if a video is required.

## GitHub submission checklist

- Create the repository using `BIT-Y3-G1-<REGNO>-<ProjectShortName>`.
- Push the complete project source and this README.
- Add `bemmy2005` as a collaborator in the repository settings.
- Submit the repository URL and a short project summary on the LMS.

The local workspace is not connected to a GitHub repository; push the project, add the collaborator, and submit the URL yourself before the LMS deadline. The live-demo outline above is not a recorded video.

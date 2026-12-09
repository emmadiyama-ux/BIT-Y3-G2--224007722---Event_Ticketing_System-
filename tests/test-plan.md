# Test Plan

| ID | Area | Steps | Expected result |
|---|---|---|---|
| TC-01 | Registration happy path | Register as an attendee or organizer with unique username/email and valid password | Account created and session started; new attendee goes to event discovery and can book without waiting for admin verification; organizer goes to dashboard |
| TC-02 | Registration duplicate failure | Register using an existing username or email | Field-specific already-registered error shown; username/email fields stay empty and show their placeholders; no duplicate account |
| TC-03 | Login success | Log in with valid credentials for an attendee, organizer, or admin | Attendee without an active ticket goes to event discovery; other accounts go to dashboard; success flash shown |
| TC-04 | Login failure | Log in with wrong password | Generic invalid credentials message; no session |
| TC-05 | Organizer event management | Log in as organizer, create an event, then edit and delete it from My events | Organizer can manage only their own events; delete remains blocked when related ticket records exist |
| TC-06 | Event validation failure | Submit past/invalid or incomplete event fields | Fields preserved where possible; validation errors shown |
| TC-07 | Event authorization | Attendee attempts direct create/edit/delete route | 403 response; no mutation |
| TC-08 | Event delete constraint | Delete an event that has sold tickets | Deletion blocked; clear flash and generic error |
| TC-09 | Ticket reservation | Choose a ticket tier for an available event and reserve | Ticket status is immediately `reserved`; no payment record or payment instructions are created |
| TC-10 | Sold-out boundary | Purchase when sold count equals capacity | Purchase denied; sold-out message |
| TC-11 | Ticket check-in | Organizer checks in a reserved ticket | Status changes once from `reserved` to `checked_in`; a second check-in attempt is rejected |
| TC-12 | CSRF failure | Submit event/user/purchase form with missing/invalid token | 403 response; no mutation |
| TC-13 | XSS mitigation | Enter `<script>alert(1)</script>` in title or attendee name | Text rendered as escaped text; no script executes |
| TC-14 | SQL injection | Search or enter `' OR 1=1 --` in login/email field | No unauthorized records or login |
| TC-15 | JSON live search | Type a title, wait 300 ms, then type again rapidly | Loading state, debounced/aborted requests, matching JSON results |
| TC-16 | JSON failure state | Stop API or use search over 100 characters | Failure/422 state shown; app remains usable |
| TC-17 | JS-disabled fallback | Disable JavaScript and submit event search form | Server-rendered event search result works |
| TC-18 | Responsive UI | Test at 320 px and desktop widths | Navigation, forms, tables, and cards remain usable |
| TC-19 | PRG refresh | Refresh after a successful create/purchase | No duplicate write; data remains stable |
| TC-20 | Session expiry/logout | Logout or invalidate session then access protected route | Redirect to login or protected-route denial |
| TC-21 | Ticket privacy | Log in as an attendee and open tickets | Only tickets linked to that attendee account are shown |
| TC-22 | Organizer ticket isolation | Log in as an organizer and open tickets/check in a ticket from another organizer | Other organizer's tickets are hidden and cannot be checked in |
| TC-23 | Private file access | Request `database/seed.sql`, `src/Models/UserModel.php`, and `config.php` over HTTP | Apache returns 403; file contents are not served |
| TC-24 | Invalid request shape | Submit array values for search and form fields | Validation/4xx response; no warnings or stack traces |
| TC-25 | Event capacity update | Lower event capacity below tickets already sold | Update is rejected; existing tickets remain valid |
| TC-26 | Nested application redirect | Access a protected route under `/Event_Ticketing_System/public/` | Redirect stays under that application path |
| TC-27 | Generic server error | Simulate a database/runtime failure | Generic HTML or JSON error; details only in server log |
| TC-28 | Admin user CRUD | As admin, create, update, and delete an unreferenced test user | User record changes correctly; password remains hashed |
| TC-29 | Fresh database setup | Import schema and seed into a clean database | Four tables and demo records are created; sample ticket is reserved and no payment record is seeded |
| TC-30 | Payment flow removal | Open old payment routes and inspect ticket booking page | Old payment routes return 404; booking page has no payment form or instructions |
| TC-31 | Immediate ticket reservation | Reserve a ticket as a signed-in attendee | Ticket status is `reserved` immediately and attendee is sent to their ticket list |
| TC-32 | Reserved ticket check-in | Organizer checks in a reserved ticket, then retries | First check-in changes status to `checked_in`; duplicate check-in is rejected |
| TC-33 | No new payment records | Reserve a ticket and inspect the database | Ticket exists with `reserved` status and no payment row is created |
| TC-34 | Admin payment UI removal | Sign in as admin and inspect navigation/dashboard; request old payment routes | No payment menu or dashboard appears; old payment routes return 404 |
| TC-35 | Legacy ticket migration | Back up an existing database, run `migrate_ticket_reservation_status.sql`, and inspect ticket/payment rows | Legacy paid/confirmed tickets become reserved; existing payment rows remain unchanged |
| TC-36 | Home page | Open the site root | The hero shows “Welcome to Your Special Place! Where Every Event Becomes a Beautiful Memory. Find Your Joy, Book Your Ticket, and Let the Magic Begin”, with the ticket-booking illustration and no event listings below; Events page remains separately searchable |
| TC-37 | Login for unregistered email | Log in with a valid email that has no account | Prompt to register is shown; login page offers a Create an account button; no session is created |
| TC-38 | Ticket pricing | Organizer creates an event and optionally changes Regular, VIP, and VVIP prices; admin also updates prices | New events start at RWF 5,000 / 10,000 / 20,000; editable values appear on the event page |
| TC-39 | Ticket tier selection | Reserve one ticket from each configured tier | Each ticket records the selected tier; no payment amount or transaction is created |
| TC-40 | Ticket tier and default-price migrations | Run `database/migrate_ticket_tiers.sql`, `database/migrate_admin_ticket_pricing.sql`, then `database/migrate_default_ticket_prices.sql` on an existing database | Existing tickets default to Regular; event prices become RWF 5,000 / 10,000 / 20,000 |
| TC-41 | Ticket price authorization | Organizer sets prices for their own event, then attempts another organizer's event; admin opens pricing for any event | Organizer can configure only owned events; admin can configure any event; attendees are denied |
| TC-42 | Event attendee privacy | Open an event as a user with a reserved ticket, then as a user without one; include a cancelled ticket | Ticket holders see names and ticket types for reserved/checked-in tickets on that event only; other users see no attendee list |
| TC-43 | Attendee event-to-ticket journey | Register a new attendee, choose an event from discovery, and reserve a ticket | Registration opens event discovery; the event link jumps to the ticket-selection section and a pending attendee can choose a tier and reserve without admin approval |
| TC-44 | Login attendee without ticket | Log in as an attendee with no active tickets, then as an attendee with a reserved ticket | No-ticket attendee goes to event discovery; attendee with a reserved or checked-in ticket goes to dashboard |
| TC-45 | Attendee account verification | Register a new attendee, reserve a ticket before admin verification, then verify the account as admin | Pending attendee can reserve without approval; the admin Verify attendee action updates account status but is not a booking prerequisite |
| TC-46 | Default ticket prices | Apply the default-price migration to existing events, create a new event, and inspect the seeded prices | Existing and new events start at Regular RWF 5,000, VIP RWF 10,000, and VVIP RWF 20,000; prices remain editable |

## Evidence

Record a screenshot or short browser recording for each executed case. Capture network JSON for TC-15 and private server logs for expected failures. Do not record credentials or password hashes.

## Audit Run Log

The entries in the audit log below record behavior of earlier project versions. Payment-related results are historical; payment routes and payment processing are removed from the current application.

Executed against the local XAMPP Apache/PHP 8.2 and MySQL database on 2026-11-26. Temporary audit accounts, events, tickets, and payments were removed afterward.

| Test IDs | Result | Observed |
|---|---|---|
| TC-01, TC-02, TC-03, TC-04 | Pass | Registration, duplicate-email rejection, seeded-role logins, and generic invalid-credential response worked |
| TC-05, TC-06 | Pass | Organizer event CRUD worked; past event dates were rejected with values preserved |
| TC-07 | Pass | Attendee direct access to organizer event creation returned 403 |
| TC-08 | Pass | Deleting an event with tickets was rejected with a user-facing message |
| TC-09, TC-10, TC-11 | Pass | Ticket/payment creation, full-capacity rejection, and check-in worked |
| TC-12 | Pass | Missing CSRF token returned HTTP 403 and did not create an account |
| TC-13, TC-14 | Pass | XSS title rendered as text; SQL-injection-style search returned no matches |
| TC-15, TC-16, TC-17 | Pass | Debounced search worked; overlong search returned 422; server-rendered query search worked as a fallback |
| TC-18 | Pass | 375 px and desktop browser widths showed no horizontal overflow |
| TC-19, TC-20, TC-26 | Pass | Refresh after create did not duplicate data; logout/protected redirect stayed within the application path |
| TC-21, TC-22 | Pass | Attendee ticket list was account-scoped; cross-organizer check-in was blocked |
| TC-23, TC-24 | Pass | Private files returned HTTP 403; invalid JSON query and API method returned 422/405 |
| TC-25 | Pass | Reducing capacity below existing sold tickets was rejected |
| TC-28 | Pass | Admin created, updated, and deleted an unreferenced test user |
| TC-29 | Pass | Fresh temporary database imported schema and seed; temporary database was removed afterward |
| TC-30 | Pass | Browser showed merchant 1471816, Emma, both supplied mobile numbers, ticket amount, and transaction-ID form |
| TC-31, TC-32 | Pass | Isolated fresh database with synthetic test IDs: submission kept ticket reserved; admin verification saved verifier/time and changed ticket to paid |
| TC-33 | Pass | Isolated fresh database: rejected transaction was resubmitted; ticket stayed reserved until the new transaction was verified |
| TC-34 | Pass | Model-level create/read/update/verify/delete passed; admin list/edit pages rendered; attendee direct request to `r=payments` returned 403 |

Executed against the local XAMPP application on 2026-12-08:

| Test IDs | Result | Observed |
|---|---|---|
| TC-38, TC-41 | Pass | Organizer created an event with no prices; pricing route returned 403 to organizer; admin set three distinct RWF prices; equal prices were rejected; organizer edit and forged price fields did not change admin-set prices. Temporary event was removed. |
| TC-40 | Pass | Applied the new pricing migration locally; `ticket_price` is nullable and existing event price values remain present. |
| TC-05 | Pass | Organizer dashboard lists only owned events with Edit and Delete actions; temporary event edit saved successfully and delete removed it. |

TC-27 (a forced unexpected server/database failure) and TC-42 (full ticket-holder privacy flow) remain to be run and recorded. Browser checks were performed in the integrated browser, not on physical mobile devices.

Executed against the local XAMPP application on 2026-12-09 after enabling organizer-owned pricing:

| Test IDs | Result | Observed |
|---|---|---|
| TC-38, TC-41 | Pass | Organizer created a temporary event, saved three distinct prices, and saw the configured price on the event page. An organizer could not open another organizer's price editor (404); an attendee was denied (403); admin could open pricing for another organizer's event. Invalid price input returned 422. The temporary event was deleted and its deletion verified. |
| TC-01, TC-43 | Pass | A newly registered attendee was redirected to event discovery; an event card linked to `#ticket-options`, and the selected event showed available ticket-type controls. The temporary attendee account was removed afterward. |

Executed against the local XAMPP application on 2026-12-09 after adding ticket-aware login redirects:

| Test IDs | Result | Observed |
|---|---|---|
| TC-03, TC-44 | Pass | An attendee with no active ticket logged in to event discovery and could open ticket choices from an event. An attendee with a reserved ticket still landed on the dashboard. The temporary attendee account was removed. |

Executed against the local XAMPP application on 2026-12-09 before removing the attendee booking approval requirement:

| Test IDs | Result | Observed |
|---|---|---|
| TC-45 | Pass | A new attendee could browse but not book, including a direct POST attempt. Admin saw Pending verification and used Verify attendee; after refresh the attendee saw the booking form. The temporary account was deleted. |

Executed against the local XAMPP application on 2026-12-09 after removing account approval as a booking prerequisite:

| Test IDs | Result | Observed |
|---|---|---|
| TC-01, TC-09, TC-43, TC-45 | Pass | Registered a temporary attendee and confirmed `is_verified=0`; the attendee opened an event, selected Regular, and reserved a ticket. The database showed the ticket as reserved and its payment as pending. The temporary payment, ticket, and attendee were deleted after the test. |

Executed against the local XAMPP application on 2026-12-09 after removing payment processing:

| Test IDs | Result | Observed |
|---|---|---|
| TC-09, TC-30, TC-31, TC-33 | Pass | A pending attendee selected Regular and received a confirmed ticket; the database showed no payment row for that ticket. Old payment, payments, and payment submission routes returned 404. Temporary test ticket and account were removed. |
| TC-34 | Pass | Admin dashboard/navigation contained no payment management link or payment content; admin was logged out after the check. |
| TC-35 | Pass | Applied the new migration: all 8 reserved tickets became confirmed, and all 8 historical payment records remained in the database. |

Executed against the local XAMPP application on 2026-12-09 after changing the ticket status lifecycle to Reserved → Checked in:

| Test IDs | Result | Observed |
|---|---|---|
| TC-09, TC-11, TC-31, TC-32 | Pass | A pending attendee booked a ticket and saw `Reserved`; the event organizer checked that ticket in and the status changed to `Checked in`. The temporary attendee and ticket were deleted. |
| TC-35 | Pass | Applied the status migration: legacy tickets are now `Reserved`, the pre-existing checked-in ticket remained `Checked in`, and all 8 historical payment rows were preserved. |

Executed against the local XAMPP application on 2026-12-09 after changing default ticket prices:

| Test IDs | Result | Observed |
|---|---|---|
| TC-46 | Pass | The migration updated all existing events to RWF 5,000 / 10,000 / 20,000. A temporary new event received the same three editable prices and was deleted afterward. Seed prices were updated to match. |

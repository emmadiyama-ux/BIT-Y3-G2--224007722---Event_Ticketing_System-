<?php
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\TicketTier;
$ticketTiers = TicketTier::all();
foreach ($ticketTiers as $type => &$tier) {
  $tier['price'] = $event[$tier['price_column']];
}
unset($tier);
$salesOpen = strtotime($event['event_date']) > time() && (int) $event['ticket_count'] < (int) $event['capacity'];
$canBookTickets = Auth::check();
$hasPrices = false;
foreach ($ticketTiers as $tier) {
  if ($tier['price'] !== null) {
    $hasPrices = true;
    break;
  }
}
?>
<section class="card event-detail">
  <p class="meta"><?= htmlspecialchars(date('d M Y, H:i', strtotime($event['event_date'])), ENT_QUOTES, 'UTF-8') ?></p>
  <h1><?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?></h1>
  <p><strong>Venue:</strong> <?= htmlspecialchars($event['venue'], ENT_QUOTES, 'UTF-8') ?></p>
  <p><strong>Organizer:</strong> <?= htmlspecialchars($event['organizer_name'], ENT_QUOTES, 'UTF-8') ?></p>
  <p><strong>Capacity:</strong> <?= (int) $event['ticket_count'] ?> / <?= (int) $event['capacity'] ?></p>
  <?php if ($event['starting_price'] !== null): ?>
    <p class="price">Tickets from RWF <?= htmlspecialchars(number_format((float) $event['starting_price'], 2), ENT_QUOTES, 'UTF-8') ?></p>
  <?php else: ?>
    <p class="meta">Ticket prices not yet configured</p>
  <?php endif ?>
  <?php if (Auth::role() === 'admin' || (Auth::role() === 'organizer' && (int) $event['organizer_id'] === Auth::id())): ?>
    <p><a class="button secondary" href="index.php?r=ticket-prices/edit&amp;id=<?= (int) $event['event_id'] ?>">Set ticket prices</a></p>
  <?php endif ?>
  <?php if (Auth::check() && (Auth::role() === 'organizer' || Auth::role() === 'admin')): ?>
    <?php if (Auth::role() === 'organizer' && (int) $event['organizer_id'] === Auth::id()): ?>
      <div class="actions">
        <a class="button secondary" href="index.php?r=event/edit&id=<?= (int) $event['event_id'] ?>">Edit</a>
        <form method="post" action="index.php?r=event/delete" onsubmit="return confirm('Delete this event?')">
          <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="event_id" value="<?= (int) $event['event_id'] ?>">
          <button class="danger" type="submit">Delete</button>
        </form>
      </div>
    <?php endif ?>
  <?php endif ?>
  <div id="ticket-options" tabindex="-1" aria-labelledby="ticket-options-title">
    <h2 id="ticket-options-title">Book a ticket</h2>
    <p>Choose your ticket type. Your ticket is reserved immediately and is marked checked in only when the organizer checks you in. No payment is collected.</p>
  <?php if ($salesOpen && $hasPrices && $canBookTickets): ?>
    <form method="post" action="index.php?r=purchase" autocomplete="off" novalidate>
      <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
      <input type="hidden" name="event_id" value="<?= (int) $event['event_id'] ?>">
      <?php $selectedTicketType = (string) ($old['ticket_type'] ?? ''); ?>
      <fieldset class="ticket-tier-group">
        <legend>Select a ticket type</legend>
        <div class="ticket-tier-grid">
          <?php foreach ($ticketTiers as $type => $tier): ?>
            <label class="ticket-tier-option<?= $tier['price'] === null ? ' unavailable' : '' ?>">
              <input type="radio" name="ticket_type" value="<?= $type ?>" <?= $selectedTicketType === $type ? 'checked' : '' ?> <?= $tier['price'] === null ? 'disabled' : 'required' ?>>
              <span class="ticket-tier-description">
                <strong><?= $tier['label'] ?></strong>
                <small><?= $tier['seating'] ?></small>
              </span>
              <strong class="ticket-tier-price"><?= $tier['price'] === null ? 'Not available' : 'RWF ' . htmlspecialchars(number_format((float) $tier['price'], 2), ENT_QUOTES, 'UTF-8') ?></strong>
            </label>
          <?php endforeach ?>
        </div>
      </fieldset>
      <?php if (!empty($errors['ticket_type'])): ?><small class="field-error"><?= htmlspecialchars($errors['ticket_type'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
      <label>Attendee name<input name="attendee_name" placeholder="Write full name" autocomplete="off" required value="<?= htmlspecialchars((string) ($old['name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></label>
      <?php if (!empty($errors['attendee_name'])): ?><small class="field-error"><?= htmlspecialchars($errors['attendee_name'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
      <label>Attendee email<input type="email" name="attendee_email" required readonly value="<?= htmlspecialchars((string) ($old['email'] ?? Auth::user()['email']), ENT_QUOTES, 'UTF-8') ?>"></label>
      <?php if (!empty($errors['attendee_email'])): ?><small class="field-error"><?= htmlspecialchars($errors['attendee_email'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
      <?php if (!empty($errors['event'])): ?><small class="field-error"><?= htmlspecialchars($errors['event'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
      <button type="submit">Reserve ticket</button>
    </form>
  <?php elseif ($salesOpen && $hasPrices): ?>
    <div class="ticket-tier-grid">
      <?php foreach ($ticketTiers as $tier): ?>
        <article class="ticket-tier-summary<?= $tier['price'] === null ? ' unavailable' : '' ?>">
          <strong><?= $tier['label'] ?></strong>
          <small><?= $tier['seating'] ?></small>
          <strong class="ticket-tier-price"><?= $tier['price'] === null ? 'Not available' : 'RWF ' . htmlspecialchars(number_format((float) $tier['price'], 2), ENT_QUOTES, 'UTF-8') ?></strong>
        </article>
      <?php endforeach ?>
    </div>
    <?php if (!Auth::check()): ?>
      <p><a class="button" href="index.php?r=login">Login to book a ticket</a></p>
    <?php endif ?>
  <?php elseif ($salesOpen): ?>
    <p class="alert">Ticket prices must be configured before booking opens.</p>
  <?php else: ?>
    <p class="alert error">Ticket sales are closed for this event.</p>
  <?php endif ?>
  </div>
</section>
<?php if (!empty($ticketHolders)): ?>
  <section class="event-attendees" aria-labelledby="event-attendees-title">
    <div class="event-attendees-heading">
      <div>
        <p class="eyebrow">Abitabiriye</p>
        <h2 id="event-attendees-title">Abafashe ticket kuri iyi event</h2>
      </div>
      <span class="badge"><?= count($ticketHolders) ?> ticket<?= count($ticketHolders) === 1 ? '' : 's' ?></span>
    </div>
    <ul class="event-attendee-list">
      <?php foreach ($ticketHolders as $attendee): ?>
        <li>
          <span class="attendee-avatar" aria-hidden="true"><?= htmlspecialchars(strtoupper(substr(trim($attendee['attendee_name']), 0, 1)), ENT_QUOTES, 'UTF-8') ?></span>
          <span class="attendee-details">
            <strong><?= htmlspecialchars($attendee['attendee_name'], ENT_QUOTES, 'UTF-8') ?></strong>
            <small><?= htmlspecialchars(TicketTier::label($attendee['ticket_type']), ENT_QUOTES, 'UTF-8') ?> ticket</small>
          </span>
        </li>
      <?php endforeach ?>
    </ul>
    <p class="attendees-privacy-note">Aya mazina agaragarira gusa abantu bafite ticket yafashwe kuri iyi event.</p>
  </section>
<?php endif ?>

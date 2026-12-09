<?php use App\Support\Auth; use App\Support\Csrf; use App\Support\TicketTier; ?>
<section>
  <h1>Tickets</h1>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Code</th><th>Event / seating</th><th>Attendee</th><th>Ticket status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($tickets as $ticket): ?>
        <tr>
          <td><?= htmlspecialchars($ticket['ticket_code'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($ticket['title'], ENT_QUOTES, 'UTF-8') ?><br><small><?= htmlspecialchars(TicketTier::label($ticket['ticket_type']) . ' - ' . TicketTier::seating($ticket['ticket_type']), ENT_QUOTES, 'UTF-8') ?></small></td>
          <td><?= htmlspecialchars($ticket['attendee_name'], ENT_QUOTES, 'UTF-8') ?><br><small><?= htmlspecialchars($ticket['attendee_email'], ENT_QUOTES, 'UTF-8') ?></small></td>
          <td><span class="badge"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', $ticket['status'])), ENT_QUOTES, 'UTF-8') ?></span></td>
          <td>
            <?php if (Auth::role() === 'organizer' && $ticket['status'] === 'reserved'): ?>
              <form method="post" action="index.php?r=ticket/checkin">
                <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="ticket_id" value="<?= (int) $ticket['ticket_id'] ?>">
                <button type="submit">Check in</button>
              </form>
            <?php else: ?>-<?php endif ?>
          </td>
        </tr>
      <?php endforeach ?>
      <?php if (!$tickets): ?>
        <tr><td colspan="5">No tickets found for this account.</td></tr>
      <?php endif ?>
      </tbody>
    </table>
  </div>
</section>

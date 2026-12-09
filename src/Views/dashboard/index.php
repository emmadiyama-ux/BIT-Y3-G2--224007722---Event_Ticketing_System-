<section>
  <h1>Dashboard</h1>
  <p>Welcome, <?= htmlspecialchars(\App\Support\Auth::user()['username'], ENT_QUOTES, 'UTF-8') ?>.</p>
  <?php if (\App\Support\Auth::role() === 'organizer'): ?>
    <div class="grid">
      <article class="card"><h2>Events</h2><p>Create and manage your events.</p><a class="button" href="index.php?r=event/create">Create event</a></article>
      <article class="card"><h2>Tickets</h2><p>Review tickets and check attendees in.</p><a class="button" href="index.php?r=tickets">Manage tickets</a></article>
    </div>
    <div class="page-heading">
      <h2>My events</h2>
      <a class="button" href="index.php?r=event/create">Create event</a>
    </div>
    <div class="table-wrap">
      <table>
        <thead><tr><th>Event</th><th>Date</th><th>Venue</th><th>Tickets</th><th>Price</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($events as $event): ?>
          <tr>
            <td><a href="index.php?r=event&amp;id=<?= (int) $event['event_id'] ?>"><?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?></a></td>
            <td><?= htmlspecialchars(date('d M Y, H:i', strtotime($event['event_date'])), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($event['venue'], ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= (int) $event['ticket_count'] ?> / <?= (int) $event['capacity'] ?></td>
            <td><?= $event['starting_price'] === null ? 'Prices not set' : 'From RWF ' . htmlspecialchars(number_format((float) $event['starting_price'], 2), ENT_QUOTES, 'UTF-8') ?></td>
            <td>
              <div class="actions">
                <a class="button secondary" href="index.php?r=event/edit&amp;id=<?= (int) $event['event_id'] ?>">Edit</a>
                <a class="button secondary" href="index.php?r=ticket-prices/edit&amp;id=<?= (int) $event['event_id'] ?>">Set prices</a>
                <form method="post" action="index.php?r=event/delete" onsubmit="return confirm('Delete this event?')">
                  <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Support\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                  <input type="hidden" name="event_id" value="<?= (int) $event['event_id'] ?>">
                  <button class="danger" type="submit">Delete</button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach ?>
        <?php if (!$events): ?><tr><td colspan="6">You have not created any events yet.</td></tr><?php endif ?>
        </tbody>
      </table>
    </div>
  <?php elseif (\App\Support\Auth::role() === 'attendee'): ?>
    <article class="card"><h2>My tickets</h2><p>Browse events and view your reserved tickets.</p><a class="button" href="index.php?r=tickets">View tickets</a></article>
  <?php else: ?>
    <div class="grid">
      <article class="card"><h2>Tickets</h2><p>Review reserved tickets and check attendees in.</p><a class="button" href="index.php?r=tickets">Manage tickets</a></article>
      <article class="card"><h2>Ticket prices</h2><p>Set prices for upcoming events.</p><a class="button secondary" href="index.php?r=ticket-prices">Set ticket prices</a></article>
      <article class="card"><h2>Users</h2><p>Manage attendee and organizer accounts.</p><a class="button secondary" href="index.php?r=users">Manage users</a></article>
    </div>
  <?php endif ?>
</section>

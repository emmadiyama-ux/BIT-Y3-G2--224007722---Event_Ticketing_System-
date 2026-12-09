<section>
  <div class="page-heading">
    <div>
      <p class="eyebrow"><?= $isAdmin ? 'Admin' : 'Organizer' ?></p>
      <h1><?= $isAdmin ? 'Ticket prices' : 'My event ticket prices' ?></h1>
      <p>Set distinct Regular, VIP, and VVIP prices in RWF for each event.</p>
    </div>
  </div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Event</th><?php if ($isAdmin): ?><th>Organizer</th><?php endif ?><th>Event date</th><th>Regular</th><th>VIP</th><th>VVIP</th><th>Status</th><th>Action</th></tr></thead>
      <tbody>
      <?php foreach ($events as $event): ?>
        <?php $pricesConfigured = $event['ticket_price'] !== null && $event['vip_price'] !== null && $event['vvip_price'] !== null; ?>
        <tr>
          <td><?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?></td>
          <?php if ($isAdmin): ?><td><?= htmlspecialchars($event['organizer_name'], ENT_QUOTES, 'UTF-8') ?></td><?php endif ?>
          <td><?= htmlspecialchars(date('d M Y, H:i', strtotime($event['event_date'])), ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= $event['ticket_price'] === null ? 'Not set' : 'RWF ' . htmlspecialchars(number_format((float) $event['ticket_price'], 2), ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= $event['vip_price'] === null ? 'Not set' : 'RWF ' . htmlspecialchars(number_format((float) $event['vip_price'], 2), ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= $event['vvip_price'] === null ? 'Not set' : 'RWF ' . htmlspecialchars(number_format((float) $event['vvip_price'], 2), ENT_QUOTES, 'UTF-8') ?></td>
          <td><span class="badge"><?= $pricesConfigured ? 'Configured' : 'Prices not set' ?></span></td>
          <td><a class="button secondary" href="index.php?r=ticket-prices/edit&amp;id=<?= (int) $event['event_id'] ?>">Set prices</a></td>
        </tr>
      <?php endforeach ?>
      <?php if (!$events): ?><tr><td colspan="<?= $isAdmin ? '8' : '7' ?>">No events found.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</section>

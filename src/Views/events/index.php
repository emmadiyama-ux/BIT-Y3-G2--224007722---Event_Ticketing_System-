<section>
  <div class="page-heading">
    <div><p class="eyebrow">Discover</p><h1>Upcoming events</h1></div>
  </div>
  <form class="search-panel" method="get" action="index.php">
    <input type="hidden" name="r" value="events">
    <label for="event-search">Live event search</label>
    <div class="search-controls">
      <input id="event-search" name="q" type="search" value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>" placeholder="Search title or venue">
      <button type="submit">Search</button>
    </div>
  </form>
  <p id="search-status" class="status" aria-live="polite"></p>
  <div id="event-grid" class="grid">
    <?php foreach ($events as $event): ?>
      <article class="card event-card">
        <p class="meta"><?= htmlspecialchars(date('d M Y, H:i', strtotime($event['event_date'])), ENT_QUOTES, 'UTF-8') ?></p>
        <h2><?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?></h2>
        <p><?= htmlspecialchars($event['venue'], ENT_QUOTES, 'UTF-8') ?></p>
        <?php if ($event['starting_price'] !== null): ?>
          <p class="price">Tickets from RWF <?= htmlspecialchars(number_format((float) $event['starting_price'], 2), ENT_QUOTES, 'UTF-8') ?></p>
        <?php else: ?>
          <p class="meta">Ticket prices not yet configured</p>
        <?php endif ?>
        <a class="button" href="index.php?r=event&amp;id=<?= (int) $event['event_id'] ?>#ticket-options">Choose ticket</a>
      </article>
    <?php endforeach ?>
    <?php if (!$events): ?><p class="card">No upcoming events found.</p><?php endif ?>
  </div>
</section>

<section class="card narrow">
  <?php $isEditing = $action === 'event/update' && !empty($event['event_id']); ?>
  <h1><?= $isEditing ? 'Edit event' : 'Create event' ?></h1>
  <form method="post" action="index.php?r=<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" autocomplete="off" novalidate>
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Support\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($isEditing): ?><input type="hidden" name="event_id" value="<?= (int) $event['event_id'] ?>"><?php endif ?>
    <label>Title<input name="title" placeholder="Enter event title" required value="<?= htmlspecialchars((string) ($event['title'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></label>
    <?php if (!empty($errors['title'])): ?><small class="field-error"><?= htmlspecialchars($errors['title'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <label>Venue<input name="venue" placeholder="Enter event venue" required value="<?= htmlspecialchars((string) ($event['venue'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></label>
    <?php if (!empty($errors['venue'])): ?><small class="field-error"><?= htmlspecialchars($errors['venue'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <label>Event date<input type="datetime-local" name="event_date" required value="<?= htmlspecialchars(isset($event['event_date']) ? str_replace(' ', 'T', substr((string) $event['event_date'], 0, 16)) : '', ENT_QUOTES, 'UTF-8') ?>"></label>
    <small class="field-hint">Choose a future date and time for the event.</small>
    <?php if (!empty($errors['event_date'])): ?><small class="field-error"><?= htmlspecialchars($errors['event_date'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <label>Capacity<input type="number" name="capacity" min="1" placeholder="Enter ticket capacity" required value="<?= htmlspecialchars((string) ($event['capacity'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></label>
    <?php if (!empty($errors['capacity'])): ?><small class="field-error"><?= htmlspecialchars($errors['capacity'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <h2>Ticket tiers</h2>
    <p class="field-hint">Default prices are Regular RWF 5,000, VIP RWF 10,000, and VVIP RWF 20,000. You can change them from your event page after saving.</p>
    <button type="submit">Save event</button>
  </form>
</section>

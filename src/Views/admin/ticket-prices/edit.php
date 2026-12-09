<?php use App\Support\Auth; use App\Support\Csrf; ?>
<section class="card narrow">
  <p class="eyebrow"><?= Auth::role() === 'admin' ? 'Admin ticket pricing' : 'Your event ticket pricing' ?></p>
  <h1>Set prices for <?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?></h1>
  <p>Enter three different prices in RWF. Booking opens after all three prices are saved.</p>
  <form method="post" action="index.php?r=ticket-prices/update" autocomplete="off" novalidate>
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="event_id" value="<?= (int) $event['event_id'] ?>">
    <label>Regular - standard seating (RWF)
      <input type="number" name="ticket_price" min="0" step="0.01" placeholder="5000" required value="<?= htmlspecialchars((string) ($old['ticket_price'] ?? $event['ticket_price'] ?? '5000.00'), ENT_QUOTES, 'UTF-8') ?>">
    </label>
    <?php if (!empty($errors['ticket_price'])): ?><small class="field-error"><?= htmlspecialchars($errors['ticket_price'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <label>VIP - reserved front section (RWF)
      <input type="number" name="vip_price" min="0" step="0.01" placeholder="10000" required value="<?= htmlspecialchars((string) ($old['vip_price'] ?? $event['vip_price'] ?? '10000.00'), ENT_QUOTES, 'UTF-8') ?>">
    </label>
    <?php if (!empty($errors['vip_price'])): ?><small class="field-error"><?= htmlspecialchars($errors['vip_price'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <label>VVIP - premium front-row seating (RWF)
      <input type="number" name="vvip_price" min="0" step="0.01" placeholder="20000" required value="<?= htmlspecialchars((string) ($old['vvip_price'] ?? $event['vvip_price'] ?? '20000.00'), ENT_QUOTES, 'UTF-8') ?>">
    </label>
    <?php if (!empty($errors['vvip_price'])): ?><small class="field-error"><?= htmlspecialchars($errors['vvip_price'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <?php if (!empty($errors['tier_prices'])): ?><small class="field-error"><?= htmlspecialchars($errors['tier_prices'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <button type="submit">Save ticket prices</button>
    <a class="button secondary" href="index.php?r=ticket-prices">Back to ticket prices</a>
  </form>
</section>

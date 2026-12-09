<section class="card narrow">
  <h1>Create account</h1>
  <form method="post" autocomplete="off" data-autofill-guard novalidate>
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Support\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
    <label>Username<input name="username" placeholder="Enter username" autocomplete="off" readonly required minlength="3"></label>
    <?php if (!empty($errors['username'])): ?><small class="field-error"><?= htmlspecialchars($errors['username'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <label>Email<input type="email" name="email" placeholder="Enter your email address" autocomplete="off" readonly required></label>
    <?php if (!empty($errors['email'])): ?><small class="field-error"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <label>Password<input type="password" name="password" placeholder="Create a password (at least 8 characters)" autocomplete="off" readonly required minlength="8"></label>
    <?php if (!empty($errors['password'])): ?><small class="field-error"><?= htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <label>Account role
      <select name="role">
        <option value="attendee" <?= ($old['role'] ?? 'attendee') === 'attendee' ? 'selected' : '' ?>>Attendee</option>
        <option value="organizer" <?= ($old['role'] ?? '') === 'organizer' ? 'selected' : '' ?>>Organizer</option>
      </select>
    </label>
    <?php if (!empty($errors['role'])): ?><small class="field-error"><?= htmlspecialchars($errors['role'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <button type="submit">Register</button>
  </form>
</section>

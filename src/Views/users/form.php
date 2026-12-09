<section class="card narrow">
  <?php $isEditing = $action === 'user/update' && !empty($user['user_id']); ?>
  <h1><?= $isEditing ? 'Edit user' : 'Create user' ?></h1>
  <form method="post" action="index.php?r=<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" autocomplete="off">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Support\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($isEditing): ?><input type="hidden" name="user_id" value="<?= (int) $user['user_id'] ?>"><?php endif ?>
    <label>Username<input name="username" placeholder="Enter username" required value="<?= htmlspecialchars((string) ($user['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></label>
    <?php if (!empty($errors['username'])): ?><small class="field-error"><?= htmlspecialchars($errors['username'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <label>Email<input type="email" name="email" placeholder="Enter email address" required value="<?= htmlspecialchars((string) ($user['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"></label>
    <?php if (!empty($errors['email'])): ?><small class="field-error"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <label>Password<?= $user ? ' (leave blank to keep)' : '' ?><input type="password" name="password" placeholder="<?= $user ? 'Enter a new password' : 'Create a password' ?>" minlength="8"></label>
    <?php if (!empty($errors['password'])): ?><small class="field-error"><?= htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <label>Role<select name="role"><option value="attendee" <?= ($user['role'] ?? 'attendee') === 'attendee' ? 'selected' : '' ?>>Attendee</option><option value="organizer" <?= ($user['role'] ?? '') === 'organizer' ? 'selected' : '' ?>>Organizer</option><option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option></select></label>
    <?php if (!empty($errors['role'])): ?><small class="field-error"><?= htmlspecialchars($errors['role'], ENT_QUOTES, 'UTF-8') ?></small><?php endif ?>
    <button type="submit">Save user</button>
  </form>
</section>

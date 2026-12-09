<?php use App\Support\Csrf; ?>
<section>
  <div class="page-heading"><h1>Users</h1><a class="button" href="index.php?r=user/create">Add user</a></div>
  <div class="table-wrap"><table><thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Verification</th><th>Actions</th></tr></thead><tbody>
  <?php foreach ($users as $user): ?>
    <tr>
      <td><?= (int) $user['user_id'] ?></td>
      <td><?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?></td>
      <td><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
      <td><?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?></td>
      <td>
        <?php if ($user['role'] === 'attendee'): ?>
          <span class="badge"><?= (int) $user['is_verified'] === 1 ? 'Verified' : 'Pending verification' ?></span>
        <?php else: ?>
          -
        <?php endif ?>
      </td>
      <td class="actions">
        <a class="button secondary" href="index.php?r=user/edit&amp;id=<?= (int) $user['user_id'] ?>">Edit</a>
        <?php if ($user['role'] === 'attendee' && (int) $user['is_verified'] !== 1): ?>
          <form method="post" action="index.php?r=user/verify">
            <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="user_id" value="<?= (int) $user['user_id'] ?>">
            <button type="submit">Verify attendee</button>
          </form>
        <?php endif ?>
        <form method="post" action="index.php?r=user/delete" onsubmit="return confirm('Delete this user?')">
          <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
          <input type="hidden" name="user_id" value="<?= (int) $user['user_id'] ?>">
          <button class="danger" type="submit">Delete</button>
        </form>
      </td>
    </tr>
  <?php endforeach ?>
  </tbody></table></div>
</section>

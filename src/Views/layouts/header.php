<?php
use App\Support\Auth;
use App\Support\Csrf;
$success = Auth::flash('success');
$error = Auth::flash('error');
$base = 'index.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8') ?></title>
  <link rel="stylesheet" href="assets/css/style.css?v=6">
</head>
<body>
<header class="site-header">
  <a class="brand" href="<?= $base ?>?r=home">Event Tickets</a>
  <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav">Menu</button>
  <nav id="main-nav">
    <a href="<?= $base ?>?r=home">Home</a>
    <a href="<?= $base ?>?r=events">Events</a>
    <?php if (Auth::check()): ?>
      <a href="<?= $base ?>?r=dashboard">Dashboard</a>
      <?php if (Auth::role() === 'organizer'): ?>
        <a href="<?= $base ?>?r=event/create">Create Event</a>
        <a href="<?= $base ?>?r=ticket-prices">Ticket prices</a>
      <?php endif ?>
      <?php if (Auth::role() === 'admin'): ?>
        <a href="<?= $base ?>?r=users">Users</a>
        <a href="<?= $base ?>?r=ticket-prices">Ticket prices</a>
      <?php endif ?>
      <span class="user-name"><?= htmlspecialchars((string) Auth::user()['username'], ENT_QUOTES, 'UTF-8') ?></span>
      <form class="inline-form" method="post" action="<?= $base ?>?r=logout">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
        <button class="link-button" type="submit">Logout</button>
      </form>
    <?php else: ?>
      <a href="<?= $base ?>?r=login">Login</a>
      <a class="button" href="<?= $base ?>?r=register">Register</a>
    <?php endif ?>
  </nav>
</header>
<main class="container">
<?php if ($success): ?><div class="alert success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div><?php endif ?>
<?php if ($error): ?><div class="alert error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif ?>

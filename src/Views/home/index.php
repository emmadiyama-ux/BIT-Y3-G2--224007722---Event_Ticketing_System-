<?php use App\Support\Auth; ?>
<section class="home-hero">
  <div class="home-hero-copy">
    <p class="eyebrow">Welcome to Your Special Place!</p>
    <h1>Where Every Event Becomes a Beautiful Memory.</h1>
    <p class="home-intro">Find Your Joy, Book Your Ticket, and Let the Magic Begin.</p>
    <div class="home-hero-actions">
      <a class="button" href="index.php?r=events">Find your favorite event</a>
      <?php if (Auth::check()): ?>
        <a class="button secondary" href="index.php?r=dashboard">Go to dashboard</a>
      <?php else: ?>
        <a class="home-text-link" href="index.php?r=register">Create an account</a>
      <?php endif ?>
    </div>
  </div>
  <div class="home-hero-art">
    <img class="home-hero-image" src="assets/images/ticket-booking.svg" alt="Illustration of a live event and a ticket ready to book">
  </div>
</section>

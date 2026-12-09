<section class="auth-shell" aria-labelledby="login-title">
  <aside class="auth-showcase" aria-label="Event ticketing">
    <div class="auth-showcase-content">
      <span class="auth-kicker">Event Ticketing System</span>
      <h2>Turn plans into memorable moments.</h2>
      <p>Discover events, reserve your place, and keep every ticket in one secure account.</p>
      <div class="auth-feature-list">
        <span><b aria-hidden="true">01</b> Browse upcoming events</span>
        <span><b aria-hidden="true">02</b> Choose your perfect ticket</span>
        <span><b aria-hidden="true">03</b> Manage bookings easily</span>
      </div>
    </div>
  </aside>

  <div class="auth-panel">
    <div class="auth-panel-inner">
      <p class="auth-eyebrow">Welcome back</p>
      <h1 id="login-title">Sign in to your account</h1>
      <p class="auth-subtitle">Enter your details to continue to the event dashboard.</p>

      <?php if (!empty($errors['login'])): ?>
        <div class="alert error auth-alert" role="alert"><?= htmlspecialchars($errors['login'], ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif ?>

      <form class="auth-form" method="post" autocomplete="off" data-autofill-guard novalidate>
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars(\App\Support\Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">

        <div class="auth-field">
          <label for="login-email">Email address</label>
          <input
            id="login-email"
            type="email"
            name="email"
            placeholder="name@example.com"
            autocomplete="off"
            required
            aria-describedby="<?= !empty($errors['email']) ? 'login-email-error' : '' ?>"
          >
          <?php if (!empty($errors['email'])): ?>
            <small class="field-error" id="login-email-error"><?= htmlspecialchars($errors['email'], ENT_QUOTES, 'UTF-8') ?></small>
          <?php endif ?>
        </div>

        <div class="auth-field">
          <div class="auth-label-row">
            <label for="login-password">Password</label>
          </div>
          <div class="password-field">
            <input
              id="login-password"
              type="password"
              name="password"
              placeholder="Enter your password"
              autocomplete="off"
              required
              aria-describedby="<?= !empty($errors['password']) ? 'login-password-error' : '' ?>"
            >
            <button class="password-toggle" type="button" aria-label="Show password" aria-pressed="false">Show</button>
          </div>
          <?php if (!empty($errors['password'])): ?>
            <small class="field-error" id="login-password-error"><?= htmlspecialchars($errors['password'], ENT_QUOTES, 'UTF-8') ?></small>
          <?php endif ?>
        </div>

        <button class="auth-submit" type="submit">
          <span>Sign in</span>
          <span aria-hidden="true">→</span>
        </button>
      </form>

      <p class="login-register-prompt">New to Event Tickets? <a href="index.php?r=register">Create an account</a></p>
    </div>
  </div>
</section>

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('[data-autofill-guard] input:not([type="hidden"])').forEach((input) => {
    input.readOnly = true;
    input.value = '';
    input.addEventListener('focus', () => {
      input.readOnly = false;
    }, { once: true });
  });

  document.querySelectorAll('.password-toggle').forEach((toggle) => {
    toggle.addEventListener('click', () => {
      const field = toggle.parentElement?.querySelector('input');
      if (!field) return;
      const show = field.type === 'password';
      field.type = show ? 'text' : 'password';
      toggle.textContent = show ? 'Hide' : 'Show';
      toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      toggle.setAttribute('aria-pressed', String(show));
    });
  });

  const toggle = document.querySelector('.nav-toggle');
  const nav = document.querySelector('#main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('open');
      toggle.setAttribute('aria-expanded', String(open));
    });
  }

  document.querySelectorAll('form').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!form.checkValidity()) {
        event.preventDefault();
        form.reportValidity();
      }
    });
  });

  const search = document.querySelector('#event-search');
  const grid = document.querySelector('#event-grid');
  const status = document.querySelector('#search-status');
  if (!search || !grid || !status) return;

  let timer;
  let controller;
  search.addEventListener('input', () => {
    window.clearTimeout(timer);
    timer = window.setTimeout(async () => {
      if (controller) controller.abort();
      controller = new AbortController();
      status.textContent = 'Searching...';
      try {
        const response = await fetch(`index.php?r=api/events/search&q=${encodeURIComponent(search.value)}`, {
          signal: controller.signal,
          headers: { 'Accept': 'application/json' }
        });
        if (!response.ok) throw new Error(`Search failed (${response.status})`);
        const payload = await response.json();
        if (!payload.success) throw new Error(payload.error || 'Search failed.');
        if (payload.data.length === 0) {
          grid.innerHTML = '<p>No events found.</p>';
          status.textContent = 'No matching events.';
          return;
        }
        grid.innerHTML = payload.data.map((event) => `
          <article class="card event-card">
            <p class="meta">${escapeHtml(new Date(event.event_date).toLocaleString())}</p>
            <h2>${escapeHtml(event.title)}</h2>
            <p>${escapeHtml(event.venue)}</p>
            <p class="price">${event.starting_price === null ? 'Ticket prices pending admin setup' : 'Tickets from RWF ' + Number(event.starting_price).toFixed(2)}</p>
            <a class="button" href="index.php?r=event&id=${encodeURIComponent(event.event_id)}#ticket-options">Choose ticket</a>
          </article>
        `).join('');
        status.textContent = `${payload.data.length} event(s) found.`;
      } catch (error) {
        if (error.name !== 'AbortError') {
          status.textContent = 'Could not load events. Please try again.';
        }
      }
    }, 300);
  });

  function escapeHtml(value) {
    const element = document.createElement('div');
    element.textContent = String(value);
    return element.innerHTML;
  }
});

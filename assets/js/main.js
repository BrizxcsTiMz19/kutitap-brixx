// ============================================================
// main.js: plain JavaScript for kutitap (no libraries)
//   1. Mobile menu toggle
//   2. Contact form checks (same rules as contact.php)
//   3. Back-to-top button
//   4. Scroll reveal: cards fade up as they scroll into view
//   5. Header gets a shadow once you scroll down
//
// Remember: these JavaScript checks are only for convenience.
// The real protection is the PHP validation in contact.php,
// because anyone can turn JavaScript off or send data directly.
// ============================================================

// The script tag is at the end of <body>, so the page HTML is already loaded here.


/* ---------- 1. Mobile menu toggle ---------- */
(function () {
  const button = document.querySelector('.menu-toggle');
  const nav = document.getElementById('main-nav');
  if (!button || !nav) return;

  function setOpen(open) {
    nav.classList.toggle('is-open', open);
    // aria-expanded tells screen readers whether the menu is open
    button.setAttribute('aria-expanded', String(open));
  }

  button.addEventListener('click', function () {
    const isOpen = button.getAttribute('aria-expanded') === 'true';
    setOpen(!isOpen);
  });

  // Escape key closes the menu and puts focus back on the button
  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && nav.classList.contains('is-open')) {
      setOpen(false);
      button.focus();
    }
  });

  // Close the menu when the screen becomes desktop width, so it doesn't
  // reappear already open when the window is narrowed again (review fix #7).
  // 900px matches the desktop breakpoint in style.css.
  const desktop = window.matchMedia('(min-width: 900px)');
  desktop.addEventListener('change', function (event) {
    if (event.matches) setOpen(false);
  });
})();


/* ---------- 2. Contact form checks ---------- */
(function () {
  const form = document.getElementById('contact-form');
  if (!form) return;

  // Same limits and messages as contact.php
  const MAX_NAME = 100;
  const MAX_MESSAGE = 3000;
  // Simple email shape check: something@something.something
  // (PHP's filter_var does the strict check on the server)
  const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  // Count characters the way PHP's mb_strlen does (emoji count as 1)
  const length = (text) => Array.from(text).length;

  // Each rule returns an error message, or '' if the value is fine
  const rules = {
    name(value) {
      if (value === '') return 'Please enter your name.';
      if (length(value) > MAX_NAME) return `Name must be ${MAX_NAME} characters or fewer.`;
      return '';
    },
    email(value) {
      if (value === '') return 'Please enter your email address.';
      if (!EMAIL_PATTERN.test(value)) return 'Please enter a valid email address, like name@example.com.';
      return '';
    },
    topic(value) {
      return value === '' ? 'Please choose what your message is about.' : '';
    },
    message(value) {
      // Not needed when the topic is "Just keep me updated"
      if (value === '' && form.elements.topic.value !== 'updates') return 'Please write a message.';
      if (length(value) > MAX_MESSAGE) return `Message must be ${MAX_MESSAGE} characters or fewer.`;
      return '';
    },
    // Optional, but if filled in it must be a full http(s) link (PHP checks it properly)
    channel(value) {
      if (value === '') return '';
      return /^https?:\/\/\S+\.\S+/i.test(value) && length(value) <= 200
        ? '' : 'Please enter a full link, like https://kumu.live/yourname.';
    },
    // Tick box: the value passed in is 'yes' when ticked, '' when not
    consent(value) {
      return value === 'yes' ? '' : 'Please confirm you are 18 or older, or have a parent or guardian’s permission.';
    },
  };

  // The value of a field by name. A tick box gives 'yes' when ticked;
  // a group of radio buttons (the topic chips) gives the chosen value, or ''.
  function valueOf(name) {
    const field = form.elements[name];
    if (field.type === 'checkbox') return field.checked ? 'yes' : '';
    return (field.value || '').trim();
  }

  // Where to show a field's error: the field itself, or for radio buttons
  // their surrounding <fieldset id="topic-group">
  function targetOf(name) {
    const field = form.elements[name];
    if (!field) return null;
    return field.tagName ? field : document.getElementById(name + '-group');
  }

  // Show or clear the error under one field.
  // Uses the same HTML as the PHP errors: <p class="form-error" id="name-error">
  function showError(field, message) {
    // The topic chips sit in <fieldset id="topic-group">; their error is "topic-error", as in contact.php
    const errorId = field.id.replace(/-group$/, '') + '-error';
    let errorEl = document.getElementById(errorId);

    if (message) {
      if (!errorEl) {
        errorEl = document.createElement('p');
        errorEl.className = 'form-error';
        errorEl.id = errorId;
        if (field.type === 'checkbox' || field.tagName === 'FIELDSET') {
          field.closest('.form-field').appendChild(errorEl);   // after the label or chips, not in between
        } else {
          field.insertAdjacentElement('afterend', errorEl);
        }
      }
      errorEl.textContent = message;     // textContent, never innerHTML: no HTML injection
      field.setAttribute('aria-invalid', 'true');
      field.setAttribute('aria-describedby', errorId);
    } else {
      if (errorEl) errorEl.remove();
      field.removeAttribute('aria-invalid');
      field.removeAttribute('aria-describedby');
    }
  }

  function checkField(name) {
    const message = rules[name](valueOf(name));
    showError(targetOf(name), message);
    updateErrorBanner();
    return message === '';
  }

  // The server's "Please fix the highlighted fields" banner: hide it once
  // no field has an error any more (review fix #6).
  function updateErrorBanner() {
    const banner = document.getElementById('field-errors-alert');
    if (banner && !form.querySelector('[aria-invalid="true"]')) {
      banner.hidden = true;
    }
  }

  // On submit: check every field. If any fail, stop the form and focus the first problem.
  form.addEventListener('submit', function (event) {
    let firstInvalid = null;

    Object.keys(rules).forEach(function (name) {
      if (targetOf(name) && !checkField(name) && !firstInvalid) {
        firstInvalid = name;
      }
    });

    if (firstInvalid) {
      event.preventDefault();
      const field = form.elements[firstInvalid];
      (field.tagName ? field : field[0]).focus();   // radio group: focus the first chip
      return;
    }

    // Email-app mode (the site can't send messages itself yet): write the email for them
    if (form.dataset.mailto) {
      event.preventDefault();
      const label = (name) => {
        const f = form.elements[name];
        if (!f || !f.value) return 'Not given';
        if (f.tagName === 'SELECT') return f.options[f.selectedIndex].text;
        if (!f.tagName) return form.querySelector('input[name="' + name + '"]:checked').parentElement.textContent.trim();
        return f.value.trim();
      };
      const body = [
        'Name: ' + label('name'),
        'Email: ' + label('email'),
        'Who I am: ' + label('topic'),
        'Streams on: ' + label('platform'),
        'Streams: ' + label('content'),
        'Channel: ' + label('channel'),
        '',
        form.elements.message.value.trim() || '(No message: please keep me updated)',
      ].join('\n');
      window.location.href = 'mailto:' + form.dataset.mailto
        + '?subject=' + encodeURIComponent('Kutitap website: ' + label('topic'))
        + '&body=' + encodeURIComponent(body);
    }
  });

  // While typing: once a field has an error, re-check it so the error
  // disappears as soon as it is fixed (no nagging before the first submit).
  Object.keys(rules).forEach(function (name) {
    const target = targetOf(name);
    if (!target || name === 'topic') return;
    const eventName = target.tagName === 'SELECT' || target.type === 'checkbox' ? 'change' : 'input';
    target.addEventListener(eventName, function () {
      if (target.getAttribute('aria-invalid') === 'true') checkField(name);
    });
  });

  // Topic chips: re-check, show the streamer questions only when they apply,
  // and clear a "Please write a message" error once "Keep me updated" is picked.
  const streamFields = document.getElementById('stream-fields');
  function onTopicChange() {
    const topic = valueOf('topic');
    if (streamFields) streamFields.hidden = topic !== '' && topic !== 'creator';
    const group = targetOf('topic');
    if (group && group.getAttribute('aria-invalid') === 'true') checkField('topic');
    if (form.elements.message.getAttribute('aria-invalid') === 'true') checkField('message');
  }
  form.querySelectorAll('input[name="topic"]').forEach(function (radio) {
    radio.addEventListener('change', onTopicChange);
  });
  onTopicChange();
})();


/* ---------- 3. Back-to-top button ---------- */
(function () {
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'back-to-top';
  button.setAttribute('aria-label', 'Back to top');
  button.innerHTML = '<span aria-hidden="true">↑</span>';   // fixed text we wrote: safe
  document.body.appendChild(button);

  // Only show it after scrolling down a bit.
  // requestAnimationFrame waits for the browser's next paint before reading scrollY.
  // Reading it straight after adding the button forced an extra layout pass
  // (Lighthouse: "forced reflow"), and it also stops the check running
  // dozens of times per second while scrolling.
  let ticking = false;
  function update() {
    button.classList.toggle('is-visible', window.scrollY > 400);
    ticking = false;
  }
  function requestUpdate() {
    if (!ticking) {
      ticking = true;
      requestAnimationFrame(update);
    }
  }
  // No check on page load: pages open at the top (button hidden), and if the browser
  // restores an earlier scroll position it fires a 'scroll' event, which runs the check.
  window.addEventListener('scroll', requestUpdate, { passive: true });

  // Smooth scroll, unless the visitor has asked their device to reduce motion
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  button.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' });
    // Move keyboard focus to the top too, so Tab continues from the start
    const logo = document.querySelector('.logo');
    if (logo) logo.focus({ preventScroll: true });
  });
})();


/* ---------- 4. Scroll reveal ---------- */
// Cards and bands fade up as they scroll into view.
// Skipped if the visitor asked their device to reduce motion, or the browser
// is too old for IntersectionObserver: then everything simply stays visible.
(function () {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduceMotion || !('IntersectionObserver' in window)) return;

  // Not the title screen: it should be visible straight away
  const items = document.querySelectorAll('main section:not(.title-screen) .card, main .highlight, main .cta-band, main .hub-tile, main .channel, main .feature, main .step, main .country, main .pass, main .levels, main .level, main .ticket, main .quest li, main .scoreboard, main .stats, main .door-grid, main .rule-grid, main .ready-card, main .agenda, main .fact-chips');

  // IntersectionObserver tells us when an item enters the screen,
  // without checking positions on every scroll (which would slow the page).
  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);   // animate once only
      }
    });
  }, { rootMargin: '0px 0px -8% 0px' });

  items.forEach(function (item, i) {
    item.classList.add('reveal');
    // Small delay per column so cards in a row appear one after another
    item.style.setProperty('--delay', (i % 3) * 0.08 + 's');
    observer.observe(item);
  });
})();


/* ---------- 5. Header shadow on scroll ---------- */
// A tiny invisible marker sits at the very top of the page. When it scrolls out
// of view, the header gets the "is-scrolled" class (shadow + smaller logo).
// IntersectionObserver avoids reading the scroll position on every scroll event.
(function () {
  const header = document.querySelector('.site-header');
  if (!header || !('IntersectionObserver' in window)) return;

  const marker = document.createElement('div');
  marker.setAttribute('aria-hidden', 'true');
  marker.style.cssText = 'position:absolute;top:0;left:0;width:1px;height:8px;';
  document.body.prepend(marker);

  new IntersectionObserver(function (entries) {
    header.classList.toggle('is-scrolled', !entries[0].isIntersecting);
  }).observe(marker);
})();


/* ---------- 6. "Hear it" buttons (home page word card) ---------- */
// Uses the browser's built-in speech, if it has one. Otherwise the button stays hidden.
(function () {
  if (!('speechSynthesis' in window)) return;
  document.querySelectorAll('[data-say]').forEach(function (button) {
    button.hidden = false;
    button.addEventListener('click', function () {
      const voice = new SpeechSynthesisUtterance(button.dataset.say);
      voice.lang = 'fil-PH';     // Filipino, if the device has that voice
      voice.rate = 0.8;
      window.speechSynthesis.cancel();
      window.speechSynthesis.speak(voice);
    });
  });
})();


/* ---------- 6b. City clocks (About page) ---------- */
// The server prints the time when the page loads; this keeps it up to date,
// and switches the card between day (sun) and night (moon).
(function () {
  const cities = document.querySelectorAll(".city[data-zone]");
  if (!cities.length || !window.Intl) return;
  function tick() {
    cities.forEach(function (city) {
      const zone = city.dataset.zone;
      const time = new Intl.DateTimeFormat("en-US", { timeZone: zone, hour: "numeric", minute: "2-digit" }).format(new Date());
      const hour = Number(new Intl.DateTimeFormat("en-US", { timeZone: zone, hour: "numeric", hourCycle: "h23" }).format(new Date()));
      const isDay = hour >= 6 && hour < 18;
      city.querySelector(".city-clock").textContent = time;
      city.querySelector(".city-sky").textContent = isDay ? "☀️" : "🌙";
      city.classList.toggle("is-day", isDay);
      city.classList.toggle("is-night", !isDay);
    });
  }
  tick();
  setInterval(tick, 30000);
})();


/* ---------- 6c. Programmes channel bar ---------- */
// The bar sticks just under the header, so tell CSS how tall the header is.
// Then light up the channel whose section is on screen.
(function () {
  const header = document.querySelector(".site-header");
  const setHeaderHeight = () => document.documentElement.style.setProperty("--header-h", header.offsetHeight + "px");
  if (header) { setHeaderHeight(); window.addEventListener("resize", setHeaderHeight); }

  const links = document.querySelectorAll(".channel-bar a");
  if (!links.length || !("IntersectionObserver" in window)) return;
  const byId = {};
  links.forEach(function (link) { byId[link.hash.slice(1)] = link; });

  const list = links[0].closest("ul");
  // A section counts as "current" when it crosses the middle of the screen
  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      links.forEach(function (link) { link.removeAttribute("aria-current"); });
      const link = byId[entry.target.id];
      link.setAttribute("aria-current", "true");
      // keep the lit channel in view inside the bar (phones), without moving the page
      list.scrollTo({ left: link.offsetLeft - 16, behavior: "smooth" });
    });
  }, { rootMargin: "-45% 0px -50% 0px" });
  Object.keys(byId).forEach(function (id) {
    const section = document.getElementById(id);
    if (section) observer.observe(section);
  });
})();


/* ---------- 7. Day tabs (Palooza agenda on the Events page) ---------- */
// Without JavaScript every day shows, one after another. With it, the days become
// tabs: click or use the arrow keys, and only the chosen day shows.
document.querySelectorAll('[data-tabs]').forEach(function (box) {
  const tablist = box.querySelector('[role="tablist"]');
  const tabs = Array.from(box.querySelectorAll('[role="tab"]'));
  const panels = tabs.map(function (tab) { return document.getElementById(tab.getAttribute('aria-controls')); });
  if (!tablist || !tabs.length) return;

  function select(index, moveFocus) {
    tabs.forEach(function (tab, i) {
      const on = i === index;
      tab.setAttribute('aria-selected', on ? 'true' : 'false');
      tab.tabIndex = on ? 0 : -1;
      panels[i].hidden = !on;
    });
    if (moveFocus) tabs[index].focus();
  }

  tabs.forEach(function (tab, i) {
    tab.addEventListener('click', function () { select(i, false); });
    tab.addEventListener('keydown', function (event) {
      const keys = { ArrowRight: i + 1, ArrowLeft: i - 1, Home: 0, End: tabs.length - 1 };
      if (!(event.key in keys)) return;
      event.preventDefault();
      select((keys[event.key] + tabs.length) % tabs.length, true);
    });
  });

  tablist.hidden = false;   // show the tab buttons only now that they work
  select(0, false);
});


/* ---------- 8. Count-up numbers (home page) ---------- */
// The real number is already in the HTML. When it scrolls into view we briefly
// count up from 0 to it. Skipped for people who prefer less motion.
(function () {
  const numbers = document.querySelectorAll('[data-count]');
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!numbers.length || reduceMotion || !('IntersectionObserver' in window)) return;

  const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) return;
      observer.unobserve(entry.target);
      const el = entry.target;
      const target = Number(el.dataset.count);
      const start = performance.now();
      const duration = 900;
      (function tick(now) {
        const progress = Math.min((now - start) / duration, 1);
        el.textContent = Math.round(target * (1 - Math.pow(1 - progress, 3)));   // ease-out
        if (progress < 1) requestAnimationFrame(tick);
      })(start);
    });
  }, { threshold: 0.6 });

  numbers.forEach(function (el) { observer.observe(el); });
})();

/* ---------- 9. Copy the email address (Contact page) ---------- */
// The button is hidden until JavaScript runs, because it can't work without it.
(function () {
  const btn = document.querySelector(".copy-btn[data-copy]");
  if (!btn || !navigator.clipboard) return;
  const label = btn.textContent;
  btn.hidden = false;
  btn.addEventListener("click", function () {
    navigator.clipboard.writeText(btn.dataset.copy).then(function () {
      btn.textContent = "Copied ✓";
      setTimeout(function () { btn.textContent = label; }, 2000);
    });
  });
})();

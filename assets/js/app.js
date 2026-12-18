/* Book Personality Match - front-end behaviour (vanilla JavaScript, no libraries) */
(function () {
    'use strict';

    var $ = function (sel, ctx) { return (ctx || document).querySelector(sel); };
    var $$ = function (sel, ctx) { return Array.prototype.slice.call((ctx || document).querySelectorAll(sel)); };

    /* ---------- Navigation toggle ---------- */
    var navToggle = $('[data-nav-toggle]');
    var nav = $('#site-nav');
    if (navToggle && nav) {
        navToggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    /* ---------- Theme toggle (remembered in localStorage) ---------- */
    var themeBtn = $('[data-theme-toggle]');
    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
            var root = document.documentElement;
            var current = root.getAttribute('data-theme');
            if (!current) {
                current = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }
            var next = current === 'dark' ? 'light' : 'dark';
            root.setAttribute('data-theme', next);
            try { localStorage.setItem('bm-theme', next); } catch (e) { /* ignore */ }
        });
    }

    /* ---------- Dismissible alerts ---------- */
    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-dismiss]');
        if (btn) {
            var alertBox = btn.closest('.alert');
            if (alertBox) { alertBox.remove(); }
        }
    });

    /* ---------- Confirm dialogs on destructive forms ---------- */
    $$('form[data-confirm]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (e.defaultPrevented) { return; }
            if (!window.confirm(form.getAttribute('data-confirm'))) { e.preventDefault(); }
        });
    });

    /* ---------- Show / hide password ---------- */
    $$('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = $(btn.getAttribute('data-toggle-password'));
            if (!input) { return; }
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Hide' : 'Show';
        });
    });

    /* ---------- Password strength meter ---------- */
    function strengthLevel(pw) {
        var score = 0;
        if (pw.length >= 8) { score++; }
        if (/[a-z]/i.test(pw) && /\d/.test(pw)) { score++; }
        if (pw.length >= 12) { score++; }
        if (/[^A-Za-z0-9]/.test(pw) && /[A-Z]/.test(pw)) { score++; }
        return pw.length === 0 ? 0 : Math.max(1, score);
    }
    $$('[data-strength]').forEach(function (input) {
        var meter = $(input.getAttribute('data-strength'));
        if (!meter) { return; }
        var bar = $('span', meter);
        input.addEventListener('input', function () {
            var level = strengthLevel(input.value);
            meter.setAttribute('data-level', level);
            bar.style.width = (level * 25) + '%';
        });
    });

    /* ---------- Character counters ---------- */
    $$('[data-counter]').forEach(function (area) {
        var out = $(area.getAttribute('data-counter'));
        if (!out) { return; }
        var update = function () { out.textContent = area.value.length; };
        area.addEventListener('input', update);
        update();
    });

    /* ==========================================================
       Client-side form validation
       (the server validates everything again - this is only for
       instant feedback)
       ========================================================== */
    function errorBox(el) {
        var field = el.closest('.field') || el.parentNode;
        var box = $('.field-error', field);
        if (!box) {
            box = document.createElement('p');
            box.className = 'field-error';
            box.setAttribute('role', 'alert');
            field.appendChild(box);
        }
        return box;
    }

    function setError(el, message) {
        var box = errorBox(el);
        box.textContent = message || '';
        if (el.tagName !== 'FIELDSET') {
            if (message) { el.setAttribute('aria-invalid', 'true'); } else { el.removeAttribute('aria-invalid'); }
        }
        return message;
    }

    /* Returns an error message for one control / group, or '' when valid. */
    function checkField(el) {
        if (el.disabled) { return ''; }

        // Checkbox groups: <fieldset data-min data-max>
        if (el.tagName === 'FIELDSET' && (el.hasAttribute('data-min') || el.hasAttribute('data-max'))) {
            var checked = $$('input[type="checkbox"]:checked', el).length;
            var min = parseInt(el.getAttribute('data-min'), 10) || 0;
            var max = parseInt(el.getAttribute('data-max'), 10) || 0;
            var what = el.getAttribute('data-name') || 'option';
            if (min && checked < min) { return 'Pick at least ' + min + ' ' + what + (min > 1 ? 's' : '') + '.'; }
            if (max && checked > max) { return 'Pick up to ' + max + ' ' + what + 's.'; }
            return '';
        }

        // Radio groups (required)
        if (el.type === 'radio') {
            if (!el.required) { return ''; }
            var group = $$('input[type="radio"][name="' + el.name.replace(/"/g, '\\"') + '"]', el.form);
            return group.some(function (r) { return r.checked; }) ? '' : 'Please choose an option.';
        }

        if (el.type === 'checkbox') { return ''; }

        var value = el.value;
        var trimmed = el.type === 'password' ? value : value.trim();

        if (el.required && trimmed === '') { return 'This field is required.'; }
        if (trimmed === '') { return ''; }

        if (el.minLength > 0 && trimmed.length < el.minLength) {
            return 'Use at least ' + el.minLength + ' characters.';
        }
        if (el.maxLength > 0 && trimmed.length > el.maxLength) {
            return 'Use at most ' + el.maxLength + ' characters.';
        }
        if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(trimmed)) {
            return 'Enter a valid email address.';
        }
        if (el.type === 'number') {
            var n = Number(trimmed);
            if (isNaN(n)) { return 'Enter a number.'; }
            if (el.min !== '' && n < Number(el.min)) { return 'Must be at least ' + el.min + '.'; }
            if (el.max !== '' && n > Number(el.max)) { return 'Must be at most ' + el.max + '.'; }
        }
        if (el.hasAttribute('data-password-rule') && !(/[A-Za-z]/.test(value) && /\d/.test(value))) {
            return 'Use at least one letter and one number.';
        }
        if (el.hasAttribute('data-match')) {
            var other = $(el.getAttribute('data-match'));
            if (other && other.value !== value) { return 'Passwords do not match.'; }
        }
        return '';
    }

    /* Collect the controls that need checking inside a container. */
    function controlsIn(container) {
        var list = [];
        $$('fieldset[data-min], fieldset[data-max]', container).forEach(function (f) { list.push(f); });
        var seenRadio = {};
        $$('input, select, textarea', container).forEach(function (el) {
            if (el.type === 'hidden' || el.type === 'submit' || el.type === 'button' || el.type === 'checkbox') { return; }
            if (el.type === 'radio') {
                if (seenRadio[el.name]) { return; }
                seenRadio[el.name] = true;
            }
            list.push(el);
        });
        return list;
    }

    /* Validate a container; returns the first invalid element or null. */
    function validateIn(container) {
        var firstBad = null;
        controlsIn(container).forEach(function (el) {
            var msg = checkField(el);
            var target = el.type === 'radio' ? (el.closest('fieldset') || el) : el;
            setError(target, msg);
            if (msg && !firstBad) { firstBad = el; }
        });
        return firstBad;
    }

    $$('form[data-validate]').forEach(function (form) {
        // Live feedback once the user leaves a field.
        form.addEventListener('focusout', function (e) {
            var el = e.target;
            if (!el.matches || !el.matches('input[type="text"], input[type="email"], input[type="password"], input[type="number"], textarea, select')) { return; }
            if (el.value === '' && !el.required) { setError(el, ''); return; }
            setError(el, checkField(el));
        });
        form.addEventListener('input', function (e) {
            var el = e.target;
            if (el.getAttribute && el.getAttribute('aria-invalid') === 'true') { setError(el, checkField(el)); }
        });
        form.addEventListener('change', function (e) {
            var el = e.target;
            var group = el.closest && el.closest('fieldset');
            if (!group) { return; }
            if (el.type === 'checkbox' && (group.hasAttribute('data-min') || group.hasAttribute('data-max'))) {
                setError(group, checkField(group));
            } else if (el.type === 'radio') {
                setError(group, '');
            }
        });

        // Not for the quiz: it has its own step-by-step validation below.
        if (form.hasAttribute('data-quiz')) { return; }
        form.addEventListener('submit', function (e) {
            var bad = validateIn(form);
            if (bad) {
                e.preventDefault();
                (bad.focus ? bad : $('input', bad)).focus();
            }
        });
    });

    /* ==========================================================
       Quiz wizard
       ========================================================== */
    var quiz = $('form[data-quiz]');
    if (quiz && document.documentElement.classList.contains('js')) {
        var steps = $$('.quiz-step', quiz);
        var prev = $('[data-prev]', quiz);
        var next = $('[data-next]', quiz);
        var submit = $('[data-submit]', quiz);
        var bar = $('.quiz-progress-bar', quiz);
        var label = $('[data-step-label]', quiz);
        var current = 0;

        // Limit how many checkboxes can be ticked in a group with data-max.
        $$('fieldset[data-max]', quiz).forEach(function (group) {
            var max = parseInt(group.getAttribute('data-max'), 10);
            var boxes = $$('input[type="checkbox"]', group);
            var sync = function () {
                var count = boxes.filter(function (b) { return b.checked; }).length;
                boxes.forEach(function (b) { b.disabled = !b.checked && count >= max; });
            };
            group.addEventListener('change', sync);
            sync();
        });

        var show = function (index, focus) {
            current = Math.max(0, Math.min(index, steps.length - 1));
            steps.forEach(function (s, i) { s.hidden = i !== current; });
            prev.hidden = current === 0;
            next.hidden = current === steps.length - 1;
            submit.hidden = current !== steps.length - 1;
            bar.style.width = ((current + 1) / steps.length * 100) + '%';
            label.textContent = 'Step ' + (current + 1) + ' of ' + steps.length + ' · ' + (steps[current].getAttribute('data-step-title') || '');
            if (focus) {
                var h = $('h2', steps[current]);
                if (h) { h.setAttribute('tabindex', '-1'); h.focus(); }
                window.scrollTo({ top: Math.max(0, quiz.getBoundingClientRect().top + window.pageYOffset - 90), behavior: 'smooth' });
            }
        };

        // If the server sent the form back with errors, open the first step that has one.
        var startStep = 0;
        for (var i = 0; i < steps.length; i++) {
            if ($('.field-error:not(:empty)', steps[i])) { startStep = i; break; }
        }
        show(startStep, false);

        next.addEventListener('click', function () {
            var bad = validateIn(steps[current]);
            if (bad) { (bad.focus ? bad : $('input', bad)).focus(); return; }
            show(current + 1, true);
        });
        prev.addEventListener('click', function () { show(current - 1, true); });

        quiz.addEventListener('submit', function (e) {
            for (var s = 0; s < steps.length; s++) {
                var bad = validateIn(steps[s]);
                if (bad) {
                    e.preventDefault();
                    show(s, false);
                    (bad.focus ? bad : $('input', bad)).focus();
                    return;
                }
            }
        });

        // Enter inside the quiz should go to the next step, not submit early.
        quiz.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && e.target.tagName === 'INPUT' && current < steps.length - 1) {
                e.preventDefault();
                next.click();
            }
        });
    }

    /* ==========================================================
       Live search / filter on the "Browse books" page (AJAX)
       ========================================================== */
    var filterForm = $('#filter-form');
    var results = $('#book-results');
    if (filterForm && results && window.fetch && window.URLSearchParams) {
        var api = filterForm.getAttribute('data-api');
        var timer = null;
        var controller = null;

        var queryString = function () {
            var params = new URLSearchParams();
            new FormData(filterForm).forEach(function (value, key) {
                if (value !== '') { params.append(key, value); }
            });
            return params.toString();
        };

        var load = function (qs) {
            if (controller && controller.abort) { controller.abort(); }
            controller = window.AbortController ? new AbortController() : null;
            results.classList.add('is-loading');
            results.setAttribute('aria-busy', 'true');

            fetch(api + (qs ? '?' + qs : ''), {
                headers: { 'X-Requested-With': 'fetch' },
                signal: controller ? controller.signal : undefined,
                credentials: 'same-origin'
            })
                .then(function (r) { if (!r.ok) { throw new Error('HTTP ' + r.status); } return r.json(); })
                .then(function (data) {
                    results.innerHTML = data.html;
                    results.classList.remove('is-loading');
                    results.setAttribute('aria-busy', 'false');
                    if (window.history && history.replaceState) {
                        history.replaceState(null, '', location.pathname + (qs ? '?' + qs : ''));
                    }
                })
                .catch(function (err) {
                    if (err && err.name === 'AbortError') { return; }
                    // Fall back to a normal page load if anything goes wrong.
                    window.location.href = location.pathname + (qs ? '?' + qs : '');
                });
        };

        filterForm.addEventListener('submit', function (e) { e.preventDefault(); load(queryString()); });
        filterForm.addEventListener('input', function (e) {
            if (e.target.type === 'search') {
                clearTimeout(timer);
                timer = setTimeout(function () { load(queryString()); }, 250);
            }
        });
        filterForm.addEventListener('change', function (e) {
            if (e.target.tagName === 'SELECT') { load(queryString()); }
        });
        results.addEventListener('click', function (e) {
            var link = e.target.closest('.pagination a');
            if (!link) { return; }
            e.preventDefault();
            load(new URL(link.href, location.href).search.replace(/^\?/, ''));
            window.scrollTo({ top: Math.max(0, filterForm.getBoundingClientRect().top + window.pageYOffset - 90), behavior: 'smooth' });
        });
    }

    /* ==========================================================
       Genre filter chips on the "My matches" page (instant, no reload)
       ========================================================== */
    var chipBar = $('[data-rec-filter]');
    var recList = $('[data-rec-list]');
    if (chipBar && recList) {
        var cards = $$('.rec-card', recList);
        var countEl = $('[data-rec-count]');
        var emptyEl = $('[data-rec-empty]');
        chipBar.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-genre]');
            if (!btn) { return; }
            var genre = btn.getAttribute('data-genre');
            $$('[data-genre]', chipBar).forEach(function (b) { b.classList.toggle('is-active', b === btn); });
            var visible = 0;
            cards.forEach(function (card) {
                var ids = (card.getAttribute('data-genres') || '').split(',');
                var show = genre === '' || ids.indexOf(genre) !== -1;
                card.classList.toggle('is-hidden', !show);
                if (show) { visible++; }
            });
            if (countEl) { countEl.textContent = visible + ' match' + (visible === 1 ? '' : 'es'); }
            if (emptyEl) { emptyEl.classList.toggle('is-hidden', visible !== 0); }
        });
    }
})();

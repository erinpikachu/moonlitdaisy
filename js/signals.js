/**
 * Moonlit Daisy — Signal Client
 *
 * Fetches the abstract "signal" state from the WP REST endpoint and updates the
 * Observatory CRT UI without affecting overall page layout.
 *
 * Endpoint:
 *   GET /wp-json/moonlit/v1/signal
 *
 * UI behavior:
 * - Swaps CRT state class (is-calm / is-drifting / is-charged / is-veiled / is-dormant)
 * - Updates the state label text
 * - Updates "Last sync" line (relative time)
 * - Renders a small rolling log (if provided)
 *
 * Failure strategy:
 * - If the API fails, gracefully fall back to VEILED and show "unavailable"
 * - No hard crashes, no layout shifts
 */

(() => {
  'use strict';

  /**
   * Configuration
   * Keep these in one place so changing the endpoint/classes is painless.
   */
  const CONFIG = {
    endpoint: '/wp-json/moonlit/v1/signal',
    defaultState: 'VEILED',
    // Map API states to CSS classes on the CRT element
    stateClassMap: {
      CALM: 'is-calm',
      DRIFTING: 'is-drifting',
      CHARGED: 'is-charged',
      VEILED: 'is-veiled',
      DORMANT: 'is-dormant',
    },
  };

  /**
   * DOM lookup.
   * If any required element is missing, bail silently (page may not be /signal).
   */
  const els = {
    crt: document.getElementById('signalCrt'),
    state: document.getElementById('signalState'),
    sync: document.getElementById('signalSync'),
    log: document.getElementById('signalLog'),
    hint: document.getElementById('signalHint'),
  };
  const rawToggle = document.getElementById('rawToggle');
  const rawPanel  = document.getElementById('rawPanel');
  const rawPre    = document.getElementById('rawPre');
  const tempC  = document.getElementById('signalTempC');


  if (!els.crt || !els.state || !els.sync) return;

  /**
   * Apply a new state to the CRT UI.
   *
   * @param {string} state - One of: CALM, DRIFTING, CHARGED, VEILED, DORMANT
   */
  function applyState(state) {
    const normalized = (typeof state === 'string' ? state : '').toUpperCase();
    const nextState = CONFIG.stateClassMap[normalized] ? normalized : CONFIG.defaultState;

    // Remove any existing state class to avoid accumulation.
    Object.values(CONFIG.stateClassMap).forEach((className) => {
      els.crt.classList.remove(className);
    });

    // Add the next state class and update the visible label.
    els.crt.classList.add(CONFIG.stateClassMap[nextState]);
    els.state.textContent = nextState;
  }

  /**
   * Convert an ISO timestamp to a short relative string.
   * This intentionally stays small and vague (fits the vibe).
   *
   * @param {string} isoString
   * @returns {string} e.g., "just now", "12 min ago", "2 hrs ago"
   */
  function timeAgo(isoString) {
    const t = Date.parse(isoString);
    if (Number.isNaN(t)) return '—';

    const minutes = Math.max(0, Math.round((Date.now() - t) / 60000));

    if (minutes < 1) return 'just now';
    if (minutes === 1) return '1 min ago';
    if (minutes < 60) return `${minutes} min ago`;

    const hours = Math.round(minutes / 60);
    return hours === 1 ? '1 hr ago' : `${hours} hrs ago`;
  }

  /**
   * Render the signal log (optional).
   * Expects an array like: [{ t: "21:00", s: "DRIFTING" }, ...]
   *
   * @param {Array<{t?: string, s?: string}>} log
   */
  function renderLog(log) {
    if (!els.log) return;

    if (!Array.isArray(log) || log.length === 0) {
      els.log.innerHTML = '';
      return;
    }

    const rowsHtml = log
      .map((row) => {
        const t = row && typeof row.t === 'string' ? row.t : '';
        const s = row && typeof row.s === 'string' ? row.s : '';
        return `
          <div class="log__row">
            <span class="log__time">${escapeHtml(t)}</span>
            <span class="log__state">${escapeHtml(s)}</span>
          </div>
        `;
      })
      .join('');

    els.log.innerHTML = `<div class="log">${rowsHtml}</div>`;
  }
  function buildRawView(data) {
    const raw = data.raw || data.debug || {};

    return {
      state: data.state,
      conditions: data.conditions,
      temperatureC: data.temperature?.c ?? raw.tempC ?? null,
      windKmh: raw.windKmh ?? null,
      weatherCode: raw.weatherCode ?? null,
      isDay: raw.isDay ?? null,
      updatedAt: data.updatedAt,
      cacheTtlSeconds: data.cache?.ttl ?? data.cache?.ttlSeconds ?? null
    };
  }

  /**
   * Minimal HTML escaping for log strings.
   * (Even though we control the backend, treat output as untrusted.)
   *
   * @param {string} str
   * @returns {string}
   */
  function escapeHtml(str) {
    return String(str)
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;')
      .replaceAll("'", '&#039;');
  }

  /**
   * Update the "Last sync" line.
   *
   * @param {string} isoTimestamp
   */
  function setSyncLine(isoTimestamp) {
    els.sync.textContent = `Last sync • ${timeAgo(isoTimestamp)}`;
  }

  /**
   * Load signal data from the API endpoint.
   *
   * @returns {Promise<{state?: string, updatedAt?: string, log?: Array}>}
   */
  async function fetchSignal() {
    const res = await fetch(CONFIG.endpoint, { cache: 'no-store' });
    if (!res.ok) throw new Error(`Signal API error: HTTP ${res.status}`);
    return res.json();
  }

  /**
   * Safe fallback UI when the API fails.
   */
  function applyFallback() {
    applyState(CONFIG.defaultState);
    els.sync.textContent = 'Last sync • unavailable';
    if (els.log) els.log.innerHTML = '';
  }

  /**
   * Main init sequence.
   * - Set immediate state to default (prevents empty UI flash)
   * - Fetch and apply live signal
   */
  async function init() {
    applyState(CONFIG.defaultState);

    try {
      const data = await fetchSignal();

      applyState(data.state);
      setSyncLine(data.updatedAt || '');
      renderLog(data.log || []);
      if (els.hint && data.conditions) {
        els.hint.textContent = data.conditions;
      }

      // Temperature (if present)
      if (tempC && data.temperature && data.temperature.c !== null) {
        tempC.textContent = `TEMP • ${Math.round(data.temperature.c)}°C`;
      }


      if (rawToggle && rawPanel && rawPre) {
        // Populate once with current fetch results
        rawPre.textContent = JSON.stringify(buildRawView(data), null, 2);

        rawToggle.addEventListener('click', () => {
          const isOpen = rawToggle.getAttribute('aria-expanded') === 'true';
          rawToggle.setAttribute('aria-expanded', String(!isOpen));

          rawPanel.hidden = isOpen;

          // Optional: change button text
          rawToggle.textContent = isOpen ? 'View raw conditions' : 'Hide raw conditions';
        });
      }


    } catch (err) {
      // Fail silently in UI, but keep a console breadcrumb for debugging.
      // Comment out if you want zero console output in production.
      console.warn('[Signal] Using fallback:', err);
      if (rawToggle && rawPanel && rawPre) {
        rawToggle.setAttribute('aria-expanded', 'false');
        rawToggle.textContent = 'View raw conditions';
        rawPanel.hidden = true;
        rawPre.textContent = '{}';
      }

      applyFallback();
    }
  }

  // Kick it off
  init();
})();

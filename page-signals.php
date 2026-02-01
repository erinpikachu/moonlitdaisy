<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package moonlitdaisy
 */

get_header('signals');
?>
<main class="signal-room">
  <div class="signal-room__bg" aria-hidden="true"></div>
  <div class="signal-room__overlay" aria-hidden="true"></div>

  <section class="signal-console" aria-label="Signal console">
    <header class="signal-console__header">
      <div class="signal-console__label">OBSERVATORY</div>
      <div class="signal-console__meta">SYS • AUX</div>
    </header>

    <div class="crt is-drifting" id="signalCrt">
      <div class="crt__scanlines" aria-hidden="true"></div>
      <div class="crt__grain" aria-hidden="true"></div>

      <div class="crt__header">
        <h1 class="crt__title">SIGNAL</h1>
        <div class="crt__readout" id="signalReadout">
          <span class="crt__pill" id="signalTempC">TEMP • —</span>
        </div>
      </div>

      <div class="crt__state">
        <span class="crt__dot" aria-hidden="true"></span>
        <span id="signalState">—</span>
      </div>
      <p class="crt__hint" id="signalHint">—</p>


      <p class="crt__sub">Updated automatically from external signals.</p>


      <div class="crt__row">
        <span id="signalSync">—</span>
        <a class="crt__btn" id="signalJson" href="/wp-json/moonlit/v1/signal" target="_blank" rel="noreferrer">
          View JSON
        </a>
      </div>

      <div class="crt__log" id="signalLog" aria-label="Signal log">
        <div class="log">
        </div>
      </div>


      <div class="crt__raw">
        <button class="crt__toggle" type="button" id="rawToggle" aria-expanded="false" aria-controls="rawPanel">
          View raw conditions
        </button>

        <div class="crt__panel" id="rawPanel" hidden>
          <pre class="crt__pre" id="rawPre">{}</pre>
        </div>
      </div>
    </div>
  </section>
</main>

<?php
get_footer('signals');

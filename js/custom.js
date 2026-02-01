const canvas = document.getElementById("twinkle-canvas");
if (!canvas) return;

const ctx = canvas.getContext("2d");

const DPR = Math.min(window.devicePixelRatio || 1, 2);
let width, height;

function resize() {
  width = canvas.clientWidth;
  height = canvas.clientHeight;

  canvas.width = Math.floor(width * DPR);
  canvas.height = Math.floor(height * DPR);

  ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
}
resize();
window.addEventListener("resize", resize);

/* -------------------------
   CONFIG
-------------------------- */
const STAR_COUNT = 26;
const MIN_SIZE = 1;
const MAX_SIZE = 2.5;

const FADE_IN = [2.5, 4.5];
const HOLD = [1.2, 2.2];
const FADE_OUT = [3.5, 6.5];

const BASE_PROB = 0.00035;
const SCROLL_BOOST = 0.0012;

/* -------------------------
   UTIL
-------------------------- */
function rand(min, max) {
  return Math.random() * (max - min) + min;
}

/* -------------------------
   STAR MODEL
-------------------------- */
class Star {
  constructor() {
    this.reset(true);
  }

  reset(initial = false) {
    this.x = rand(0, width);
    this.y = rand(0, height);
    this.size = rand(MIN_SIZE, MAX_SIZE);

    this.phase = "idle";
    this.alpha = 0;
    this.timer = initial ? rand(0, 6) : 0;
  }

  startTwinkle() {
    this.phase = "fadeIn";
    this.timer = rand(...FADE_IN);
  }

  update(dt, chance) {
    if (this.phase === "idle") {
      if (Math.random() < chance * dt) {
        this.startTwinkle();
      }
      return;
    }

    this.timer -= dt;

    if (this.phase === "fadeIn") {
      this.alpha = 1 - this.timer / FADE_IN[1];
      if (this.timer <= 0) {
        this.phase = "hold";
        this.timer = rand(...HOLD);
      }
    } else if (this.phase === "hold") {
      this.alpha = 1;
      if (this.timer <= 0) {
        this.phase = "fadeOut";
        this.timer = rand(...FADE_OUT);
      }
    } else if (this.phase === "fadeOut") {
      this.alpha = this.timer / FADE_OUT[1];
      if (this.timer <= 0) {
        this.phase = "idle";
        this.alpha = 0;
      }
    }
  }

  draw() {
    if (this.alpha <= 0) return;
    ctx.globalAlpha = this.alpha * 0.9;
    ctx.fillStyle = "#ffffff";
    ctx.fillRect(
      Math.round(this.x),
      Math.round(this.y),
      this.size,
      this.size
    );
  }
}

/* -------------------------
   INIT
-------------------------- */
const stars = Array.from({ length: STAR_COUNT }, () => new Star());

let scrollFactor = 0;
function updateScroll() {
  const max =
    document.documentElement.scrollHeight - window.innerHeight;
  scrollFactor = max > 0 ? window.scrollY / max : 0;
}
updateScroll();
window.addEventListener("scroll", updateScroll, { passive: true });

/* -------------------------
   LOOP
-------------------------- */
let last = performance.now();
function loop(now) {
  const dt = Math.min(0.05, (now - last) / 1000);
  last = now;

  ctx.clearRect(0, 0, width, height);

  const chance = BASE_PROB + scrollFactor * SCROLL_BOOST;

  for (const star of stars) {
    star.update(dt, chance);
    star.draw();
  }

  requestAnimationFrame(loop);
}
requestAnimationFrame(loop);

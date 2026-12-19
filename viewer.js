import {
  $,
  state,
  src,
  imageContext,
  stage,
  view,
  viewContext,
  clamp,
} from "./state.js";
const STOPS = {
  gray: [
    [0, 0, 0],
    [255, 255, 255],
  ],
  bone: [
    [0, 0, 0],
    [84, 84, 116],
    [167, 199, 199],
    [255, 255, 255],
  ],
  hot: [
    [0, 0, 0],
    [220, 40, 0],
    [255, 200, 0],
    [255, 255, 255],
  ],
  viridis: [
    [68, 1, 84],
    [59, 82, 139],
    [33, 145, 140],
    [94, 201, 98],
    [253, 231, 37],
  ],
};
const TABLE = {};
for (const k in STOPS) {
  const s = STOPS[k],
    t = new Uint8ClampedArray(768);
  for (let i = 0; i < 256; i++) {
    const f = (i / 255) * (s.length - 1),
      a = Math.min(Math.floor(f), s.length - 2),
      u = f - a;
    for (let c = 0; c < 3; c++)
      t[i * 3 + c] = s[a][c] + (s[a + 1][c] - s[a][c]) * u;
  }
  TABLE[k] = t;
}
// Rebuild the display pixels only when image settings change.
function render() {
  if (!state.pixels) return;
  const img = imageContext.createImageData(state.width, state.height),
    d = img.data,
    T = TABLE[state.colourMap];
  const lo = state.windowLevel - state.windowWidth / 2;
  for (let i = 0; i < state.pixels.length; i++) {
    const v = state.pixels[i];
    let k = Math.round(clamp((v - lo) / state.windowWidth, 0, 1) * 255);
    if (state.inverted) k = 255 - k;
    let r = T[k * 3],
      g = T[k * 3 + 1],
      b = T[k * 3 + 2];
    if (state.highlight && v >= state.threshold) {
      r = r * 0.4 + 255 * 0.6;
      g = g * 0.4 + 184 * 0.6;
      b = b * 0.4 + 107 * 0.6;
    }
    d[i * 4] = r;
    d[i * 4 + 1] = g;
    d[i * 4 + 2] = b;
    d[i * 4 + 3] = 255;
  }
  imageContext.putImageData(img, 0, 0);
  draw();
  drawHist();
}

// Moving and zooming only require drawing the prepared image again.
function draw() {
  const dpr = Math.min(devicePixelRatio || 1, 2),
    w = stage.clientWidth,
    h = stage.clientHeight;
  if (view.width !== w * dpr || view.height !== h * dpr) {
    view.width = w * dpr;
    view.height = h * dpr;
  }
  viewContext.setTransform(1, 0, 0, 1, 0, 0);
  viewContext.clearRect(0, 0, view.width, view.height);
  if (!state.pixels) return;
  viewContext.setTransform(
    dpr * state.zoom,
    0,
    0,
    dpr * state.zoom,
    dpr * state.offsetX,
    dpr * state.offsetY,
  );
  viewContext.imageSmoothingEnabled = state.zoom < 3;
  viewContext.drawImage(src, 0, 0);
  if (state.heatmap && $("#cam").checked) {
    viewContext.save();
    viewContext.beginPath();
    viewContext.rect(
      0,
      0,
      (state.width * $("#reveal").value) / 100,
      state.height,
    );
    viewContext.clip();
    viewContext.globalAlpha = 0.65;
    viewContext.drawImage(state.heatmap, 0, 0, state.width, state.height);
    viewContext.restore();
  }
  viewContext.lineWidth = 1.5 / state.zoom;
  viewContext.font = 12 / state.zoom + "px Consolas,monospace";
  const all = state.measurements.map((m) => [m.a, m.b]);
  if (state.firstPoint && state.cursor)
    all.push([state.firstPoint, state.cursor]);
  all.forEach(([a, b], i) => {
    viewContext.strokeStyle = viewContext.fillStyle = "#ffb86b";
    viewContext.beginPath();
    viewContext.moveTo(a.x, a.y);
    viewContext.lineTo(b.x, b.y);
    viewContext.stroke();
    for (const p of [a, b]) {
      viewContext.beginPath();
      viewContext.arc(p.x, p.y, 3 / state.zoom, 0, 7);
      viewContext.fill();
    }
    if (i < state.measurements.length)
      viewContext.fillText(
        label(a, b),
        (a.x + b.x) / 2 + 5 / state.zoom,
        (a.y + b.y) / 2 - 5 / state.zoom,
      );
  });
  hud();
}

const label = (a, b) => {
  const px = Math.hypot(a.x - b.x, a.y - b.y),
    mm = parseFloat($("#mm").value);
  return mm > 0 ? (px * mm).toFixed(1) + " mm" : px.toFixed(1) + " px";
};

function hud() {
  const c = state.cursor && state.pixels ? probe(state.cursor) : "";
  $("#hudL").textContent = state.pixels
    ? `${state.width} × ${state.height}   ${c}`
    : "";
  $("#hudR").textContent = state.pixels
    ? `W ${Math.round(state.windowWidth)}  L ${Math.round(state.windowLevel)}   ${Math.round(state.zoom * 100)}%`
    : "";
}
function probe(p) {
  const x = Math.floor(p.x),
    y = Math.floor(p.y);
  return x >= 0 && y >= 0 && x < state.width && y < state.height
    ? `x ${x}  y ${y}  value ${state.pixels[y * state.width + x]}`
    : "";
}

function drawHist() {
  const c = $("#hist"),
    x = c.getContext("2d"),
    W = c.width,
    H = c.height;
  x.clearRect(0, 0, W, H);
  if (!state.histogram) return;
  const lo = ((state.windowLevel - state.windowWidth / 2) / 255) * W,
    hi = ((state.windowLevel + state.windowWidth / 2) / 255) * W;
  x.fillStyle = "rgba(143,166,255,.16)";
  x.fillRect(lo, 0, hi - lo, H);
  const max = Math.max(...state.histogram.slice(1)) || 1,
    bw = W / 64;
  x.fillStyle = "#8fa6ff";
  state.histogram.forEach((n, i) => {
    const h = Math.sqrt(n / max) * (H - 6);
    x.fillRect(i * bw, H - h, bw - 1, h);
  });
}

function stats() {
  const n = state.pixels.length;
  let sum = 0,
    mn = 255,
    mx = 0;
  for (const v of state.pixels) {
    sum += v;
    if (v < mn) mn = v;
    if (v > mx) mx = v;
  }
  const mean = sum / n;
  let q = 0;
  for (const v of state.pixels) q += (v - mean) ** 2;
  const row = (a, b) => `<dt>${a}</dt><dd>${b}</dd>`;
  $("#stats").innerHTML =
    row("Size", `${state.width} × ${state.height} px`) +
    row("Mean", mean.toFixed(1)) +
    row("Std dev", Math.sqrt(q / n).toFixed(1)) +
    row("Min / max", `${mn} / ${mx}`);
}

function sync() {
  $("#ww").value = state.windowWidth;
  $("#wl").value = state.windowLevel;
  $("#wwv").textContent = Math.round(state.windowWidth);
  $("#wlv").textContent = Math.round(state.windowLevel);
  $("#thv").textContent = state.threshold;
}

function fit() {
  if (!state.pixels) return;
  const w = stage.clientWidth,
    h = stage.clientHeight;
  state.zoom = Math.min(w / state.width, h / state.height) * 0.94;
  state.offsetX = (w - state.width * state.zoom) / 2;
  state.offsetY = (h - state.height * state.zoom) / 2;
}

function autoWindow() {
  const sorted = Uint8Array.from(state.pixels).sort(),
    lo = sorted[Math.floor(sorted.length * 0.01)],
    hi = sorted[Math.floor(sorted.length * 0.995)];
  state.windowWidth = Math.max(1, hi - lo);
  state.windowLevel = (hi + lo) / 2;
}

function updateMeasurements() {
  $("#mlist").innerHTML = state.measurements.length
    ? state.measurements.map((m) => `<li>${label(m.a, m.b)}</li>`).join("")
    : '<li class="muted">Pick Measure, then click two points.</li>';
}

export { render, draw, stats, fit, autoWindow, sync, updateMeasurements };

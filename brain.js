// Each vertex uses three signed bytes (left-right, front-back, height).
const canvas = document.querySelector("#brain");
const context = canvas.getContext("2d");
const toggle = document.querySelector("#rotate");
const response = await fetch("assets/cortex.bin");
const points = new Int8Array(await response.arrayBuffer());
let angle = 0.45;
let playing = !matchMedia("(prefers-reduced-motion: reduce)").matches;

function drawBrain() {
  context.clearRect(0, 0, 800, 720);
  const light = document.documentElement.dataset.theme === "light";
  const cos = Math.cos(angle);
  const sin = Math.sin(angle);
  const scan = 360 + 255 * Math.sin(angle * 4);
  for (let i = 0; i < points.length; i += 3) {
    const x = points[i],
      y = points[i + 1] + 18,
      z = points[i + 2] - 15;
    // Rotate around the vertical axis, then tilt slightly toward the viewer.
    const depth = x * cos + y * sin;
    const u = 400 + 4.25 * (x * sin - y * cos);
    const v = 360 - 4.15 * z + 0.88 * depth;
    const highlight = Math.abs(v - scan) < 5;
    context.fillStyle = highlight
      ? light
        ? "#006355"
        : "#8bffe0"
      : light
        ? "#102d72"
        : "#aecbff";
    context.globalAlpha = highlight ? 1 : Math.max(0.06, 0.29 + depth / 165);
    const size = 2.3 + depth / 85;
    context.fillRect(u, v, size, size);
  }
  context.globalAlpha = 1;
}
function animate() {
  if (!playing) return;
  angle += 0.006;
  drawBrain();
  requestAnimationFrame(animate);
}
function setPlaying(value) {
  playing = value;
  toggle.textContent = playing ? "Pause Ⅱ" : "Rotate ▷";
  if (playing) requestAnimationFrame(animate);
}
toggle.onclick = () => setPlaying(!playing);
canvas.onpointerdown = (event) => {
  canvas.setPointerCapture(event.pointerId);
  setPlaying(false);
};
canvas.onpointermove = (event) => {
  if (canvas.hasPointerCapture(event.pointerId)) {
    angle += event.movementX * 0.012;
    drawBrain();
  }
};
document.querySelector("#theme").addEventListener("click", drawBrain);
drawBrain();
setPlaying(playing);

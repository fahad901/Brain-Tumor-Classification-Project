import { $, state, stage, view, clamp } from "./state.js";
import {
  render,
  draw,
  fit,
  autoWindow,
  sync,
  updateMeasurements,
} from "./viewer.js";
import { initialImage, openFile, sample } from "./files.js";
import { classify, example } from "./classifier.js";
// Convert a click on the zoomed canvas back to original pixel coordinates.
const toImagePoint = (e) => {
  const r = view.getBoundingClientRect();
  return {
    x: (e.clientX - r.left - state.offsetX) / state.zoom,
    y: (e.clientY - r.top - state.offsetY) / state.zoom,
  };
};
let drag = null;
view.addEventListener("pointerdown", (e) => {
  if (!state.pixels) return;
  view.setPointerCapture(e.pointerId);
  const mode = e.shiftKey || e.button === 1 ? "pan" : state.tool;
  if (mode === "measure") {
    const p = toImagePoint(e);
    if (!state.firstPoint) state.firstPoint = p;
    else {
      state.measurements.push({ a: state.firstPoint, b: p });
      state.firstPoint = null;
      updateMeasurements();
    }
    draw();
    return;
  }
  drag = { mode, x: e.clientX, y: e.clientY };
});
view.addEventListener("pointermove", (e) => {
  state.cursor = toImagePoint(e);
  if (drag) {
    const dx = e.clientX - drag.x,
      dy = e.clientY - drag.y;
    drag.x = e.clientX;
    drag.y = e.clientY;
    if (drag.mode === "pan") {
      state.offsetX += dx;
      state.offsetY += dy;
      draw();
    } else {
      state.windowWidth = clamp(state.windowWidth + dx * 0.8, 1, 255);
      state.windowLevel = clamp(state.windowLevel + dy * 0.8, 0, 255);
      sync();
      render();
    }
  } else draw();
});
view.addEventListener("pointerup", () => (drag = null));
view.addEventListener(
  "wheel",
  (e) => {
    if (!state.pixels) return;
    e.preventDefault();
    const r = view.getBoundingClientRect(),
      cx = e.clientX - r.left,
      cy = e.clientY - r.top;
    const nz = clamp(state.zoom * Math.exp(-e.deltaY * 0.0016), 0.2, 40),
      k = nz / state.zoom;
    state.offsetX = cx - (cx - state.offsetX) * k;
    state.offsetY = cy - (cy - state.offsetY) * k;
    state.zoom = nz;
    draw();
  },
  { passive: false },
);

function tool(t) {
  state.tool = t;
  document
    .querySelectorAll("[data-tool]")
    .forEach((b) => b.classList.toggle("on", b.dataset.tool === t));
}
document
  .querySelectorAll("[data-tool]")
  .forEach((b) => (b.onclick = () => tool(b.dataset.tool)));
function invert() {
  state.inverted = !state.inverted;
  $("#invert").classList.toggle("on", state.inverted);
  render();
}
function reset() {
  if (!state.pixels) return;
  autoWindow();
  fit();
  state.inverted = false;
  $("#invert").classList.remove("on");
  sync();
  render();
}
$("#invert").onclick = invert;
$("#reset").onclick = reset;
$("#lut").onchange = (e) => {
  state.colourMap = e.target.value;
  render();
};
$("#ww").oninput = (e) => {
  state.windowWidth = +e.target.value;
  sync();
  render();
};
$("#wl").oninput = (e) => {
  state.windowLevel = +e.target.value;
  sync();
  render();
};
$("#thr").oninput = (e) => {
  state.threshold = +e.target.value;
  sync();
  render();
};
$("#ov").onchange = (e) => {
  state.highlight = e.target.checked;
  render();
};
$("#mm").oninput = () => {
  updateMeasurements();
  draw();
};
$("#mclear").onclick = () => {
  state.measurements = [];
  state.firstPoint = null;
  updateMeasurements();
  draw();
};
for (const id of ["#open", "#open2"]) $(id).onclick = () => $("#file").click();
for (const id of ["#sample", "#sample2"]) $(id).onclick = sample;
$("#file").onchange = (e) => {
  openFile(e.target.files[0]);
  e.target.value = "";
};
$("#about").onclick = () => $("#info").showModal();
$("#export").onclick = () =>
  view.toBlob((b) => {
    const a = document.createElement("a");
    a.href = URL.createObjectURL(b);
    a.download = "neurolink-ai-view.png";
    a.click();
    setTimeout(() => URL.revokeObjectURL(a.href), 1000);
  });

stage.addEventListener("dragover", (e) => {
  e.preventDefault();
  stage.classList.add("over");
});
stage.addEventListener("dragleave", () => stage.classList.remove("over"));
stage.addEventListener("drop", (e) => {
  e.preventDefault();
  stage.classList.remove("over");
  openFile(e.dataTransfer.files[0]);
});
addEventListener("paste", (e) =>
  openFile([...(e.clipboardData?.files || [])][0]),
);
addEventListener("keydown", (e) => {
  if (/INPUT|SELECT/.test(e.target.tagName) || e.metaKey || e.ctrlKey) return;
  ({
    1: () => tool("window"),
    2: () => tool("pan"),
    3: () => tool("measure"),
    i: invert,
    r: reset,
    f: () => {
      fit();
      draw();
    },
  })[e.key.toLowerCase()]?.();
});
new ResizeObserver(() => {
  if (state.pixels) fit();
  draw();
}).observe(stage);

$("#run").onclick = classify;
$("#example").onclick = example;
$("#cam").onchange = draw;
$("#reveal").oninput = draw;
$("#print").onclick = () => window.print();
$("#screen").onclick = () =>
  document.fullscreenElement
    ? document.exitFullscreen()
    : document.documentElement.requestFullscreen();
sync();
initialImage();

// The PHP website can run without Python, but inference requires the model service.
async function checkModelService() {
  const status = $("#service-status");
  try {
    const response = await fetch("api/status.php", { cache: "no-store" });
    const result = await response.json();
    status.textContent = result.model_loaded
      ? "● NeuroLink-CNN V3 connected — ready to classify"
      : "○ AI service not connected. Start Python and add V3 model.";
    status.classList.toggle("ready", Boolean(result.model_loaded));
  } catch {
    status.textContent = "○ AI service status unavailable. Check XAMPP and Python.";
  }
}
checkModelService();

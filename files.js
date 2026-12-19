import { $, state, src, imageContext } from "./state.js";
import {
  render,
  stats,
  fit,
  autoWindow,
  sync,
  updateMeasurements,
} from "./viewer.js";
// Keep the original file for inference and a separate pixel array for display.
async function load(url, name, revoke) {
  const im = new Image();
  im.src = url;
  try {
    await im.decode();
  } catch {
    alert("This image could not be read. Choose a JPG or PNG.");
    return;
  }
  state.blob = await (await fetch(url)).blob();
  if (revoke) URL.revokeObjectURL(url);
  state.width = src.width = im.naturalWidth;
  state.height = src.height = im.naturalHeight;
  imageContext.drawImage(im, 0, 0);
  const d = imageContext.getImageData(0, 0, state.width, state.height).data;
  state.pixels = new Uint8Array(state.width * state.height);
  state.histogram = new Array(64).fill(0);
  for (let i = 0; i < state.pixels.length; i++) {
    const v = Math.round(
      0.299 * d[i * 4] + 0.587 * d[i * 4 + 1] + 0.114 * d[i * 4 + 2],
    );
    state.pixels[i] = v;
    state.histogram[v >> 2]++;
  }
  state.measurements = [];
  state.firstPoint = null;
  state.inverted = false;
  autoWindow();
  fit();
  sync();
  stats();
  updateMeasurements();
  $("#comparison").hidden = true;
  $("#print").disabled = true;
  $("#invert").classList.remove("on");
  $("#mm").value = "";
  state.name = name;
  state.heatmap = null;
  $("#result").textContent = "";
  $("#run").disabled = false;
  $("#empty").hidden = true;
  $("#export").disabled = false;
  $("#fname").textContent = name;
  render();
}

function openFile(f) {
  if (!f) return;
  if (!["image/jpeg", "image/png"].includes(f.type) || f.size > 10 * 1048576) {
    alert("Choose a JPG or PNG of 10 MB or less.");
    return;
  }
  load(URL.createObjectURL(f), f.name, true);
}

async function sample() {
  try {
    const r = await fetch(document.body.dataset.catalog || "sample.json");
    if (!r.ok) throw 0;
    const j = await r.json();
    load(j.image, j.name, false);
  } catch {
    alert("The sample is unavailable. Check Apache, or open your own scan.");
  }
}

export async function initialImage() {
  const params = new URLSearchParams(location.search);
  if (params.has("sample")) return sample();
  if (params.has("example")) {
    const dataset = await (await fetch("data/dataset.json")).json();
    const item = dataset.images[params.get("example")];
    if (item) load(item.path, item.caption, false);
  }
}
export { openFile, sample };

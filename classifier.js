import { $, state } from "./state.js";
import { draw } from "./viewer.js";
const output = $("#result");

function showScores(scores) {
  for (const [label, score] of Object.entries(scores).sort(
    (a, b) => b[1] - a[1],
  )) {
    const row = document.createElement("div");
    row.className = "bar";
    const bar = document.createElement("i");
    const value = (score * 100).toFixed(1) + "%";
    bar.style.setProperty("--w", value);
    const name = document.createElement("span");
    name.textContent = label;
    row.append(name, bar, value);
    output.append(row);
  }
}

function clearResults() {
  output.replaceChildren();
  $("#print").disabled = true;
  $("#comparison").hidden = true;
  state.heatmap = null;
  draw();
}
export function example() {
  clearResults();
  output.textContent =
    "Illustration only · These fixed numbers have no connection to the image. ";
  showScores({
    "Class A": 0.54,
    "Class B": 0.27,
    "Class C": 0.14,
    "Class D": 0.05,
  });
}

export async function classify() {
  clearResults();
  const original = state.blob;
  const start = performance.now();
  $("#run").disabled = true;
  $("#example").disabled = true;
  output.textContent = "Contacting local classifier…";
  try {
    const form = new FormData();
    form.append("image", original, state.name);
    const response = await fetch("api/predict.php", {
      method: "POST",
      body: form,
      headers: { "X-CSRF": document.body.dataset.csrf },
    });
    const result = await response.json();
    // A response must never be displayed on a different image.
    if (state.blob !== original) return;
    if (!response.ok || result.demo !== false)
      throw new Error(result.error || "Trained model unavailable.");
    output.textContent =
      (result.model_version || "NeuroLink-CNN V3") + " prediction · " +
      result.label +
      " · " +
      ((performance.now() - start) / 1000).toFixed(2) +
      " s";
    showScores(result.probs);
    const note = document.createElement("p");
    note.textContent =
      (result.warning ? result.warning + " " : "") +
      (result.saved_to_history ? "Saved to your MySQL history. " : "") +
      "Research only. Not a medical diagnosis.";
    output.append(note);
    $("#print").disabled = false;
    if (result.cam) {
      const heatmap = new Image();
      heatmap.onload = () => {
        if (state.blob !== original || $("#print").disabled) return;
        state.heatmap = heatmap;
        $("#comparison").hidden = false;
        $("#cam").checked = true;
        draw();
      };
      heatmap.src = "data:image/png;base64," + result.cam;
    }
  } catch (error) {
    if (state.blob === original)
      output.textContent =
        error instanceof SyntaxError
          ? "Check Apache's PHP error log and upload limits."
          : error.message;
  } finally {
    $("#example").disabled = false;
    $("#run").disabled = false;
  }
}

import { drawCurve } from "./curve.js";
const data = await (await fetch("data/results.json")).json();
const model = document.querySelector("#model");
const matrix = document.querySelector("#matrix");
const scores = document.querySelector("#scores");
const labels = data.labels;
const message = document.querySelector("#explanation");
document.querySelector("#notice").textContent = data.illustrative
  ? "Illustration only · These invented numbers teach the charts. No trained model has been evaluated here."
  : data.source;
data.runs.forEach((run, i) => model.add(new Option(run.name, i)));

function row(table, items) {
  const tr = table.insertRow();
  for (const item of items) tr.insertCell().textContent = item;
  return tr;
}
const sum = (items) => items.reduce((total, value) => total + value, 0);
const percent = (a, b) => (b ? ((100 * a) / b).toFixed(1) + "%" : "—");

function showResults() {
  const run = data.runs[model.value];
  const counts = run.matrix;
  matrix.replaceChildren();
  scores.replaceChildren();
  row(matrix, ["↓ / →", ...labels.map((name) => name.slice(0, 3))]);
  row(scores, ["Class", "Precision", "Recall", "F1", "Test images"]);
  let correct = 0;
  counts.forEach((values, i) => {
    const tr = row(matrix, [labels[i]]);
    const actual = sum(values);
    const predicted = sum(counts.map((line) => line[i]));
    const hits = values[i];
    correct += hits;
    row(scores, [
      labels[i],
      percent(hits, predicted),
      percent(hits, actual),
      percent(2 * hits, actual + predicted),
      actual,
    ]);
    values.forEach((count, j) => {
      const button = document.createElement("button");
      button.textContent = count;
      button.style.background = i === j ? "#27be973b" : "#ed944b26";
      button.onclick = () =>
        (message.textContent =
          count +
          " of " +
          actual +
          " images labelled “" +
          labels[i] +
          "” were classified as “" +
          labels[j] +
          "”.");
      tr.insertCell().append(button);
    });
  });
  message.textContent =
    "Overall accuracy · " + percent(correct, sum(counts.flat()));
  drawCurve(run);
}
model.onchange = showResults;
showResults();

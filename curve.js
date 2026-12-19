// SVG keeps the graph sharp when the projector resolution changes.
export function drawCurve(run) {
  const chart = document.querySelector("#chart");
  const metric = document.querySelector("#metric");
  const epoch = document.querySelector("#epoch");
  const [training, validation] = run[metric.value];
  const max =
    metric.value === "accuracy" ? 1 : Math.max(...training, ...validation);
  const x = (i) => 48 + (360 * i) / Math.max(1, training.length - 1);
  const y = (value) => 218 - (190 * value) / max;
  function element(type, attributes, text = "") {
    const shape = document.createElementNS(chart.namespaceURI, type);
    for (const [name, value] of Object.entries(attributes))
      shape.setAttribute(name, value);
    shape.textContent = text;
    chart.append(shape);
  }
  function plot() {
    chart.replaceChildren();
    for (let i = 0; i <= 4; i++) {
      const value = (max * i) / 4;
      element("line", {
        x1: 48,
        x2: 410,
        y1: y(value),
        y2: y(value),
        stroke: "var(--line)",
      });
      element(
        "text",
        { x: 3, y: y(value) + 4, fill: "var(--soft)", "font-size": 13 },
        value.toFixed(2),
      );
    }
    const index = epoch.value - 1;
    function line(series, colour) {
      const points = series.map((v, i) => x(i) + "," + y(v)).join(" ");
      element("polyline", {
        points,
        stroke: colour,
        "stroke-width": 3,
        fill: "none",
      });
      element("circle", {
        cx: x(index),
        cy: y(series[index]),
        r: 5,
        fill: colour,
      });
    }
    line(training, "var(--blue)");
    line(validation, "var(--mint)");
    element("text", { x: 48, y: 248, fill: "var(--blue)" }, "● Training");
    element("text", { x: 205, y: 248, fill: "var(--mint)" }, "● Validation");
    document.querySelector("#values").textContent =
      "Epoch " +
      epoch.value +
      " · Training " +
      training[index] +
      " · Validation " +
      validation[index];
  }
  epoch.max = training.length;
  epoch.value = training.length;
  epoch.oninput = plot;
  metric.onchange = () => drawCurve(run);
  plot();
}

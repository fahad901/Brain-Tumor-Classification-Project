const data = await (await fetch("data/dataset.json")).json();
const filter = document.querySelector("#label");
const gallery = document.querySelector("#gallery");
document.querySelector("#team").textContent = data.team;
document.querySelector("#source").textContent = data.source;
for (const label of Object.keys(data.labels))
  filter.add(new Option(label, label));
function showExamples() {
  gallery.replaceChildren();
  document.querySelector("#description").textContent =
    data.labels[filter.value];
  const matches = data.images.filter((item) => item.label === filter.value);
  if (!matches.length)
    gallery.textContent = "No verified examples supplied for this class.";
  for (const item of matches) {
    const link = document.createElement("a");
    link.href = "scan.php?example=" + data.images.indexOf(item);
    const image = new Image();
    image.src = item.path;
    image.alt = item.caption;
    link.append(
      image,
      document.createElement("br"),
      item.caption + " · Inspect →",
    );
    gallery.append(link);
  }
}
filter.onchange = showExamples;
showExamples();

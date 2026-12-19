const root = document.documentElement;
root.dataset.theme = localStorage.getItem("neurolink-theme") || "dark";
document.querySelector("#theme").onclick = () => {
  root.dataset.theme = root.dataset.theme === "light" ? "dark" : "light";
  localStorage.setItem("neurolink-theme", root.dataset.theme);
};

export const $ = (s) => document.querySelector(s);
export const view = $("#view"),
  viewContext = view.getContext("2d"),
  stage = $("#stage");
export const src = document.createElement("canvas"),
  imageContext = src.getContext("2d", { willReadFrequently: true });
export const state = {
  pixels: null,
  width: 0,
  height: 0,
  windowWidth: 255,
  windowLevel: 128,
  inverted: false,
  colourMap: "gray",
  threshold: 180,
  highlight: false,
  zoom: 1,
  offsetX: 0,
  offsetY: 0,
  tool: "window",
  measurements: [],
  firstPoint: null,
  cursor: null,
  histogram: null,
};

export const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

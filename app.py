"""NeuroLink-CNN V3 inference service for the local XAMPP website.

Start with `python app.py`. Never expose this classroom prototype on a public network.
"""
import os
from pathlib import Path

import numpy as np
from flask import Flask, jsonify, request
from PIL import Image, UnidentifiedImageError

CLASSES = ["glioma", "meningioma", "notumor", "pituitary"]  # exact training label order
MODEL_VERSION = "NeuroLink-CNN V3"
SIZE = (224, 224)
ROOT = Path(__file__).resolve().parent
MODEL_PATH = Path(os.environ.get("NEURO_MODEL_PATH", ROOT / "model.keras"))
if not MODEL_PATH.is_file() and not os.environ.get("NEURO_MODEL_PATH"):
    MODEL_PATH = ROOT / "NeuroLink_CNN_V3_best.keras"

app = Flask(__name__)
app.config["MAX_CONTENT_LENGTH"] = 11 * 1024 * 1024
model = None
load_error = None
if MODEL_PATH.is_file():
    try:
        import tensorflow as tf
        model = tf.keras.models.load_model(str(MODEL_PATH), compile=False)
        app.logger.info("Loaded %s successfully", MODEL_VERSION)
    except Exception as exc:
        load_error = type(exc).__name__
        app.logger.exception("Could not load saved Keras model")
else:
    load_error = "Model file not found"


def prepare_image(stream):
    """Matches training: RGB, resize to 224x224, float32 / 255."""
    with Image.open(stream) as im:
        if im.format not in ("JPEG", "PNG"):
            raise ValueError("Only JPG and PNG images are supported.")
        if im.width * im.height > 20_000_000:
            raise ValueError("Image exceeds pixel limit.")
        pixels = im.convert("RGB").resize(SIZE, resample=Image.Resampling.BILINEAR)
        return np.asarray(pixels, dtype=np.float32)[None, ...] / np.float32(255.0)


@app.get("/health")
def health():
    return jsonify(
        service="NeuroLink AI inference", model_version=MODEL_VERSION,
        model_loaded=model is not None, classes=CLASSES,
        detail="Ready" if model is not None else "Copy your V3 .keras model and restart the Python service.",
    )


@app.post("/predict")
def predict():
    if model is None:
        return jsonify(error="Model not loaded. Copy NeuroLink_CNN_V3_best.keras as model-api/model.keras and restart Python."), 503
    file = request.files.get("image")
    if file is None:
        return jsonify(error="Choose an MRI image first."), 400
    try:
        batch = prepare_image(file.stream)
    except (ValueError, UnidentifiedImageError, OSError, Image.DecompressionBombError):
        return jsonify(error="Upload a valid JPG or PNG MRI image (under 10 MB)."), 400
    try:
        scores = np.asarray(model.predict(batch, verbose=0), dtype=np.float64)
    except Exception:
        app.logger.exception("Model inference failed")
        return jsonify(error="The AI model could not process this image."), 500
    if (scores.shape != (1, len(CLASSES)) or not np.isfinite(scores).all()
            or scores.min() < 0 or scores.max() > 1
            or not np.isclose(scores.sum(), 1, atol=0.002)):
        return jsonify(error="Unexpected model outputs. Check class order and model architecture."), 422

    chosen = int(np.argmax(scores[0]))
    probs = dict(zip(CLASSES, [float(x) for x in scores[0]]))
    # Grad-CAM is disabled by default: this nested CNN was not verified for Grad-CAM.
    # Do not describe intensity highlighting as a medical tumour segmentation.
    return jsonify(
        label=CLASSES[chosen], confidence=float(scores[0, chosen]),
        probs=probs, model_version=MODEL_VERSION, demo=False, cam=None,
    )


if __name__ == "__main__":
    app.run(host="127.0.0.1", port=5000, debug=False)

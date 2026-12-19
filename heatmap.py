"""Optional Grad-CAM for functional Keras CNNs with a top-level Conv2D layer."""
import base64
from io import BytesIO

import numpy as np
from PIL import Image


def make_heatmap(model, batch, class_index):
    import tensorflow as tf

    layers = [layer for layer in model.layers if isinstance(layer, tf.keras.layers.Conv2D)]
    if not layers:
        return None
    probe = tf.keras.Model(model.inputs, [layers[-1].output, model.outputs[0]])
    with tf.GradientTape() as tape:
        inputs = tf.convert_to_tensor(batch)
        tape.watch(inputs)
        features, scores = probe(inputs, training=False)
        target = scores[:, class_index]

    # Average the gradient of the selected score to weight each feature map.
    gradients = tape.gradient(target, features)
    weights = tf.reduce_mean(gradients, axis=(0, 1, 2))
    activation = tf.nn.relu(tf.reduce_sum(features[0] * weights, axis=-1)).numpy()
    peak = activation.max()
    if not np.isfinite(peak) or peak <= 0:
        return None

    intensity = activation / peak
    rgba = np.zeros((*intensity.shape, 4), dtype=np.uint8)
    rgba[..., 0] = 255
    rgba[..., 1] = 200 * intensity
    rgba[..., 3] = 255 * intensity
    buffer = BytesIO()
    Image.fromarray(rgba).resize((224, 224), Image.Resampling.BILINEAR).save(buffer, "PNG")
    return base64.b64encode(buffer.getvalue()).decode("ascii")

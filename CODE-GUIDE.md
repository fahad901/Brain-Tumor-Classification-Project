# NeuroLink AI — architecture explanation for the presentation

## 30-second explanation

“NeuroLink AI is a four-class MRI research classifier. We trained and evaluated multiple CNNs in Google Colab. The website is built using HTML, CSS, JavaScript and PHP running in XAMPP, with MySQL for authentication and prediction history. Python Flask loads our best development-validation model, NeuroLink-CNN V3, and returns predictions. The browser never receives our trained weights. The results are educational, not medical diagnoses.”

## Flow of one MRI image

1. User opens `scan.php` and chooses a de-identified JPG/PNG.
2. `assets/js/files.js` displays it in a canvas; contrast changes only the preview.
3. `assets/js/classifier.js` sends the **original** image to `api/predict.php` with a CSRF session token.
4. PHP checks image size, type and pixel count; forwards it by cURL to `http://127.0.0.1:5000/predict`.
5. `model-api/app.py` converts image to RGB, resizes to 224×224, normalizes and uses the saved V3 Keras model.
6. Flask returns four classification scores in the same order as training: glioma, meningioma, notumor, pituitary.
7. PHP returns scores to the browser. If the user is logged in, PHP also saves the label, confidence, four scores, filename and model version in MySQL.
8. JavaScript displays score bars. `history.php` displays only the current logged-in user's predictions.

## Database and login

- `setup.php` creates the `neurolink_ai` database on localhost.
- `register.php` validates input and uses PHP `password_hash`, not plain passwords.
- `login.php` verifies with `password_verify` and rotates the session ID.
- A session cookie identifies the signed-in user. CSRF tokens protect POST form actions and image uploads.
- `users` table = accounts. `model_results` = predictions. `samples` = sample viewer reference.
- A guest can try the scanner, but guest predictions aren't saved to history.

## Actual research values

- Dataset: glioma 1400, meningioma 1286, notumor 1281, pituitary 1362 (total 5329).
- Development split: 4251 train, 1078 validation. Grouped by visual similarity; does **not** prove patient separation.
- Model validation accuracies: V1 78.85%, V2 60.67%, V3 79.78%, V4 73.28%.
- V4 brightness augmentation reduced standard validation accuracy; independent brightness robustness comparison remains incomplete.
- V3 is selected provisionally for the demo, not a validated diagnostic tool.

## Questions your professor might ask

**Does MySQL run the AI?** No. Python/TensorFlow runs inference, while MySQL stores logins and results.

**Why PHP and Python?** PHP provides the website/database/session layer, and Python uses the original `.keras` model directly.

**Does a score of 89% mean 89% certainty medically?** No. It is the model's output score for that image; it isn't calibrated clinical certainty.

**How do you protect user passwords?** PHP's built-in one-way `password_hash` and `password_verify`, prepared SQL queries, session regeneration and CSRF tokens.

**Why was V4 tested?** A small exploratory brightness test showed V3 sensitivity, so V4 used brightness augmentation. V4's recorded validation accuracy was lower, and brightness robustness remains to be evaluated separately.

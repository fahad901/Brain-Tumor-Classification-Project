# NeuroLink AI — full-stack local demonstration

Retains the original shared website layout with **NeuroLink AI** branding. Includes the working PHP/MySQL account and prediction-history integration and a Flask/TensorFlow model adapter.

**Start with `QUICK_START.md`.** This is a prototype designed to run at `localhost` under XAMPP on Windows, **not** a hosted clinical web application.

## What is included

- `index.php`, `research.php`, `performance.php`, `scan.php`: website and viewer
- `register.php`, `login.php`, `logout.php`, `history.php`: login/session and saved history
- `setup.php`: localhost-only MySQL installer & service diagnostic
- `database.sql`: safe-to-reimport schema for database `neurolink_ai`
- `src/database.php`, `src/session.php`: PDO MySQL connection, secure password hashes, sessions, CSRF tokens
- `api/predict.php`: validates upload and proxies to local Flask; saves prediction metadata for authenticated users
- `api/status.php`: displays whether Python is running
- `model-api/app.py`: inference with correct class mapping and preprocessing, serving `/health` and `/predict`
- `start-model-api.bat`: Windows Python environment setup and service launcher
- `CODE-GUIDE.md`, `TEST_CHECKLIST.md`: presentation and testing notes

The saved NeuroLink-CNN V3 weights are **not in this ZIP**. Obtain them separately from your own Google Drive and copy them to `model-api/model.keras`. Model predictions cannot be verified until those weights are installed and the end-to-end application is run on your machine.

## How everything is connected

Browser (JavaScript) → `api/predict.php` (PHP validation, CSRF) → Flask localhost:5000 (TensorFlow model) → probabilities returned as JSON → JavaScript renders bars. PHP also stores the prediction metadata in MySQL only if a user is logged in. MySQL does not train or run the CNN.

MySQL schema contains `users` (bcrypt or PHP-supported password hashes), `model_results` (one result per signed-in prediction), and `samples` (demo viewer path). The built-in `sample.png` from the source project is **not labelled test data**. Prediction scores from that image should not be used as evidence of model accuracy.

## Notes for your university presentation

Recorded *development validation* performance: V1 78.85%, V2 60.67%, V3 79.78%, V4 73.28%. The 5,329 images have an approximate visual-similarity grouped split (4,251/1,078); **patient-level independence is unverified**. Training and validation were performed in Google Colab. Gradio was a prototype; this website uses PHP + Flask rather than Gradio for the final local UI.

The Python service uses exactly these model labels: `['glioma','meningioma','notumor','pituitary']`. Input preprocessing converts to RGB, resizes to 224×224 with bilinear interpolation, scales by 1/255. This should be compared with the same input through Colab for verification; PIL and TensorFlow interpolation can differ slightly. Grad-CAM is disabled rather than displaying an unverified feature explanation.

## Important deployment limitations

Never put genuine identifiable patient MRI scans, passwords or model weights on a public server. This demo is localhost-only. Protected `model-api` and `src` subfolders have Apache `.htaccess` access restrictions; verify your Apache honors those restrictions before any external exposure. If the website is ever deployed beyond localhost, redesign credential management, security, rate limits, logging/privacy and medical disclaimers first.

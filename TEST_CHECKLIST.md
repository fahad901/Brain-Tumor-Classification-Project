# NeuroLink AI — verify before presenting

Mark each item **only after testing on your laptop**. A PHP page loading is not proof the model or database works.

- [ ] XAMPP Apache and MySQL show **Running**.
- [ ] `http://localhost/NeuroLink_AI/setup.php` shows `MySQL database connected: READY`, `users: READY`, `model_results: READY`.
- [ ] Register with a new test email and a password at least 8 characters long.
- [ ] Sign out; sign back in using the same account.
- [ ] Wrong password is rejected. Duplicate email cannot register twice.
- [ ] `http://127.0.0.1:5000/health` shows `model_loaded: true`.
- [ ] Scanner shows `NeuroLink-CNN V3 connected`.
- [ ] Upload an anonymized glioma image (training/validation demo) and run classifier.
- [ ] Four model scores shown. No `Class A/B/C/D` unless you explicitly clicked *illustrative* example scores.
- [ ] Signed-in History shows the newly saved prediction with correct filename, label, model version and score.
- [ ] Sign out, open scanner as guest, run prediction; guest history is not saved.
- [ ] Other registered user's history is separate.
- [ ] Compare one identical MRI file between Colab Gradio V3 predictions and website; scores should be close (not necessarily exactly equal due to resize interpolation).
- [ ] Visit Research and Performance; ensure reported V1–V4 figures match research notes.
- [ ] Confirm no upload displays identifiable patient information.
- [ ] Keep XAMPP Apache/MySQL and Python terminal running while demonstrating.
- [ ] Have a screenshot of a successful scan + results in case of a live-demo failure.

Common failures: if login fails, visit setup.php. If AI is offline, verify model-api/model.keras, Python dependencies and port 5000. If PHP reports a cURL error, enable `extension=curl` in XAMPP php.ini and restart Apache. The supplied ZIP does not contain model weights.

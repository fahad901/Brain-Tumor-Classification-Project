# NeuroLink AI — 10-minute setup checklist (Windows + XAMPP)

**The ZIP includes the website, PHP login, MySQL schema and Python AI service, but NOT your personal trained `.keras` model.** Add the model in step 5.

## 1. Copy the folder to XAMPP

Extract `NeuroLink_AI_FullStack.zip`. Put the **inner `NeuroLink_AI` folder** directly into:

`C:\xampp\htdocs\NeuroLink_AI\`

The file `C:\xampp\htdocs\NeuroLink_AI\index.php` must exist. Delete/rename your previous folder first or back it up; don't merge with old files.

## 2. Start Apache and MySQL

Open XAMPP Control Panel. Press **Start** on **Apache** and **MySQL**. Both should show running/green.

## 3. Initialize the database (fixes registration / login)

Open **http://localhost/NeuroLink_AI/setup.php**. Click **Initialize / repair database**. The website creates `neurolink_ai` and three tables: `users`, `model_results`, `samples`. The default local XAMPP MySQL credentials are `root` with an empty password on port `3306`.

If you prefer: open **http://localhost/phpmyadmin/**, choose **Import**, and select `database.sql`. Do *not* accidentally import the SQL for another project. A custom MySQL password or port requires updating environment variables (`NEURO_DB_PASSWORD`, `NEURO_DB_PORT`) for Apache, or `src/database.php` settings locally.

**No built-in accounts or passwords are provided.** Open **http://localhost/NeuroLink_AI/register.php** to create your own user; then test **Sign out** → **Sign in**.

## 4. Test the website

Open **http://localhost/NeuroLink_AI/**; explore Overview, Research, Performance and Scanner.

## 5. Download YOUR trained V3 model (once)

In Google Colab with your Google Drive connected:

```python
from google.colab import drive, files
drive.mount('/content/drive')  # skip this line if already mounted
files.download('/content/drive/MyDrive/Brain_Tumour_Project/models/NeuroLink_CNN_V3_best.keras')
```

Copy that download into:

`C:\xampp\htdocs\NeuroLink_AI\model-api\model.keras`

(The file is **copied and renamed** to `model.keras`; keep the original in Drive.)

## 6. Start Python AI backend

Install **Python 3.11 64-bit** if needed. Double-click `start-model-api.bat` in the website folder. First use creates a virtual environment and installs the libraries. Leave the terminal running.

Open **http://127.0.0.1:5000/health**. It must show `"model_loaded":true` and the four class names in this exact order:

`glioma, meningioma, notumor, pituitary`.

Then refresh **http://localhost/NeuroLink_AI/setup.php**; Python service and model should both say ready.

## 7. Verify AI + MySQL together

1. Sign in with the account you just created.
2. Go to **Scanner**. You should see `NeuroLink-CNN V3 connected`.
3. Open a **de-identified** JPG or PNG example from your MRI dataset, not the unrelated built-in viewer sample.
4. Click **Run classifier →**. It should show four scores and a predicted class.
5. Click **History**: the predicted class, score, model version and filename should appear under your account.
6. Sign out and sign back in; the result should still be there.

**If the upload fails:** enable PHP `curl` and `pdo_mysql` in XAMPP's `php.ini`, restart Apache, and use `setup.php` to check services. Increase `upload_max_filesize` to `10M` and `post_max_size` to `12M` for large images. The PHP and Flask servers both need to stay running.

## Privacy / research limits

Local demo only, not internet hosting. The server does NOT save uploaded MRI image pixels. The database stores user account records and *signed-in* user's uploaded **filename**, category scores and timestamp. Choose de-identified filenames. Classification is for research demonstration, **not medical diagnosis**. The reported 79.78% V3 value is from a development validation split; patient independence is not proven.

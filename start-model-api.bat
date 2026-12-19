@echo off
setlocal
cd /d "%~dp0model-api"
echo ======================================
echo   NeuroLink AI V3 - Python service
echo ======================================
echo.
if not exist "model.keras" if not exist "NeuroLink_CNN_V3_best.keras" (
  echo [NOTICE] No model file found.
  echo Copy NeuroLink_CNN_V3_best.keras from Google Drive here as model.keras
  echo Then run this file again.
  pause
  exit /b 1
)
if not exist ".venv\Scripts\python.exe" (
  echo Creating the local Python environment...
  py -3.11 -m venv .venv
  if errorlevel 1 (
    echo Python 3.11 was not found. Install Python 3.11, then try again.
    pause
    exit /b 1
  )
  .venv\Scripts\python.exe -m pip install --upgrade pip
  .venv\Scripts\python.exe -m pip install -r requirements.txt
  if errorlevel 1 (
    echo Dependencies did not install. Check your Python version and internet connection.
    pause
    exit /b 1
  )
)
echo Starting AI service. Keep this window open for scanning.
echo Health: http://127.0.0.1:5000/health
echo.
.venv\Scripts\python.exe app.py
pause

@echo off
:: Check if running as admin
net session >nul 2>&1
if %errorLevel% neq 0 (
    echo Requesting Admin rights...
    powershell -Command "Start-Process '%~f0' -Verb RunAs"
    exit /b
)

echo.
echo  =============================================
echo    BabyCare Server Starting...
echo  =============================================
echo.
echo  Open your browser and go to:
echo  http://localhost:3000/login.php
echo.
echo  Press Ctrl+C to stop the server.
echo  =============================================
echo.

:: Start browser after 2 seconds
start "" timeout /t 2 >nul
start "" "http://localhost:3000/login.php"

:: Start PHP built-in server
C:\xampp\php\php.exe -S localhost:3000 -t "C:\Users\ilaki\OneDrive\Desktop\BabyCare"
pause

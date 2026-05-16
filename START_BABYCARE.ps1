# Self-elevate if not admin
if (-NOT ([Security.Principal.WindowsPrincipal][Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]"Administrator")) {
    Start-Process PowerShell -ArgumentList "-NoProfile -ExecutionPolicy Bypass -File `"$PSCommandPath`"" -Verb RunAs
    exit
}

Write-Host ""
Write-Host "============================================" -ForegroundColor Cyan
Write-Host "   BabyCare Server is STARTING..." -ForegroundColor Green
Write-Host "============================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "  URL: http://localhost:3000/login.php" -ForegroundColor Yellow
Write-Host ""
Write-Host "  Opening browser in 3 seconds..." -ForegroundColor White
Write-Host "  Press Ctrl+C to stop the server." -ForegroundColor White
Write-Host "============================================" -ForegroundColor Cyan
Write-Host ""

Start-Sleep -Seconds 3
Start-Process "http://localhost:3000/login.php"

& "C:\xampp\php\php.exe" -S localhost:3000 -t "C:\Users\ilaki\OneDrive\Desktop\BabyCare"

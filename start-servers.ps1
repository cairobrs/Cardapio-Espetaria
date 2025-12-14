# Script para iniciar os servidores do Laravel

Write-Host "Iniciando servidor Laravel na porta 8000..." -ForegroundColor Green
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$PSScriptRoot'; php artisan serve"

Start-Sleep -Seconds 2

Write-Host "Iniciando Vite (Tailwind CSS) na porta 5173..." -ForegroundColor Green
Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd '$PSScriptRoot'; npm run dev"

Start-Sleep -Seconds 5

Write-Host "Abrindo navegador em http://localhost:8000..." -ForegroundColor Green
Start-Process "http://localhost:8000"

Write-Host "`nServidores iniciados!`n" -ForegroundColor Yellow
Write-Host "Para parar os servidores, feche as janelas do PowerShell que foram abertas." -ForegroundColor Cyan


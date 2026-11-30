@echo off
chcp 65001 >nul
title Andes-Agent - Escaneo de Red y Envio en Cola
echo ==========================================================
echo       ANDES-AGENT: ESCANEO DE RED Y ENVIO EN COLA
echo ==========================================================
echo.
echo Iniciando barrido de la red local y preparacion de cola...
echo.

set SERVER_URL=http://192.168.99.134:8000
set AGENT_TOKEN=andes_secret_agent_token_2026

powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0AndesAgent.ps1" -ScanNetwork -ServerUrl "%SERVER_URL%" -Token "%AGENT_TOKEN%"

if %ERRORLEVEL% NEQ 0 (
    echo.
    echo [ERROR] Ocurrio un problema durante el escaneo de red.
    pause
)
exit /b %errorlevel%

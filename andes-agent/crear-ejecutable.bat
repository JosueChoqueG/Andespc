@echo off
chcp 65001 >nul
title Compilador de Andes-Agent (.EXE)
echo ==========================================================
echo        COMPILANDO AGENTE EJECUTABLE CON SU LOGO
echo ==========================================================
echo.

:: Configuracion del Servidor y del Ejecutable
set SERVER_URL=http://192.168.99.134:8000
set AGENT_TOKEN=andes_secret_agent_token_2026
set NOMBRE=agente-alpaca.exe
set ICONO=agente-alpaca.ico

echo  - Archivo de Salida : %NOMBRE%
echo  - Logo / Icono      : %ICONO%
echo  - Servidor Destino  : %SERVER_URL%
echo.
echo Compilando ejecutable nativo en modo silencioso...
echo.

powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0compilar-exe.ps1" -NombreExe "%NOMBRE%" -Icono "%ICONO%" -ServerUrl "%SERVER_URL%" -Token "%AGENT_TOKEN%" -Modo "Silencioso"

if %ERRORLEVEL% NEQ 0 (
    echo.
    echo [ERROR] Ocurrio un problema al compilar el ejecutable.
)

echo.
pause

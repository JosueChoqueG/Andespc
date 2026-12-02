@echo off
chcp 65001 >nul
title Compilador de Andes-Agent Portable (.EXE)

set SERVER_URL=http://192.168.99.134:8000
set AGENT_TOKEN=andes_secret_agent_token_2026
set NOMBRE=agente-alpaca.exe
set ICONO=agente-alpaca.ico

powershell.exe -NoProfile -ExecutionPolicy Bypass -File "%~dp0compilar-exe.ps1" -NombreExe "%NOMBRE%" -Icono "%ICONO%" -ServerUrl "%SERVER_URL%" -Token "%AGENT_TOKEN%"

echo.
pause

